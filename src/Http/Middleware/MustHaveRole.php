<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Contracts\Middleware;
use Core\Routing\Objects\Request;
use Core\Routing\Objects\Response;

/**
 * Lets through only users with one of the given roles.
 *
 * Example: `->middleware(MustHaveRole::of(Role::Dispatcher, Role::Admin))`
 */
final readonly class MustHaveRole implements Middleware
{
    /**
     * @internal Use the `MustHaveRole::of()` named constructor instead.
     */
    private function __construct(
        private array $roles,
    ) {}

    public static function of(Role ...$roles): self
    {
        return new self($roles);
    }

    /**
     * @inheritDoc
     *
     * @throws ORMException
     */
    public function handle(Request $request): Response|null
    {
        $user = Auth::user();

        // Reuses the guest handling, so the page they asked for is remembered for after login.
        if(! $user) {
            return new MustBeAuthenticated()->handle($request);
        }

        if(! $user->is(...$this->roles)) {
            return Response::forbidden('Na tuto stránku nemáte přístup.');
        }

        return null;
    }
}
