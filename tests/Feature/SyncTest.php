<?php

declare(strict_types=1);

use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Pdik\ExactOnline\Contracts\CursorStore;
use Pdik\ExactOnline\Entities\Crm\Account as CrmAccount;
use Pdik\ExactOnline\Entities\Sync\CrmAccount as SyncAccount;
use Pdik\ExactOnline\Entities\Sync\Deleted;
use Pdik\ExactOnline\Entities\Sync\LogisticsItem;
use Pdik\ExactOnline\Events\RecordsChanged;
use Pdik\ExactOnline\Events\RecordsDeleted;
use Pdik\ExactOnline\Events\SyncCompleted;
use Pdik\ExactOnline\Exceptions\ForbiddenException;
use Pdik\ExactOnline\Exceptions\InvalidQueryException;
use Pdik\ExactOnline\Facades\ExactOnline;
use Pdik\ExactOnline\Sync\DeletedType;

beforeEach(fn () => $this->connect());

function fakeSync(array $accounts, array $deleted = [], int $moved = 0, int $linked = 0, int $status = 200): void
{
    Http::swap(new Factory(app('events')));
    app()->instance(Factory::class, Http::getFacadeRoot());
    Http::fake([
        '*system/Divisions*' => Http::response(rows([['Code' => 100, 'DivisionMoveDate' => $moved ? "/Date({$moved})/" : null, 'DivisionHRLinkUnlinkDate' => $linked ? "/Date({$linked})/" : null]])),
        '*sync/Deleted*' => Http::response(rows($deleted)),
        '*sync/CRM/Accounts*' => Http::response(rows($accounts)),
        '*sync/Logistics/Items*' => Http::response($status === 200 ? rows([]) : exactError('No'), $status),
    ]);
}

function sentCursor(string $path, int $cursor): void
{
    Http::assertSent(fn (Request $request) => str_contains($request->url(), $path) && str_contains(urldecode($request->url()), "Timestamp gt {$cursor}L"));
}

it('reads changes and deletions, then continues from the highest timestamp', function () {
    Event::fake([RecordsChanged::class, RecordsDeleted::class, SyncCompleted::class]);
    fakeSync([['ID' => 'a', 'Timestamp' => '5000000001'], ['ID' => 'b', 'Timestamp' => '5000000009'], ['ID' => 'c', 'Timestamp' => '5000000003']], [
        ['EntityKey' => 'x', 'EntityType' => 2, 'Timestamp' => 50],
        ['EntityKey' => 'y', 'EntityType' => 9, 'Timestamp' => 51],
        ['EntityKey' => 'z', 'EntityType' => 999, 'Timestamp' => 52],
    ]);

    $result = ExactOnline::synchronizer()->run([SyncAccount::class => ['Name']])[SyncAccount::class];

    expect($result->count)->toBe(3)->and($result->full)->toBeTrue()->and($result->cursor)->toBe(5000000009);
    sentCursor('sync/CRM/Accounts', 1);
    Http::assertSent(fn (Request $request) => str_contains(urldecode($request->url()), '$select=ID,Timestamp,Name&'));
    Event::assertDispatched(RecordsChanged::class, fn ($event) => $event->records->pluck('ID')->all() === ['a', 'b', 'c'] && $event->division === 100);
    Event::assertDispatched(RecordsDeleted::class, fn ($event) => $event->type === DeletedType::Accounts && $event->keys === ['x']);
    Event::assertDispatched(RecordsDeleted::class, fn ($event) => $event->type === 999);
    Event::assertDispatchedTimes(SyncCompleted::class, 2);

    fakeSync([]);
    $result = ExactOnline::synchronizer()->run([SyncAccount::class])[SyncAccount::class];

    expect($result->full)->toBeFalse()->and($result->cursor)->toBe(5000000009);
    sentCursor('sync/CRM/Accounts', 5000000009);
    sentCursor('sync/Deleted', 52);
});

it('keeps the cursor when handling fails', function () {
    fakeSync([['ID' => 'a', 'Timestamp' => 5]]);

    expect(fn () => ExactOnline::synchronizer()->changes(SyncAccount::class, fn () => throw new LogicException))->toThrow(LogicException::class)
        ->and(app(CursorStore::class)->get('default', 100, SyncAccount::PATH))->toBeNull();
});

