<?php

namespace Core\Routing\Middleware;

use Core\Routing\Contracts\Middleware;
use Core\Routing\Objects\Request;
use Core\Routing\Objects\Response;

/**
 * Fixes: uploads that goes over `post_max_size` doesn't even get to showing an upload code. Instead I just get
 *        PHP Request Startup POST Content-Length of X bytes exceeds the limit of Y bytes in Unknown on line 0,
 *        which swallows everything. the fix is a middleware that catches it and responds with a 413 (Too Large)
 */
final readonly class PostMaxSizeFix implements Middleware
{
    private int $postMaxSize;
    public function __construct()
    {
        $this->postMaxSize = ini_parse_quantity(ini_get('post_max_size'));
    }

    /**
     * @inheritDoc
     */
    public function handle(Request $request): Response|null
    {
        if((int)($request->headers['content-length'] ?? 0) > $this->postMaxSize) {
            return new Response(
                status: 413,
                body: 'Body was too large. It is likely you submitted a file that was too big.'
            );
        }

        return null;
    }
}