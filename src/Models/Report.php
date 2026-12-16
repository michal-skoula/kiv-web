<?php

namespace App\Models;

use App\Enums\ReportStatus;
use App\Enums\Role;
use Core\Exceptions\ORMException;
use Core\ORM\Attributes\BelongsTo;
use Core\ORM\Attributes\HasChildren;
use Core\ORM\Attributes\ORM;
use Core\ORM\Model;
use DateTimeImmutable;
use LogicException;

class Report extends Model
{
    public static string $table = 'reports';

    #[ORM] public int $user_id;

    #[ORM] public int $category_id;

    #[ORM] public int $stop_id;
    #[ORM] public ?int $assigned_to = null;

    #[ORM] private(set) ReportStatus $status;

    #[ORM] public string $description;

    #[ORM] public DateTimeImmutable $created_at;

    /** Who closed it, set together with the two below by moveTo(). */
    #[ORM] private(set) ?int $resolved_by = null;

    #[ORM] private(set) ?DateTimeImmutable $resolved_at = null;

    /** How it was resolved, or why it was rejected. */
    #[ORM] private(set) ?string $resolution = null;

    #[BelongsTo(Category::class, 'category_id')]
    public function category(): Category
    {
        return $this->getRelated('category');
    }

    #[BelongsTo(User::class, 'user_id')]
    public function user(): User
    {
        return $this->getRelated('user');
    }


    #[BelongsTo(User::class, 'assigned_to')]
    public function technician(): ?User
    {
        return $this->getRelated('technician');
    }

    #[BelongsTo(Stop::class, 'stop_id')]
    public function stop(): Stop
    {
        return $this->getRelated('stop');
    }

    /** @return Image[] */
    #[HasChildren(Image::class, 'report_id')]
    public function images(): array
    {
        return $this->getRelated('images');
    }

    /** @return Comment[] */
    #[HasChildren(Comment::class, 'report_id')]
    public function comments(): array
    {
        return $this->getRelated('comments');
    }

    #[BelongsTo(User::class, 'resolved_by')]
    public function resolver(): ?User
    {
        return $this->getRelated('resolver');
    }

    /**
     * Whether `$by` may move this report to `$to`: the move has to exist, and the role has to be allowed to make it.
     * Dispatchers make any move, the assigned technician only starts the repair, the author can only resolve it.
     */
    public function canBeMovedBy(User $by, ReportStatus $to): bool
    {
        if(! $this->status->canMoveTo($to)) {
            return false;
        }

        if($by->is(Role::Dispatcher)) {
            return true;
        }

        if($by->is(Role::Technician)) {
            return $this->assigned_to === $by->id && $to === ReportStatus::IN_PROGRESS;
        }

        if($by->is(Role::Reporter)) {
            return $this->user_id === $by->id && $to === ReportStatus::RESOLVED;
        }

        return false;
    }

    /**
     * The only way to change the status, `status` can't be written from outside the class.
     * Closing it also records who, when and how, so a closed report always has all three.
     *
     * @throws LogicException When the move isn't allowed or a closing move has no message, controllers check first.
     * @throws ORMException
     */
    public function moveTo(ReportStatus $to, User $by, string $message = ''): void
    {
        if(! $this->canBeMovedBy($by, $to)) {
            throw new LogicException("{$by->role->name} can't move report #{$this->id} from {$this->status->value} to {$to->value}.");
        }

        if($to->isClosed() && trim($message) === '') {
            throw new LogicException("Closing report #{$this->id} needs a message.");
        }

        $this->status = $to;

        if($to->isClosed()) {
            $this->resolved_by = $by->id;
            $this->resolved_at = new DateTimeImmutable();
            $this->resolution = trim($message);
        }

        $this->save();
    }
}
