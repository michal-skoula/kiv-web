<?php

namespace App\Enums;

/**
 * Where a report is in its life. Stored in `reports.status` as the string value.
 */
enum ReportStatus: string
{
    /** Just sent, nobody has looked at it yet. */
    case NEW = 'new';

    /** A dispatcher accepted it and is getting it fixed. */
    case IN_PROGRESS = 'in_progress';

    /** Fixed. */
    case RESOLVED = 'resolved';

    /** Not something to fix, ex. a duplicate or not at a PID stop. */
    case REJECTED = 'rejected';

    /**
     * Whether a report in this status may move to `$to` at all. Who may make the move is up to Report::canBeMovedBy().
     */
    public function canMoveTo(self $to): bool
    {
        return match($this) {
            self::NEW => in_array($to, [self::IN_PROGRESS, self::RESOLVED, self::REJECTED], true),
            self::IN_PROGRESS => in_array($to, [self::RESOLVED, self::REJECTED], true),
            self::RESOLVED, self::REJECTED => false,
        };
    }

    /**
     * Resolved or rejected, nothing happens with it anymore.
     */
    public function isClosed(): bool
    {
        return $this === self::RESOLVED || $this === self::REJECTED;
    }

    public function label(): string
    {
        return match($this) {
            self::NEW => 'Nové',
            self::IN_PROGRESS => 'V řešení',
            self::RESOLVED => 'Vyřešeno',
            self::REJECTED => 'Zamítnuto',
        };
    }
}
