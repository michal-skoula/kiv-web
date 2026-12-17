<?php

namespace App\Models;

use Core\ORM\Attributes\HasChildren;
use Core\ORM\Attributes\Orm;
use Core\ORM\Model;
use DateTimeImmutable;

class Category extends Model
{
    public static string $table = 'categories';

    #[Orm] public string $name;

    #[Orm] public DateTimeImmutable $created_at;

    #[HasChildren(Report::class, 'category_id')]
    public function reports(): array
    {
        return $this->getRelated('reports');
    }
}