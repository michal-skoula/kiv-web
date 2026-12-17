<?php

namespace Tests\Unit\Core\ORM\Fixtures;

use Core\ORM\Attributes\Orm;
use Core\ORM\Model;
use DateTimeImmutable;

class Post extends Model
{
    public static string $table = 'test_posts';

    #[Orm] public string $title;

    #[Orm] public ?string $text;

    #[Orm] public Status $status;

    #[Orm] public bool $is_pinned;
    #[Orm] public int $view_count;

    #[Orm] public array $tags;

    #[Orm] public DateTimeImmutable $published_at;

    #[Orm] public readonly DateTimeImmutable $created_at;
}


