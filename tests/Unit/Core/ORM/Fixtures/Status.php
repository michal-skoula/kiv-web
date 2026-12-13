<?php

namespace Tests\Unit\Core\ORM\Fixtures;

enum Status: string
{
    case PUBLISHED = 'published';
    case DRAFT = 'draft';
    case ARCHIVED = 'archived';
    case AWAITING_REVIEW = 'awaiting_review';

}
