<?php

declare(strict_types=1);

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Pdik\ExactOnline\Entities\Bulk;
use Pdik\ExactOnline\Entities\Crm\Account;
use Pdik\ExactOnline\Entities\SalesEntry\SalesEntryLine;
use Pdik\ExactOnline\Exceptions\InvalidQueryException;
use Pdik\ExactOnline\Facades\ExactOnline;
use Pdik\ExactOnline\Webhooks\Action;

beforeEach(fn () => $this->connect());

function filterOf(Closure $build): string
{
    return $build(ExactOnline::crm()->accounts())->toQuery()['$filter'];
}

it('writes each type as the right literal', function () {
    expect(filterOf(fn ($q) => $q->where('ID', GUID)))->toBe("ID eq guid'".GUID."'")
        ->and(filterOf(fn ($q) => $q->where('Name', "O'Neill")))->toBe("Name eq 'O''Neill'")
        ->and(filterOf(fn ($q) => $q->where('Modified', '>=', '2026-01-02')))->toBe("Modified ge datetime'2026-01-02T00:00:00'")
        ->and(filterOf(fn ($q) => $q->where('Blocked', false)))->toBe('Blocked eq false')
        ->and(filterOf(fn ($q) => $q->where('Name', null)))->toBe('Name eq null');
});

it('converts instants to local Exact time', function () {
    expect(filterOf(fn ($q) => $q->where('Modified', '>', CarbonImmutable::parse('2026-07-01 10:00:00', 'UTC'))))
        ->toBe("Modified gt datetime'2026-07-01T12:00:00'");
});

it('pads account codes', function () {
    expect(filterOf(fn ($q) => $q->where('Code', 1234)))->toBe("Code eq '              1234'");
});

it('combines conditions', function () {
    expect(filterOf(fn ($q) => $q->where('Status', 'C')->where(fn ($q) => $q->where('Name', 'A')->orWhere('Name', 'B'))))
        ->toBe("Status eq 'C' and (Name eq 'A' or Name eq 'B')")
        ->and(filterOf(fn ($q) => $q->whereIn('Status', ['C', 'S'])->whereContains('Name', 'x')))
        ->toBe("(Status eq 'C' or Status eq 'S') and substringof('x',Name) eq true");
});

it('refuses mistakes before spending a call', function (Closure $mistake) {
    expect($mistake)->toThrow(InvalidQueryException::class);
    Http::assertNothingSent();
})->with([
    'unknown property' => fn () => ExactOnline::crm()->accounts()->where('Nmae', 'x'),
    'unknown select' => fn () => ExactOnline::crm()->accounts()->select('Nope'),
    'property without filter support' => fn () => ExactOnline::crm()->accounts()->where('Website', 'x'),
    'injected guid' => fn () => ExactOnline::crm()->accounts()->where('ID', "x' or 1 eq 1"),
    'unknown operator' => fn () => ExactOnline::crm()->accounts()->where('Name', 'like', 'x'),
    'unsupported method' => fn () => ExactOnline::sync()->crmAccounts()->create([]),
    'missing mandatory' => fn () => ExactOnline::salesEntry()->salesEntries()->create(['Customer' => GUID]),
    'read-only property' => fn () => ExactOnline::crm()->accounts()->create(['Name' => 'x', 'Created' => now()]),
    'unknown payload property' => fn () => ExactOnline::crm()->accounts()->update(GUID, ['Nope' => 1]),
    'empty whereIn' => fn () => ExactOnline::crm()->accounts()->whereIn('Status', []),
]);

it('follows every page', function () {
    $next = "https://start.exactonline.nl/api/v1/100/crm/Accounts?\$skiptoken=guid'x'";
    Http::fakeSequence()
        ->push(rows([['ID' => '1'], ['ID' => '2']], $next))
        ->push(rows([['ID' => '3']]));

    expect(ExactOnline::crm()->accounts()->select('ID')->get()->pluck('ID')->all())->toBe(['1', '2', '3']);
    Http::assertSentInOrder([
        fn (Request $request) => str_contains($request->url(), '/api/v1/100/crm/Accounts?%24select=ID'),
        fn (Request $request) => str_contains($request->url(), 'skiptoken'),
    ]);
});

it('streams lazily and stops at the limit', function () {
    Http::fakeSequence()->push(rows([['ID' => '1'], ['ID' => '2']], 'https://start.exactonline.nl/api/v1/100/crm/Accounts?p=2'));

    expect(ExactOnline::crm()->accounts()->limit(2)->lazy()->all())->toHaveCount(2);
    Http::assertSentCount(1);
});

