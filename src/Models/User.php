<?php

namespace App\Models;

use App\Enums\Role;
use Core\Exceptions\ORMException;
use Core\ORM\Attributes\HasChildren;
use Core\ORM\Attributes\Orm;
use Core\ORM\Model;
use DateTimeImmutable;

class User extends Model
{
    public static string $table = 'users';

    #[Orm]
    public string $name;

    #[Orm]
    private(set) string $email {
        set => self::normalizeEmail($value);
    }

    /** bcrypt hash, private so it can't end up leaked in some random log or dump. */
    #[Orm]
    private string $password {
        set => password_hash($value, PASSWORD_BCRYPT);
    }

    #[Orm]
    public Role $role;

    #[Orm]
    public bool $is_disabled = false;

    #[Orm]
    public readonly DateTimeImmutable $created_at;

    /** @return Report[] */
    #[HasChildren(Report::class, 'user_id')]
    public function reports(): array
    {
        return $this->getRelated('reports');
    }

    /** @return Report[] */
    #[HasChildren(Report::class, 'assigned_to')]
    public function assignedReports(): array
    {
        return $this->getRelated('assignedReports');
    }

    /** @return Comment[] */
    #[HasChildren(Comment::class, 'user_id')]
    public function comments(): array
    {
        return $this->getRelated('comments');
    }

    /**
     * Builds a new, unsaved user with a hashed password.
     */
    public static function make(
        string $name,
        string $email,
        string $password,
        Role $role = Role::Reporter
    ): static
    {
        $user = new static();
        $user->name = $name;
        $user->role = $role;
        $user->email = $email;
        $user->created_at = new DateTimeImmutable();
        $user->password = $password;

        return $user;
    }

    /**
     * @throws ORMException
     */
    public static function findByEmail(string $email): ?static
    {
        return static::select(
            where: 'email = ?',
            limit: 1,
            bindings: [self::normalizeEmail($email)]
        )[0] ?? null;
    }

    public function getPasswordHash(): string
    {
        return $this->password;
    }

    public function is(Role ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    private static function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }
}
