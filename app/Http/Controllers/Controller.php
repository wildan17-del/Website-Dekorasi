<?php

namespace App\Http\Controllers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class Controller
{
    /**
     * Simpan foto upload ke disk public, kembalikan path relatif.
     */
    protected function storeUploadedImage(?UploadedFile $file, string $folder = 'decorations'): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store($folder, 'public');
    }

    /**
     * Hapus foto lama dari disk public (hanya file upload, bukan URL/aset eksternal).
     */
    protected function deleteUploadedImage(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