it('leaves $top out when the limit spans several pages', function () {
    expect(ExactOnline::crm()->accounts()->limit(60)->toQuery())->toHaveKey('$top')
        ->and(ExactOnline::crm()->accounts()->limit(61)->toQuery())->not->toHaveKey('$top')
        ->and(ExactOnline::bulk()->crmAccounts()->limit(61)->toQuery())->toHaveKey('$top');
});

it('never sends the token to another host', function (string $next) {
    Http::fakeSequence()->push(rows([['ID' => '1']], $next));

    expect(fn () => ExactOnline::crm()->accounts()->get())->toThrow(InvalidQueryException::class);
    Http::assertSentCount(1);
})->with(['https://evil.test/x', 'https://start.exactonline.nl.evil.test/x', 'https://start.exactonline.nl@evil.test/x']);

it('finds by filter, so a missing record is not an error', function () {
    Http::fake(['*' => Http::response(['d' => []])]);

    expect(ExactOnline::crm()->accounts()->find(GUID))->toBeNull();
    Http::assertSent(fn (Request $request) => str_contains(urldecode($request->url()), "\$filter=ID eq guid'".GUID."'&\$top=1"));
});

it('always selects explicitly on bulk and sync endpoints', function () {
    $query = ExactOnline::bulk()->crmAccounts()->toQuery();

    expect($query['$select'])->toContain('ID,', 'Name')->not->toContain('*')
        ->and(ExactOnline::crm()->accounts()->toQuery())->toBe([]);
});

it('restricts bulk filters to the documented list', function () {
    expect(Bulk\CrmAddress::FILTERABLE)->toBe(['ID', 'Account', 'Contact', 'Main', 'Type', 'Warehouse']);
});

it('selects what it expands', function () {
    $query = ExactOnline::salesEntry()->salesEntries()->select('EntryID')->with('SalesEntryLines')->toQuery();

    expect($query)->toBe(['$select' => 'EntryID,SalesEntryLines', '$expand' => 'SalesEntryLines']);
});

it('hydrates typed values, relations and unexpanded links', function (array $lines) {
    Http::fake(['*' => Http::response(rows([[
        '__metadata' => ['uri' => 'x'],
        'EntryID' => GUID,
        'EntryDate' => '/Date(1767225600000)/',
        'AmountDC' => '12.5',
        'EntryNumber' => '7',
        'SalesEntryLines' => $lines,
    ]]))]);

    $entry = ExactOnline::salesEntry()->salesEntries()->first();

    expect($entry->key())->toBe(GUID)
        ->and($entry->EntryDate->toIso8601String())->toBe('2026-01-01T00:00:00+01:00')
        ->and($entry->AmountDC)->toBe(12.5)
        ->and($entry->EntryNumber)->toBe(7)
        ->and($entry->Description)->toBeNull()
        ->and($entry->SalesEntryLines[0])->toBeInstanceOf(SalesEntryLine::class)
        ->and($entry->SalesEntryLines[0]->Quantity)->toBe(2.0)
        ->and(fn () => $entry->Nonsense)->toThrow(InvalidQueryException::class)
        ->and($entry->toArray())->not->toHaveKey('__metadata');
})->with([
    'wrapped' => [['results' => [['ID' => GUID, 'Quantity' => 2]]]],
    'bare list' => [[['ID' => GUID, 'Quantity' => 2]]],
]);

it('drops relations that were not expanded', function () {
    Http::fake(['*' => Http::response(rows([['EntryID' => GUID, 'SalesEntryLines' => ['__deferred' => ['uri' => 'x']]]]))]);

    expect(ExactOnline::salesEntry()->salesEntries()->first()->SalesEntryLines)->toBeNull();
});

it('creates with a clean body', function () {
    Http::fake(['*' => Http::response(['d' => ['EntryID' => GUID, 'EntryNumber' => 5]], 201)]);

    $entry = ExactOnline::salesEntry()->salesEntries()->create([
        'Customer' => GUID,
        'Journal' => '70',
        'EntryDate' => CarbonImmutable::parse('2026-01-31', 'Europe/Amsterdam'),
        'SalesEntryLines' => [['GLAccount' => GUID, 'AmountFC' => 100.0, 'Description' => 'Café a/b'], new SalesEntryLine(['GLAccount' => GUID])],
    ]);

    expect($entry->key())->toBe(GUID)->and($entry->changes())->toBe([]);
    Http::assertSent(fn (Request $request) => $request->method() === 'POST'
        && $request->hasHeader('Content-Type', 'application/json')
        && str_contains($request->body(), '"EntryDate":"2026-01-31T00:00:00"')
        && str_contains($request->body(), 'Café a/b')
        && json_decode($request->body(), true)['SalesEntryLines'][1] === ['GLAccount' => GUID]);
});

