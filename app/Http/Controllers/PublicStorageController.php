<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicStorageController extends Controller
{
    /**
     * @var list<string>
     */
    private const ALLOWED_EXTENSIONS = [
        'jpg',
        'jpeg',
        'png',
        'webp',
        'gif',
        'ico',
        'pdf',
        'mp4',
    ];

    public function __invoke(string $path): BinaryFileResponse
    {
        $normalizedPath = ltrim($path, '/');

        abort_if(
            $normalizedPath === ''
            || str_contains($normalizedPath, "\0")
            || str_contains($normalizedPath, '..')
            || preg_match('#(^|/)\.#', $normalizedPath) === 1,
            404
        );

        $extension = strtolower(pathinfo($normalizedPath, PATHINFO_EXTENSION));
        abort_unless(in_array($extension, self::ALLOWED_EXTENSIONS, true), 404);

        $disk = Storage::disk('public');
        $root = realpath($disk->path(''));
        $fullPath = realpath($disk->path($normalizedPath));

        abort_if(
            $root === false
            || $fullPath === false
            || ! str_starts_with($fullPath, $root.DIRECTORY_SEPARATOR)
            || ! is_file($fullPath),
            404
        );

        return response()->file($fullPath, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
