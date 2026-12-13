<?php

namespace Core\Views;

use Core\Exceptions\NotImplementedException;
use Core\Routing\Objects\Response;

class JsonView implements View
{
    /**
     * @throws NotImplementedException
     */
    public function render(): Response
    {
        // TODO: Implement render() method.
        throw new NotImplementedException('JsonView is not implemented yet.');
    }
}