<?php

namespace App\Enums;

enum Role: int
{
    /** Default for new accounts. Files reports and sees their own. */
    case Reporter = 10;

    /** Works on the reports a dispatcher assigned to them. */
    case Technician = 15;

    /** Triages and resolves reports from everyone. */
    case Dispatcher = 20;

    /** Everything a dispatcher can do, plus managing users and app health management. */
    case Admin = 30;

    public function label(): string
    {
        return match($this) {
            self::Reporter => 'Oznamovatel',
            self::Technician => 'Technik',
            self::Dispatcher => 'Dispečer',
            self::Admin => 'Administrátor',
        };
    }
}
