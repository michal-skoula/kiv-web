<?php

namespace Tests\Unit\Core\ORM\Fixtures;

use Core\ORM\Attributes\Column;
use Core\ORM\Model;
use DateTimeImmutable;

class Post extends Model
{
    protected static string $table = 'test_posts';

    #[Column] public string $title;

    #[Column] public ?string $text;

    #[Column] public Status $status;

    #[Column] public bool $is_pinned;
    #[Column] public int $view_count;

    #[Column] public array $tags;

    #[Column] public DateTimeImmutable $published_at;

    #[Column] public readonly DateTimeImmutable $created_at;
}


