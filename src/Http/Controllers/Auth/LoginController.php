<?php

namespace App\Http\Controllers\Auth;

use App\Objects\Auth;
use App\Http\Middleware\MustBeAuthenticated;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /login
 */
class LoginController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        $email = trim($this->request->form['email']) ?? '';
        $password = $this->request->form['password'] ?? '';

        $errors = [];
        if(! $email) $errors['email'] = 'Enter your email.';
        if(! $password) $errors['password'] = 'Enter your password.';

        // One message for both "no such email" and "wrong password",
        // so the form can't be used to find out who has an account.
        if(! $errors && ! Auth::attemptLogin($email, $password)) {
            $errors['email'] = 'Wrong email or password.';
        }

        if($errors) {
            return Response::redirect('/login')
                ->withErrors($errors)
                ->withOldInput($this->request->form);
        }

        $session = $this->request->session;
        $intended = $session->get(MustBeAuthenticated::INTENDED_URL_KEY, '/');
        $session->forget(MustBeAuthenticated::INTENDED_URL_KEY);

        return Response::redirect($intended)->flash('status', 'You are logged in.');
    }
}