it('saves only what changed', function () {
    Http::fake(['*' => fn (Request $request) => $request->method() === 'PUT'
        ? Http::response('', 204)
        : Http::response(rows([['ID' => GUID, 'Name' => 'Old', 'City' => 'Breda']]))]);

    $account = ExactOnline::crm()->accounts()->find(GUID);
    $account->Name = 'New';
    $saved = ExactOnline::crm()->accounts()->save($account);

    expect($saved->Name)->toBe('New')->and($saved->City)->toBe('Breda')->and($saved->changes())->toBe([]);
    Http::assertSent(fn (Request $request) => $request->method() === 'PUT'
        && $request->url() === "https://start.exactonline.nl/api/v1/100/crm/Accounts(guid'".GUID."')"
        && $request->body() === '{"Name":"New"}');
});

it('deletes and counts', function () {
    Http::fake(['*count*' => Http::response('42'), '*' => Http::response('', 204)]);

    ExactOnline::crm()->accounts()->delete(GUID);
    expect(ExactOnline::crm()->accounts()->where('Status', 'C')->count())->toBe(42);
    Http::assertSent(fn (Request $request) => $request->method() === 'DELETE');
});

it('passes function arguments as literals', function () {
    Http::fake(['*' => Http::response(rows([]))]);

    ExactOnline::read()->financialReceivablesListByAccount(GUID)->get();

    Http::assertSent(fn (Request $request) => str_ends_with(urldecode($request->url()), "/read/financial/ReceivablesListByAccount?accountId=guid'".GUID."'"));
});

it('builds beta and division-less urls', function () {
    Http::fake(['*' => Http::response(rows([]))]);

    ExactOnline::forDivision(7)->budget()->budgetScenarios()->get();
    ExactOnline::system()->me()->get();

    Http::assertSentInOrder([
        fn (Request $request) => str_ends_with($request->url(), '/api/v1/beta/7/budget/BudgetScenarios'),
        fn (Request $request) => str_ends_with($request->url(), '/api/v1/current/Me'),
    ]);
});

it('hydrates into your own entity class', function () {
    $custom = new class extends Account
    {
        public function label(): string
        {
            return "{$this->Name}!";
        }
    };
    config(['exact-online.entities' => [Account::class => $custom::class]]);
    Http::fake(['*' => Http::response(rows([['Name' => 'Acme']]))]);

    expect(ExactOnline::crm()->accounts()->first()->label())->toBe('Acme!');
});

it('saves an entity with expanded lines', function () {
    Http::fake(['*' => fn (Request $request) => $request->method() === 'PUT'
        ? Http::response('', 204)
        : Http::response(rows([['EntryID' => GUID, 'Description' => 'a', 'SalesEntryLines' => ['results' => [['ID' => GUID]]]]]))]);

    $entry = ExactOnline::salesEntry()->salesEntries()->with('SalesEntryLines')->find(GUID);
    $entry->Description = 'b';

    expect(ExactOnline::salesEntry()->salesEntries()->save($entry)->SalesEntryLines[0]->ID)->toBe(GUID);
});

it('refuses to send lines that were loaded from Exact', function (Closure $touch) {
    Http::fake(['*' => Http::response(rows([['EntryID' => GUID, 'SalesEntryLines' => [['ID' => GUID, 'AmountFC' => 5]]]]))]);
    $lines = ExactOnline::salesEntry()->salesEntries()->with('SalesEntryLines')->first()->SalesEntryLines;
    $touch($lines[0]);

    expect(fn () => ExactOnline::salesEntry()->salesEntries()->create(['Customer' => GUID, 'Journal' => '70', 'SalesEntryLines' => $lines]))
        ->toThrow(InvalidQueryException::class, 'cannot be reused');
    Http::assertSentCount(1);
})->with([
    'untouched' => [fn () => null],
    'partly changed' => [fn (SalesEntryLine $line) => $line->Description = 'x'],
]);

it('reads enums back as their value', function () {
    expect((new Account(['Status' => Action::Update]))->Status)->toBe('Update');
});

it('takes collections for lines', function () {
    Http::fake(['*' => Http::response(['d' => ['EntryID' => GUID]], 201)]);
    $lines = collect([null, ['GLAccount' => GUID, 'From' => CarbonImmutable::parse('2026-02-01', 'Europe/Amsterdam')]])->filter();

    ExactOnline::salesEntry()->salesEntries()->create(['Customer' => GUID, 'Journal' => '70', 'SalesEntryLines' => $lines]);

    Http::assertSent(fn (Request $request) => str_contains($request->body(), '"SalesEntryLines":[{"GLAccount":"'.GUID.'","From":"2026-02-01T00:00:00"}]'));
    expect(fn () => ExactOnline::salesEntry()->salesEntries()->create(['Customer' => GUID, 'Journal' => '70', 'SalesEntryLines' => collect()]))
        ->toThrow(InvalidQueryException::class, 'mandatory');
});
