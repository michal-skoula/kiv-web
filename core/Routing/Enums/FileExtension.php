<?php

namespace Core\Routing\Enums;

enum FileExtension
{
    case JPEG;
    case GIF;
    case PNG;

    /**
     * Not handled, unknown or unsupported file type.
     */
    case NoExtension;

    public static function from(string $mime): self
    {
        return match ($mime) {
            'image/jpeg' => self::JPEG,
            'image/gif' => self::GIF,
            'image/png' => self::PNG,
            default => self::NoExtension,
        };
    }

    /**
     * Suffix for that specific file extension, ex. `.jpg` or `.pdf`.
     */
    public function suffix(): string
    {
        return match($this) {
            self::JPEG => '.jpg',
            self::GIF => '.gif',
            self::PNG => '.png',
            self::NoExtension => ''
        };
    }
}
