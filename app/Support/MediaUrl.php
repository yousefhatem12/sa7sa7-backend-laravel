<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

final class MediaUrl
{
    /**
     * Resolve a stored public disk path or absolute URL into a host-agnostic URL.
     */
    public static function resolve(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        $trimmed = trim($path);

        if ($trimmed === '' || in_array(strtolower($trimmed), ['null', 'undefined'], true)) {
            return null;
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        $cleanPath = ltrim($trimmed, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, strlen('storage/'));
        }

        if ($cleanPath === '' || ! Storage::disk('public')->exists($cleanPath)) {
            return null;
        }

        $relativePath = '/storage/' . ltrim($cleanPath, '/');

        if (app()->bound('request')) {
            $schemeAndHost = rtrim(request()->getSchemeAndHttpHost(), '/');

            if ($schemeAndHost !== '') {
                return $schemeAndHost . $relativePath;
            }
        }

        return asset(ltrim($relativePath, '/'));
    }

    /**
     * Delete a relative storage file on the public disk if it exists.
     */
    public static function deletePublicFile(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $trimmed = trim($path);

        if ($trimmed === '' || str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return;
        }

        $cleanPath = ltrim($trimmed, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, strlen('storage/'));
        }

        if ($cleanPath !== '' && Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
    }
}
