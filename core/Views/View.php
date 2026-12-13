<?php

namespace Core\Views;

use Core\Exceptions\ViewException;
use Core\Routing\Objects\Response;

interface View
{
    /**
     * Renders the view into a sendable Response.
     *
     * @throws ViewException
     */
    public function render(): Response;
}