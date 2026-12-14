<?php

namespace Core\Routing\Traits;

use finfo;

/**
 * Shared behavior of `File` and `FileUpload`.
 *
 * Expects the using class to have `$name` and `$sizeBytes` properties.
 */
trait InspectsFiles
{

    /**
     * Human-readable size, ex. `10.3MiB` or `14B`.
     *
     * Uses the base-2 calculation with 1024 as the step, not 1000.
     *
     * @return string
     */
    public function humanReadableSize(): string
    {
        $size = $this->sizeBytes;
        $units = ['B', 'kiB', 'MiB', 'GiB', 'TiB', 'PiB'];
        $candidateUnit = $units[0];

        for ($i = 1; $size >= 1024 && $i <= 3; $i++) {
            $size /= 1024;
            $candidateUnit = $units[$i];
        }

        return round($size, precision: 2) . ' ' . $candidateUnit;
    }

    /**
     * MIME type read from the file's bytes on disk, never from its name.
     *
     * @param string $filepath
     * @return string
     */
    protected static function detectMime(string $filepath): string
    {
        return new finfo(FILEINFO_MIME_TYPE)->file($filepath) ?: 'application/octet-stream';
    }

    public function __toString(): string
    {
        return "{$this->name} ({$this->humanReadableSize()})";
    }

    public function __debugInfo(): array
    {
        // i had no idea this existed, neat! actual built-in magic method.
        return [
            'sizeHumanReadable' => $this->humanReadableSize(),
        ];
    }
}
