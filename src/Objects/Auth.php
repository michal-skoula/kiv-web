<?php

namespace App\Objects;

use App\Models\User;
use Core\Exceptions\ORMException;
use Core\Routing\Objects\Session;

/**
 * Session-based authentication.
 *
 * Only the user's id is kept in the session. The model is loaded from the
 * database once per request, so role changes and deleted accounts apply
 * on the very next request instead of whenever the session expires.
 */
final class Auth
{
    private const string SESSION_KEY = '_auth_id';

    private static ?User $user = null;

    /**
     * Whether {@see self::$user} was already looked up this request. Needed bcs
     * `isset(null) == false` because php is one of the languages of all time.
     */
    private static bool $resolved = false;

    /**
     * Logs the user in if the credentials match.
     *
     * @return bool Whether the login succeeded.
     *
     * @throws ORMException
     */
    public static function attemptLogin(string $email, string $password): bool
    {
        $user = User::findByEmail($email);

        if(! $user || $user->is_disabled || ! password_verify($password, $user->getPasswordHash())) {
            return false;
        }

        self::login($user);
        return true;
    }

    /**
     * Logs a user in without checking a password, ex. right after they register.
     */
    public static function login(User $user): void
    {
        Session::instance()->regenerate();
        Session::instance()->put(self::SESSION_KEY, $user->id);

        self::$user = $user;
        self::$resolved = true;
    }

    /**
     * Logs the current user out and throws away everything in their session.
     */
    public static function logout(): void
    {
        Session::instance()->invalidate();

        self::$user = null;
        self::$resolved = true;
    }

    /**
     * Id of the logged-in user, or null for guests.
     *
     * @throws ORMException
     */
    public static function id(): ?int
    {
        return self::user()?->id;
    }

    /**
     * Whether someone is logged in.
     *
     * @throws ORMException
     */
    public static function check(): bool
    {
        return self::user() !== null;
    }

    /**
     * The logged-in user, or null for guests.
     *
     * @throws ORMException
     */
    public static function user(): ?User
    {
        if(self::$resolved) {
            return self::$user;
        }

        $id = Session::instance()->get(self::SESSION_KEY);

        // The account could have been deleted or disabled since this session logged in.
        $user = is_int($id) ? User::find($id) : null;
        self::$user = $user && ! $user->is_disabled ? $user : null;
        self::$resolved = true;

        return self::$user;
    }
}
