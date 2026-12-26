<?php

namespace Tests\Feature;

use App\Models\Food;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminImageUploadTest extends TestCase
{
    use RefreshDatabase;

    private function png(string $name = 'food.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aSRsAAAAASUVORK5CYII='
        ));
    }

    public function test_admin_can_create_and_replace_food_images_using_multipart(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());

        $response = $this->post('/api/admin/foods', [
            'record' => json_encode(['name' => ['en' => 'Upload test dish'], 'images' => ['/images/existing.jpg'], 'is_active' => true]),
            'image_files' => [$this->png(), $this->png('second.png')],
        ], ['Accept' => 'application/json'])->assertCreated();

        $id = $response->json('data.id');
        $images = $response->json('data.images');
        $this->assertCount(3, $images);
        $this->assertSame('/images/existing.jpg', $images[0]);
        foreach (array_slice($images, 1) as $image) {
            $this->assertStringStartsWith('/storage/uploads/', $image);
            Storage::disk('public')->assertExists(substr($image, strlen('/storage/')));
        }

        $response = $this->post('/api/admin/foods/'.$id, [
            '_method' => 'PUT',
            'record' => json_encode(['name' => ['en' => 'Upload test dish'], 'images' => [], 'is_active' => true]),
            'image_files' => [$this->png('replacement.png')],
        ], ['Accept' => 'application/json'])->assertOk();

        $replacement = $response->json('data.images.0');
        $this->assertCount(1, Food::findOrFail($id)->images);
        $this->assertSame([$replacement], Food::findOrFail($id)->images);
        Storage::disk('public')->assertExists(substr($replacement, strlen('/storage/')));
        $this->get('/about/cuisine?q=Upload+test+dish')->assertOk()->assertSee($replacement);

        $this->putJson('/api/admin/foods/'.$id, [
            'name' => ['en' => 'Upload test dish'], 'images' => [], 'is_active' => true,
        ])->assertOk();
        $this->assertSame([], Food::findOrFail($id)->images);
    }

    public function test_invalid_image_is_rejected_without_creating_record(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
        $this->post('/api/admin/foods', [
            'record' => json_encode(['name' => ['en' => 'Invalid upload'], 'images' => []]),
            'image_files' => [UploadedFile::fake()->createWithContent('invalid.png', 'not an image')],
        ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('image_files.0');
        $this->assertFalse(Food::where('name->en', 'Invalid upload')->exists());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_traveler_cannot_upload_admin_images(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->post('/api/admin/foods', [
            'record' => json_encode(['name' => ['en' => 'Unauthorized'], 'images' => []]),
            'image_files' => [$this->png()],
        ], ['Accept' => 'application/json'])->assertForbidden();
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
