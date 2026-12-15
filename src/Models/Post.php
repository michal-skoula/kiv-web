<?php

namespace App\Models;

use App\Models\Enums\PostStatus;
use Core\ORM\Attributes\Belongs;
use Core\ORM\Attributes\ORM;
use Core\ORM\Model;
use DateTimeImmutable;

class Post extends Model
{
    public static string $table = 'posts';

    /** Author, see User::$posts. */
    #[ORM] public int $user_id;

    #[ORM] public string $title;

    #[ORM] public ?string $body;

    #[ORM] public PostStatus $status;

    #[ORM] public bool $is_pinned;

    #[ORM] public int $view_count;

    #[ORM] public array $tags;

    #[ORM] public readonly DateTimeImmutable $created_at;

    #[ORM] public ?DateTimeImmutable $published_at;

    #[Belongs(User::class, 'user_id')]
    public ?User $user { get => $this->getRelated('user'); }
}
