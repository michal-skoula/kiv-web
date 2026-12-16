<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Objects\Auth;
use App\Http\Middleware\MustBeAuthenticated;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /login
 *
 * The admin part reuses this with different constants, see {@see AdminLoginController}.
 * The constants are read with `static::`, so a subclass's values win.
 */
class LoginController extends Controller
{
    /** Where to go after logging in, unless the user was on their way to another page. */
    public const string HOME_URL = '/';

    /** The page with the form, where errors are sent back to. */
    public const string LOGIN_URL = '/login';

    /** The roles allowed to log in here. */
    public const array ROLES = [Role::Reporter, Role::Technician, Role::Dispatcher, Role::Admin];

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

        // Checked only after the password matched, so the form can't be used to find out who is staff.
        if(! $errors && ! Auth::user()->is(...static::ROLES)) {
            Auth::logout();
            $errors['email'] = 'Tento účet sem nemá přístup.';
        }

        if($errors) {
            return Response::redirect(static::LOGIN_URL)
                ->withErrors($errors)
                ->withOldInput($this->request->form);
        }

        $session = $this->request->session;
        $home = Auth::user()->is(Role::Technician) ? '/tasks' : static::HOME_URL;
        $intended = $session->get(MustBeAuthenticated::INTENDED_URL_KEY, $home);
        $session->forget(MustBeAuthenticated::INTENDED_URL_KEY);

        return Response::redirect($intended)->flash('status', 'You are logged in.');
    }
}
