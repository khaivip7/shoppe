<?php

declare(strict_types=1);

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class FileHelper
{
    /**
     * Get avatar full URL
     *
     * @param string|null $path
     * @return string|null
     */
    public static function getAvatarUrl(?string $path): ?string
    {
        return self::getFullUrl($path);
    }

    /**
     * Get full public URL for a storage asset
     *
     * @param string|null $path
     * @return string|null
     */
    public static function getFullUrl(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        return Storage::url($path);
    }
}
