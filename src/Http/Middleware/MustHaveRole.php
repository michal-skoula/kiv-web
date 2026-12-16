<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Contracts\Middleware;
use Core\Routing\Objects\Request;
use Core\Routing\Objects\Response;

/**
 * Lets through only users whose role has the same or higher access level.
 *
 * Example: `->middleware(MustHaveRole::of(UserRole::DISPATCHER))`
 */
final readonly class MustHaveRole implements Middleware
{
    /**
     * @internal Use the `MustHaveRole::of()` named constructor instead.
     */
    private function __construct(
        private Role $minimum,
    ) {}

    /**
     * @param Role $minimum The lowest role that gets through.
     */
    public static function of(Role $minimum): self
    {
        return new self($minimum);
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

        if(! $user->role->isAtLeast($this->minimum)) {
            return Response::forbidden('Na tuto stránku nemáte přístup.');
        }

        return null;
    }
}
