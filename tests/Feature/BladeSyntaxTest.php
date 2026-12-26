<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BladeSyntaxTest extends TestCase
{
    public function test_all_blade_templates_compile_to_valid_php(): void
    {
        $errors = [];
        foreach (File::allFiles(resource_path('views')) as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            try {
                $compiled = Blade::compileString(File::get($file->getPathname()));
                token_get_all($compiled, TOKEN_PARSE);
            } catch (\Throwable $error) {
                $errors[] = $file->getRelativePathname().': '.$error->getMessage();
            }
        }

        $this->assertSame([], $errors, "Blade compilation failures:\n".implode("\n", $errors));
    }
}
