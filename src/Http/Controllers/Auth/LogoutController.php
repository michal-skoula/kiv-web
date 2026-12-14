<?php

namespace App\Http\Controllers\Auth;

use App\Objects\Auth;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

class LogoutController extends Controller
{
    public function handle(): Response
    {
        Auth::logout();

        return Response::redirect('/', permanent: true)
            ->flash('status', 'You are logged out.');
    }
}
