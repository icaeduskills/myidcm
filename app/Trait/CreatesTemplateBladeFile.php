<?php

namespace App\Trait;

use Illuminate\Support\Facades\File;

trait CreatesTemplateBladeFile
{
    /**
     * Validation rules for page template names.
     */
    private function templateValidationRules(): array
    {
        return ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'];
    }

    /**
     * Create a default Blade view under the given views directory if missing.
     */
    private function createTemplateBladeFile(?string $template, string $viewDirectory): bool
    {
        $template = trim((string) $template);
        if ($template === '' || !preg_match('/^[A-Za-z0-9_-]+$/', $template)) {
            return true;
        }

        $viewsPath = resource_path($viewDirectory);
        File::ensureDirectoryExists($viewsPath);

        $bladePath = $viewsPath . DIRECTORY_SEPARATOR . $template . '.blade.php';
        // Avoid overwriting customized templates such as default-template.blade.php
        if (File::exists($bladePath)) {
            return true;
        }

        $content = "@extends('layouts.main')\n@section('content')\n\n@endsection\n";
        return File::put($bladePath, $content) !== false;
    }
}
