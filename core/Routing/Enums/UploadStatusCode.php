<?php

namespace Core\Routing\Enums;

enum UploadStatusCode
{
    /**
     * No issue.
     */
    case Ok;

    /**
     * Over `upload_max_filesize`, but not over `post_max_size`.
     */
    case TooLarge;

    /**
     * Connection dropped, only partially uploaded.
     */
    case DroppedMidUpload;

    /**
     * No file selected but form contains a `<input type="file">`.
     */
    case NoFileUploaded;

    /**
     * Something is misconfigured server-side, such as that the temp directory isn't set or can't be read.
     */
    case ServerProblem;

    /**
     * The rest that isn't relevant.
     */
    case Other;

    /**
     * Return a named error enum case from the upload code.
     *
     * @param int $uploadCode Any integer. The upload code as provided by `$_FILES`.
     * @return self
     */
    public static function from(int $uploadCode): self
    {
        return match($uploadCode) {
            0, 2    => self::Ok, // 2 = over `MAX_FILE_SIZE` form field. No-one cares.
            1       => self::TooLarge,
            3       => self::DroppedMidUpload,
            4       => self::NoFileUploaded,
            6,7,8   => self::ServerProblem,
            default => self::Other,
        };
    }
}
