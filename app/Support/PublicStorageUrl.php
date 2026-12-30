<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class PublicStorageUrl
{
    public static function make(mixed $path): ?string
    {
        if (! \is_string($path) || trim($path) === '') {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', trim($path)), '/');
        while (str_starts_with($path, 'public/') || str_starts_with($path, 'storage/')) {
            $path = substr($path, strpos($path, '/') + 1);
        }

        if ($path === '' || \in_array('..', explode('/', $path), true)) {
            return null;
        }

        $disk = Storage::disk('public');

        return $disk->exists($path) ? asset('storage/' . $path) : null;
    }
}
