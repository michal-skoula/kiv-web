<?php

namespace Core\Routing\Objects;

use Core\Contracts\Arrayable;
use Core\Exceptions\FileException;
use Core\ORM\Contracts\ModelPropertySerializable;
use Core\Routing\Enums\FileExtension;
use Core\Routing\Traits\InspectsFiles;

/**
 * A file in permanent storage.
 */
readonly class File implements ModelPropertySerializable, Arrayable
{
    use InspectsFiles;

    /**
     * @param string $name Name of the file as stored on disk, including extension.
     * @param string $mime MIME type from `finfo()`.
     * @param int $sizeBytes Size from `filesize()`.
     * @param string $path Absolute path to the file on disk.
     * @param FileExtension $extension Extension.
     *
     * @internal Use the `File::retrieve()` named constructor instead.
     */
    public function __construct(
        public string        $name = 'example.jpg',
        public string        $mime = 'image/jpeg',
        public int           $sizeBytes = 1536, // 1.5kiB
        public string        $path = '/fake/path/to/example.jpg',
        public FileExtension $extension = FileExtension::JPEG,
    ){}



    /**
     * Builds the File object from a file that already exists on disk.
     *
     * @param string $filepath Absolute path to the file.
     *
     * @return self
     *
     * @throws FileException If the file doesn't exist.
     */
    public static function retrieve(string $filepath): self
    {
        if(! is_file($filepath)) {
            throw new FileException('File does not exist on disk: ' . $filepath);
        }

        $mime = self::detectMime($filepath);

        return new self(
            name: basename($filepath),
            mime: $mime,
            sizeBytes: filesize($filepath),
            path: $filepath,
            extension: FileExtension::from($mime),
        );
    }

    public function serializeProperty(): string
    {
        return $this->path;
    }

    /**
     * @throws FileException
     */
    public static function deserializeProperty(string $value): static
    {
        return static::retrieve($value);
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'mime' => $this->mime,
            'sizeBytes' => $this->sizeBytes,
            'path' => $this->path,
            'extension' => $this->extension->name,
        ];
    }
}
