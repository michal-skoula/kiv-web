<?php

use Core\Routing\Objects\Session;

covers(Session::class);

/**
 * Simulates the start of a new HTTP request: a fresh Session that ages flash data,
 * the same way `Session::instance()` does on its first call.
 */
function simulateRequest(): Session
{
    $session = new Session();
    $session->flushOld();

    return $session;
}

beforeEach(function () {
    $_SESSION = [];
});

describe('Flash data', function ()
{
    it('keeps a flashed value for exactly one more request', function () {
        simulateRequest()->flash('foo', 'bar');

        $request1Contains = simulateRequest()->has('foo');
        $request2Contains = simulateRequest()->has('foo');

        expect($request1Contains)->toBeTrue()
            ->and($request2Contains)->toBeFalse();
    });

    it('keeps a value that is flashed again on a later request', function () {
        simulateRequest()->flash('errors', 'first');
        $request1Errors = simulateRequest()->get('errors');

        simulateRequest()->flash('errors', 'second');
        $request2Errors = simulateRequest()->get('errors');
        $request3Errors = simulateRequest()->get('errors');

        expect($request1Errors)->toBe('first')
            ->and($request2Errors)->toBe('second')
            ->and($request3Errors)->toBeNull();
    });
});
