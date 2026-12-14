<?php

namespace Core\Routing\Objects;

use Core\Contracts\Arrayable;
use Core\Exceptions\FileException;
use Core\ORM\Contracts\ModelPropertySerializable;
use Core\Routing\Enums\FileExtension;
use Core\Routing\Enums\UploadStatusCode;

/**
 * fixme: an upload that goes over `post_max_size` doesn't even get to showing an error. Instead I just get
 *        PHP Request Startup POST Content-Length of X bytes exceeds the limit of Y bytes in Unknown on line 0
 *        which swallows everything. the fix is a middleware that catches it and responds with a 413 (Too Large)
 */
readonly class File implements ModelPropertySerializable, Arrayable
{
    /**
     * @param string $name Name of the file as stored on disk, including extension.
     * @param string $mime MIME type from `finfo()`.
     * @param int $sizeBytes Size from `filesize()`.
     * @param UploadStatusCode $status Status code.
     * @param FileExtension $extension Extension.
     *
     * @internal Use the `File::make()` named constructor instead.
     *
     */
    public function __construct(
        public string           $name = 'example.jpg',
        public string           $mime = 'image/jpeg',
        public int              $sizeBytes = 1536, // 1.5kiB
        public string           $path = '/fake/path/to/example.jpg',
        public UploadStatusCode $status = UploadStatusCode::Ok,
        public FileExtension    $extension = FileExtension::JPEG,
    ){}

    /**
     * Builds the FileUpload object from trusted data
     * pulled directly from the file's binary
     *
     * @param string $filepath The path provided by `tmp_name`.
     * @param ?string $filename Optional name without the extension, otherwise a random string.
     *
     * @return void
     *
     * @throws FileException
     */
    public static function make(string $filepath, ?string $filename = null): self
    {
        if(! is_file($filepath)) {
            throw new FileException('File does not exist on disk: ' . $filepath);
        }

        $fileUpload = new self();

        $filename = $filename ?? bin2hex(random_bytes(8));

        $fileUpload->sizeBytes = filesize($filepath);

        return $fileUpload;
    }

    public static function retrieve(string $filepath): self
    {
        if(! is_file($filepath)) {
            throw new FileException('File does not exist on disk: ' . $filepath);
        }

        $file = new self(
            name: '',
            mime: '',
            sizeBytes: 0,
            path: '',
            status:
            extension:
        );
    }

    /**
     * Human-readable size, ex. `10.3MiB` or `14B`.
     *
     * Uses the base-2 calculation with 1024 as the increment, not 1000.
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

    public function serializeProperty(): string
    {
        return $this->path;
    }

    public static function deserializeProperty(string $value): static
    {
        return self::make($value);
    }

    public function toArray(): array
    {
        // TODO: Implement toArray() method.
    }

    public function __toString(): string
    {
        return "{$this->name} ({$this->humanReadableSize()})";
    }
}