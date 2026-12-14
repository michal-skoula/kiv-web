<?php

namespace Core\Routing\Objects;

use Core\Contracts\Arrayable;
use Core\Exceptions\ApplicationException;
use Core\Exceptions\FileException;
use Core\Facades\App;
use Core\Routing\Enums\FileExtension;
use Core\Routing\Enums\UploadStatusCode;
use Core\Routing\Traits\InspectsFiles;
use Random\RandomException;

/**
 * A freshly uploaded file, still sitting in PHP's temp directory.
 * It is deleted when the request ends unless `save()` moves it into storage.
 *
 * fixme: an upload that goes over `post_max_size` doesn't even get to showing an upload code. Instead I just get
 *        PHP Request Startup POST Content-Length of X bytes exceeds the limit of Y bytes in Unknown on line 0,
 *        which swallows everything. the fix is a middleware that catches it and responds with a 413 (Too Large)
 */
readonly class FileUpload implements Arrayable
{
    use InspectsFiles;

    /**
     * @param string $name Name the file will be stored under, including extension.
     * @param string $mime MIME type from `finfo()`.
     * @param int $sizeBytes Size from `filesize()`.
     * @param string $path Temporary path, as provided by `tmp_name`.
     * @param UploadStatusCode $status Status code.
     * @param FileExtension $extension Extension.
     *
     * @internal Use the `FileUpload::make()` named constructor instead.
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
     * pulled directly from the file's binary.
     *
     * A failed upload has no file on disk, so it is returned
     * empty with only its status filled in.
     *
     * @param string $filepath The path provided by `tmp_name`.
     * @param UploadStatusCode $status Status from the upload's `error` code.
     *
     * @return self
     *
     * @throws FileException If the upload succeeded but the file isn't on disk.
     */
    public static function make(
        string           $filepath,
        UploadStatusCode $status = UploadStatusCode::Ok,
    ): self
    {
        if($status !== UploadStatusCode::Ok) {
            return new self(
                name: '',
                mime: '',
                sizeBytes: 0,
                path: '',
                status: $status,
                extension: FileExtension::NoExtension,
            );
        }

        if(! is_file($filepath)) {
            throw new FileException('File does not exist on disk: ' . $filepath);
        }

        $filename = bin2hex(random_bytes(8));
        $mime = self::detectMime($filepath);
        $extension = FileExtension::from($mime);

        return new self(
            name: $filename . $extension->suffix(),
            mime: $mime,
            sizeBytes: filesize($filepath),
            path: $filepath,
            status: $status,
            extension: $extension,
        );
    }

    /**
     * Moves the upload into the uploads directory, creating it if needed.
     *
     * @return File The stored file.
     *
     * @throws FileException If the upload failed or the file couldn't be moved.
     * @throws ApplicationException When the uploads directory is missing
     */
    public function save(): File
    {
        if($this->status !== UploadStatusCode::Ok) {
            throw new FileException("Cannot save a failed upload ({$this->status->name}).");
        }

        $directory = App::paths()->getUploadsDir();

        // Handles creating the uploads directory if it doesn't exist.
        if(! is_dir($directory)) {
            $created = mkdir($directory, 0755, recursive: true);

            if(! $created) {
                throw new FileException('Could not create uploads directory: ' . $directory);
            }
        }

        $destination = App::paths()->getUploadFile($this->name);
        $moved = move_uploaded_file($this->path, $destination);

        if(! $moved) {
            throw new FileException("Could not move upload {$this->path} to {$destination}");
        }

        return File::retrieve($destination);
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'mime' => $this->mime,
            'sizeBytes' => $this->sizeBytes,
            'path' => $this->path,
            'status' => $this->status->name,
            'extension' => $this->extension->name,
        ];
    }
}
