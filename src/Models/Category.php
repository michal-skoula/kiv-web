<?php

namespace App\Models;

use Core\ORM\Attributes\HasChildren;
use Core\ORM\Attributes\ORM;
use Core\ORM\Model;
use DateTimeImmutable;

class Category extends Model
{
    public static string $table = 'categories';

    #[ORM] public string $name;

    #[ORM] public DateTimeImmutable $created_at;

    #[HasChildren(Report::class, 'category_id')]
    public function reports(): array
    {
        return $this->getRelated('reports');
    }
}