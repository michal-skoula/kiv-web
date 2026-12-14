<?php

namespace Core\Routing\Middleware;

use Core\Routing\Contracts\Middleware;
use Core\Routing\Objects\Request;
use Core\Routing\Objects\Response;

class VerifyCSRF implements Middleware
{
    /**
     * @inheritDoc
     */
    public function handle(Request $request): Response|null
    {
        if($request->cookies['CSRF-Token'] !== $request->headers['X-CSRF-Token']) {
            return Response::forbidden('CSRF verification failed. Refresh the page and try again.');
        }

        return null;
    }
}