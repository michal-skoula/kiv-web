<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Image;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * GET /storage/images/{image}
 */
class ImageController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var Image $image */
        $image = $this->parameters['image'];
        $user = Auth::user();

        $report = $image->report();
        $canSee = $report->user_id === $user->id
            || $report->assigned_to === $user->id
            || $user->is(Role::Dispatcher, Role::Admin);

        if(! $canSee) {
            return Response::forbidden();
        }

        return Response::file($image->file);
    }
}
