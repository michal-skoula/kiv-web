<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST
 */
class RegisterController extends Controller
{
    private const int MIN_PASSWORD_LENGTH = 8;

    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        $name = trim($this->request->form['name']) ?? '';
        $email = trim($this->request->form['email']) ?? '';
        $password = $this->request->form['password'] ?? '';
        $confirmation = $this->request->form['password_confirmation'] ?? '';

        $errors = [];

        if($name === '') $errors['name'] = 'Enter your name.';
        elseif(mb_strlen($name) > 100) $errors['name'] = 'Name can be at most 100 characters.';

        if(! filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
        elseif(User::findByEmail($email)) $errors['email'] = 'An account with this email already exists.';

        if(mb_strlen($password) < self::MIN_PASSWORD_LENGTH) $errors['password'] = 'Password must be at least ' . self::MIN_PASSWORD_LENGTH . ' characters.';
        elseif($password !== $confirmation) $errors['password_confirmation'] = "Passwords don't match.";

        if($errors) {
            return Response::redirect('/register')
                ->withErrors($errors)
                ->withOldInput($this->request->form);
        }

        $user = User::make($name, $email, $password);
        $user->save();

        Auth::login($user);

        return Response::redirect('/')->flash('status', 'Your account was created.');
    }
}
