<?php

namespace Core\Routing\Middleware;

use Core\Exceptions\NotImplementedException;
use Core\Routing\Contracts\Middleware;
use Core\Routing\Objects\Request;
use Core\Routing\Objects\Response;

class MustBeAuthenticated implements Middleware
{

    /**
     * @inheritDoc
     */
    public function handle(Request $request): Response|null
    {
        // TODO: Implement handle() method when User model is created.
        throw new NotImplementedException(self::class);
    }
}