it('starts over when timestamps were renumbered', function (array $change, bool $direct) {
    fakeSync([['ID' => 'a', 'Timestamp' => 500]]);
    ExactOnline::synchronizer()->run([SyncAccount::class]);

    fakeSync([['ID' => 'a', 'Timestamp' => 7]], ...$change);
    $result = $direct
        ? ExactOnline::synchronizer()->changes(SyncAccount::class, fn () => null)
        : ExactOnline::synchronizer()->run([SyncAccount::class])[SyncAccount::class];

    expect($result->full)->toBeTrue()->and($result->cursor)->toBe(7);
})->with([
    'moved' => [['moved' => 1767225600000]],
    'linked to HR' => [['linked' => 1767225600000]],
])->with(['run' => false, 'changes' => true]);

it('notices missed deletions after runs that never finished', function () {
    fakeSync([['ID' => 'a', 'Timestamp' => 500]], status: 403);
    expect(fn () => ExactOnline::synchronizer()->run([SyncAccount::class, LogisticsItem::class]))->toThrow(ForbiddenException::class);

    $this->travel(90)->days();
    $this->connect();
    fakeSync([]);

    expect(ExactOnline::synchronizer()->run([SyncAccount::class, LogisticsItem::class])[SyncAccount::class]->full)->toBeTrue()
        ->and(ExactOnline::synchronizer()->run([SyncAccount::class])[SyncAccount::class]->full)->toBeFalse();
});

it('keeps a chosen starting point on the first run', function () {
    app(CursorStore::class)->put('default', 100, SyncAccount::PATH, 899);
    fakeSync([]);

    expect(ExactOnline::synchronizer()->run([SyncAccount::class])[SyncAccount::class]->cursor)->toBe(899);
});

it('starts over when deletions may have been missed', function () {
    fakeSync([['ID' => 'a', 'Timestamp' => 500]]);
    ExactOnline::synchronizer()->run([SyncAccount::class]);
    $this->travel(59)->days();
    $this->connect();
    fakeSync([]);

    expect(ExactOnline::synchronizer()->run([SyncAccount::class])[SyncAccount::class]->full)->toBeTrue();
});

it('can skip history', function () {
    Http::fake(['*' => Http::response(rows([['TimeStampAsBigInt' => '900']]))]);

    ExactOnline::synchronizer()->startFrom(LogisticsItem::class, new DateTimeImmutable('2026-01-01', new DateTimeZone('Europe/Amsterdam')));

    expect(app(CursorStore::class)->get('default', 100, LogisticsItem::PATH))->toBe(899);
    Http::assertSent(fn (Request $request) => str_ends_with(urldecode($request->url()), "SyncTimestamp?modified=datetime'2026-01-01T00:00:00'&endPoint='Items'"));
});

it('does not lose a starting point to stale cursors', function () {
    fakeSync([['ID' => 'a', 'Timestamp' => 500]]);
    ExactOnline::synchronizer()->run([SyncAccount::class]);
    $this->travel(59)->days();
    $this->connect();

    Http::fake(['*SyncTimestamp*' => Http::response(rows([['TimeStampAsBigInt' => '900']]))]);
    ExactOnline::synchronizer()->startFrom(SyncAccount::class, now()->subDay());
    fakeSync([]);

    expect(ExactOnline::synchronizer()->run([SyncAccount::class])[SyncAccount::class]->cursor)->toBe(899);
});

it('reads deletions again after a reset', function () {
    fakeSync([], [['EntityKey' => 'x', 'EntityType' => 2, 'Timestamp' => 50]]);
    ExactOnline::synchronizer()->deletions();
    ExactOnline::synchronizer()->reset(Deleted::class);

    expect(ExactOnline::synchronizer()->deletions()->full)->toBeTrue();
});

it('only syncs sync entities', function () {
    expect(fn () => ExactOnline::synchronizer()->changes(CrmAccount::class))->toThrow(InvalidQueryException::class);
});

it('runs from the console', function () {
    config(['exact-online.sync' => [SyncAccount::class]]);
    fakeSync([['ID' => 'a', 'Timestamp' => 5]]);
    $seen = new Collection;
    Event::listen(RecordsChanged::class, fn ($event) => $seen->push(...$event->records));

    $this->artisan('exact-online:sync')->assertSuccessful();
    expect($seen)->toHaveCount(1);
});
