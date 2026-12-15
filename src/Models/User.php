<?php

namespace App\Models;

use App\Models\Enums\UserRole;
use Core\Exceptions\ORMException;
use Core\ORM\Attributes\HasMany;
use Core\ORM\Attributes\ORM;
use Core\ORM\Model;
use Core\ORM\ModelCollection;
use DateTimeImmutable;

class User extends Model
{
    public static string $table = 'users';

    #[ORM]
    public string $name;

    #[ORM]
    public string $email;

    /**
     * bcrypt hash, private so it can't end up leaked in some random log or dump.
     */
    #[ORM]
    private string $password;

    #[ORM]
    public UserRole $role;

    #[ORM]
    public readonly DateTimeImmutable $created_at;

    /**
     * @var ModelCollection<Post>
     */
    #[HasMany(Post::class, 'user_id')]
    public ModelCollection $posts { get => $this->associated(__PROPERTY__); }

    /**
     * Builds a new, unsaved user with a hashed password.
     */
    public static function make(
        string $name,
        string $email,
        string $password,
        UserRole $role = UserRole::REPORTER
    ): static
    {
        $user = new static();
        $user->name = $name;
        $user->role = $role;
        $user->email = self::normalizeEmail($email);
        $user->created_at = new DateTimeImmutable();
        $user->setPassword($password);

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

    public function setPassword(string $password): void
    {
        // bcrypt is the PASSWORD_DEFAULT, but who knows when that'll randomly change lol.
        $this->password = password_hash($password, PASSWORD_BCRYPT);
    }

    /**
     * Whether the user's access level is `$minimum` or higher.
     *
     * Example: `$user->isAtLeast(UserRole::DISPATCHER)` is true for dispatchers and admins.
     */
    public function isAtLeast(UserRole $minimum): bool
    {
        return $this->role->isAtLeast($minimum);
    }

    private static function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }
}
