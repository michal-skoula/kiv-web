<?php

namespace Core\Routing\Objects;

use Core\Contracts\Arrayable;

/**
 * Wrapper over `$_SESSION`.
 *
 * Assumes `session_start()` has already been called.
 */
final class Session implements Arrayable
{
    private static Session $instance;

    public const string FLASH_NEW = '_flash_new';
    public const string FLASH_OLD = '_flash_old';
    public const string ERRORS = '_errors';
    public const string OLD_INPUT = '_old_input';

    /**
     * Shared Session instance for the current request.
     *
     * @return self
     */
    public static function instance(): self
    {
        if(! isset(self::$instance))
        {
            $session = new self();
            $session->flushOld();
            self::$instance = $session;
        }

        return self::$instance;
    }

    /**
     * Gets a value from the session.
     *
     * @param string $key
     * @param mixed $default Returned when the key is missing.
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Stores a value in the session.
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Stores a value in session for only the next request.
     *
     * @param string $key
     * @param mixed $value
     *
     * @return void
     */
    public function flash(string $key, mixed $value): void
    {
        $this->put($key, $value);
        $_SESSION[self::FLASH_NEW][] = $key;
    }

    /**
     * Checks whether the session contains a key.
     *
     * @param string $key
     * @return bool
     */
    public function has(string $key): bool
    {
        return array_key_exists($key, $_SESSION ?? []);
    }

    /**
     * Removes a key from the session.
     *
     * @param string $key
     * @return void
     */
    public function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Every value currently stored in the session.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return $_SESSION ?? [];
    }

    public function toArray(): array
    {
        return $this->all();
    }

    /**
     * Gives the session a new id and deletes the old one, keeping the data.
     *
     * Should be called on every privilege change (login, role switch etc.)
     *
     * @return void
     */
    public function regenerate(): void
    {
        session_regenerate_id(delete_old_session: true);
    }

    /**
     * Deletes all session data and gives the session a new id. (logout)
     *
     * @return void
     */
    public function invalidate(): void
    {
        $_SESSION = [];
        $this->regenerate();
    }

    /**
     * Flushes flash (single-session) keys.
     *
     * @return void
     */
    public function flushOld(): void
    {
        // Clears the keys which were already seen by exactly one request
        if($this->has(self::FLASH_OLD)) {
            foreach ($this->get(self::FLASH_OLD) as $key) {
                $this->forget($key);
            }
        }

        $this->put(self::FLASH_OLD, []);

        // Moves the keys which were created last request to be deleted in the next one.
        if($this->has(self::FLASH_NEW)) {
            $this->put(self::FLASH_OLD, $this->get(self::FLASH_NEW));
        }

        $this->put(self::FLASH_NEW, []);
    }
}
