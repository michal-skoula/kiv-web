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
