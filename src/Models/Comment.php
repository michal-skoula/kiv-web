<?php

namespace App\Models;

use Core\ORM\Attributes\BelongsTo;
use Core\ORM\Attributes\ORM;
use Core\ORM\Model;
use DateTimeImmutable;

class Comment extends Model
{
    public static string $table = 'comments';

    #[ORM] public int $report_id;

    #[ORM] public int $user_id;

    #[ORM] public string $body;

    #[ORM] public DateTimeImmutable $created_at;

    #[BelongsTo(Report::class, 'report_id')]
    public function report(): Report
    {
        return $this->getRelated('report');
    }

    #[BelongsTo(User::class, 'user_id')]
    public function user(): User
    {
        return $this->getRelated('user');
    }
}
