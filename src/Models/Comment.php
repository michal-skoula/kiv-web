<?php

namespace App\Models;

use Core\ORM\Attributes\BelongsTo;
use Core\ORM\Attributes\Orm;
use Core\ORM\Model;
use DateTimeImmutable;

class Comment extends Model
{
    public static string $table = 'comments';

    #[Orm] public int $report_id;

    #[Orm] public int $user_id;

    #[Orm] public string $body;

    #[Orm] public DateTimeImmutable $created_at;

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
