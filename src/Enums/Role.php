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

    /**
     * Where this role lands after logging in, and when it opens a page meant for guests.
     */
    public function homeUrl(): string
    {
        return match($this) {
            self::Reporter => '/',
            self::Technician => '/tasks',
            self::Dispatcher => '/admin/reports',
            self::Admin => '/admin/users',
        };
    }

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
