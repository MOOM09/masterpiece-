<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SiteImageController extends Controller
{
    public function index()
    {
        return view('admin.site-images', ['images' => DB::table('site_images')->orderBy('key')->paginate(20)]);
    }

    public function update(Request $request, int $id)
    {
        $image = DB::table('site_images')->where('id', $id)->first();
        abort_unless($image, 404);
        $request->validate(['image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120']);
        $path = $request->file('image')->store('site-images', 'public');
        abort_unless($path, 500);
        try {
            DB::table('site_images')->where('id', $id)->update(['path' => 'storage/'.$path]);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($path);
            throw $exception;
        }

        return redirect()->route('admin.site-images.index')->with('status', 'Image updated.');
    }
}
