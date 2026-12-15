<?php

namespace App\Enums;

enum UserRole: int
{
    /** Default for new accounts. Files reports and sees their own. */
    case REPORTER = 10;

    /** Triages and resolves reports from everyone. */
    case DISPATCHER = 20;

    /** Everything a dispatcher can do, plus managing users and app health management. */
    case ADMIN = 30;

    /**
     * Whether this role's access level is the same as or above `$minimum`.
     *
     * Example: `UserRole::ADMIN->isAtLeast(UserRole::DISPATCHER)` is true.
     */
    public function isAtLeast(self $minimum): bool
    {
        return $this->value >= $minimum->value;
    }

    public function label(): string
    {
        return match($this) {
            self::REPORTER => 'Oznamovatel',
            self::DISPATCHER => 'Dispečer',
            self::ADMIN => 'Administrátor',
        };
    }
}
