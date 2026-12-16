<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Core\ORM\Attributes\BelongsTo;
use Core\ORM\Attributes\HasChildren;
use Core\ORM\Attributes\ORM;
use Core\ORM\Model;
use DateTimeImmutable;

class Report extends Model
{
    public static string $table = 'reports';

    #[ORM] public int $user_id;

    #[ORM] public int $category_id;

    #[ORM] public int $stop_id;
    #[ORM] public ?int $assigned_to = null;

    #[ORM] public ReportStatus $status;

    #[ORM] public string $description;

    #[ORM] public DateTimeImmutable $created_at;

    #[BelongsTo(Category::class, 'category_id')]
    public function category(): Category
    {
        return $this->getRelated('category');
    }

    #[BelongsTo(User::class, 'user_id')]
    public function user(): User
    {
        return $this->getRelated('user');
    }


    #[BelongsTo(User::class, 'assigned_to')]
    public function technician(): ?User
    {
        return $this->getRelated('technician');
    }

    #[BelongsTo(Stop::class, 'stop_id')]
    public function stop(): Stop
    {
        return $this->getRelated('stop');
    }

    /** @return Image[] */
    #[HasChildren(Image::class, 'report_id')]
    public function images(): array
    {
        return $this->getRelated('images');
    }

    /** @return Comment[] */
    #[HasChildren(Comment::class, 'report_id')]
    public function comments(): array
    {
        return $this->getRelated('comments');
    }
}
