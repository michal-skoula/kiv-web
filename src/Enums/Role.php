<?php

namespace App\Enums;

enum Role: int
{
    /** Default for new accounts. Files reports and sees their own. */
    case Reporter = 10;

    /** Triages and resolves reports from everyone. */
    case Dispatcher = 20;

    /** Everything a dispatcher can do, plus managing users and app health management. */
    case Admin = 30;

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
            self::Reporter => 'Oznamovatel',
            self::Dispatcher => 'Dispečer',
            self::Admin => 'Administrátor',
        };
    }
}
