<?php

namespace Core\Routing\Contracts;

use Core\Routing\Objects\Request;
use Core\Routing\Objects\Response;

interface Middleware
{
    /**
     * @param Request $request Current request
     *
     * @return Response|null Whether this middleware objects to the Request or not. `null` means no objection.
     */
    public function handle(Request $request): Response|null;
}