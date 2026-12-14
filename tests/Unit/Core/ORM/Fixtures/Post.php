<?php

namespace Tests\Unit\Core\ORM\Fixtures;

use Core\ORM\Attributes\ORM;
use Core\ORM\Model;
use DateTimeImmutable;

class Post extends Model
{
    protected static string $table = 'test_posts';

    #[ORM] public string $title;

    #[ORM] public ?string $text;

    #[ORM] public Status $status;

    #[ORM] public bool $is_pinned;
    #[ORM] public int $view_count;

    #[ORM] public array $tags;

    #[ORM] public DateTimeImmutable $published_at;

    #[ORM] public readonly DateTimeImmutable $created_at;
}


