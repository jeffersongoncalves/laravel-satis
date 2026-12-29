<?php

use Illuminate\Console\Scheduling\Schedule;

it('does not build the scheduler while booting', function () {
    expect(app()->resolved(Schedule::class))->toBeFalse();
});

it('schedules every command at its configured frequency', function (string $command, string $expression) {
    $event = collect(app(Schedule::class)->events())->first(
        fn ($event) => str_contains($event->command ?? '', $command)
    );

    expect($event)->not->toBeNull()
        ->and($event->expression)->toBe($expression);
})->with([
    ['satis:build', '0 0 * * 0'],
    ['satis:token-build', '0 0 * * 0'],
    ['satis:validate', '0 * * * *'],
    ['satis:sanitize', '0 0 * * *'],
    ['dependency:packages', '0 0 * * 0'],
]);
