<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Stores uploaded media on the public disk and mirrors it in MySQL so files
 * remain available on hosts without persistent disks or storage symlinks.
 */
class MediaStorage
{
    public static function store(UploadedFile $file, string $directory): string
    {
        $path = trim($directory, '/').'/'.$file->hashName();
        $contents = $file->get();

        try {
            $mimeType = $file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream';
        } catch (\Throwable) {
            $mimeType = $file->getClientMimeType() ?: 'application/octet-stream';
        }

        self::ensureTable();

        $now = now();
        DB::table('stored_files')->updateOrInsert(
            ['path' => $path],
            [
                'mime_type' => $mimeType,
                'contents' => base64_encode($contents),
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        try {
            Storage::disk('public')->put($path, $contents);
        } catch (\Throwable) {
            // Ephemeral or read-only local storage is safe to ignore because DB copy exists.
        }

        return $path;
    }

    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        try {
            Storage::disk('public')->delete($path);
        } catch (\Throwable) {
        }

        if (self::tableExists()) {
            DB::table('stored_files')->where('path', $path)->delete();
        }
    }

    public static function serve(string $path): Response
    {
        $path = self::normalizePath($path);

        if ($path === null) {
            abort(404);
        }

        try {
            $disk = Storage::disk('public');
            if ($disk->exists($path)) {
                return response()->file($disk->path($path), [
                    'Cache-Control' => 'public, max-age=31536000',
                ]);
            }
        } catch (\Throwable) {
        }

        $file = self::findStoredFile($path);
        if ($file !== null) {
            return response($file['binary'], 200, [
                'Content-Type' => $file['mime_type'],
                'Cache-Control' => 'public, max-age=31536000',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        abort(404);
    }

    /**
     * Return a base64 data URI for embedding stored media in PDFs or inline HTML.
     */
    public static function dataUri(?string $path): ?string
    {
        $path = self::normalizePath($path);

        if ($path === null) {
            return null;
        }

        try {
            $disk = Storage::disk('public');
            if ($disk->exists($path)) {
                $contents = $disk->get($path);
                if ($contents !== null) {
                    $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';

                    return 'data:'.$mimeType.';base64,'.base64_encode($contents);
                }
            }
        } catch (\Throwable) {
        }

        $file = self::findStoredFile($path);
        if ($file !== null) {
            return 'data:'.$file['mime_type'].';base64,'.base64_encode($file['binary']);
        }

        return null;
    }

    private static function normalizePath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $path = ltrim($path, '/');

        if ($path === '' || str_contains($path, '..') || str_contains($path, '\\')) {
            return null;
        }

        return $path;
    }

    /**
     * @return array{mime_type: string, binary: string}|null
     */
    private static function findStoredFile(string $path): ?array
    {
        if (! self::tableExists()) {
            return null;
        }

        $file = DB::table('stored_files')
            ->where('path', $path)
            ->first(['mime_type', 'contents']);

        if (! $file) {
            return null;
        }

        $binary = base64_decode($file->contents, true);
        if ($binary === false) {
            return null;
        }

        return [
            'mime_type' => $file->mime_type ?: 'application/octet-stream',
            'binary' => $binary,
        ];
    }

    private static function tableExists(): bool
    {
        return Schema::hasTable('stored_files');
    }

    private static function ensureTable(): void
    {
        if (self::tableExists()) {
            return;
        }

        Schema::create('stored_files', function (Blueprint $table) {
            $table->id();
            $table->string('path')->unique();
            $table->string('mime_type', 100);
            $table->longText('contents');
            $table->timestamps();
        });
    }
}
