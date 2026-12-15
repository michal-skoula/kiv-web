<?php

namespace Core\ORM\Attributes;

use Attribute;

#[Attribute]
class ORM
{
    /**
     * Marks an ORM Model's property as a column.
     */
    public function __construct() {}
}