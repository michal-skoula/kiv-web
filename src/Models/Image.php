<?php

namespace App\Models;

use Core\ORM\Attributes\BelongsTo;
use Core\ORM\Attributes\ORM;
use Core\ORM\Model;
use Core\Routing\Objects\File;
use DateTimeImmutable;

class Image extends Model
{
    public static string $table = 'images';

    #[ORM] public int $report_id;

    #[ORM] public File $file;

    #[ORM] public DateTimeImmutable $created_at;

    public function url(): string
    {
        return "/storage/images/{$this->id}";
    }

    #[BelongsTo(Report::class, 'report_id')]
    public function report(): Report
    {
        return $this->getRelated('report');
    }
}
