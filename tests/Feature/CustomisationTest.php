<?php

declare(strict_types=1);

use Illuminate\Container\Container;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;
use Pdik\ExactOnline\Auth\Credentials;
use Pdik\ExactOnline\Auth\Stores\ArrayTokenStore;
use Pdik\ExactOnline\Auth\Token;
use Pdik\ExactOnline\Concerns\HasServices;
use Pdik\ExactOnline\Contracts\CredentialsResolver;
use Pdik\ExactOnline\Contracts\TokenStore;
use Pdik\ExactOnline\Entities\Crm\Account;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\SalesEntry\SalesEntry;
use Pdik\ExactOnline\Events\ConnectionDisconnected;
use Pdik\ExactOnline\Events\WebhookReceived;
use Pdik\ExactOnline\ExactOnlineServiceProvider;
use Pdik\ExactOnline\Exceptions\InvalidQueryException;
use Pdik\ExactOnline\Exceptions\RequestRejectedException;
use Pdik\ExactOnline\Facades\ExactOnline;
use Pdik\ExactOnline\Webhooks\Topic;

final class Goodbye
{
    public function __construct(public readonly ConnectionDisconnected $original) {}
}

it('replaces or silences events', function (mixed $replacement, ?string $expected) {
    $this->connect();
    Event::fake();
    config(['exact-online.events' => [ConnectionDisconnected::class => $replacement]]);

    ExactOnline::disconnect();

    $expected === null ? Event::assertNotDispatched(Goodbye::class) : Event::assertDispatched($expected, fn ($event) => $event->original->division === 100);
    Event::assertNotDispatched(ConnectionDisconnected::class);
})->with([[Goodbye::class, Goodbye::class], [false, null]]);

it('replaces events at runtime', function () {
    $this->connect();
    Event::fake();
    ExactOnline::replaceEvent(ConnectionDisconnected::class, fn ($event) => new Goodbye($event));
    ExactOnline::disconnect();

    Event::assertDispatched(Goodbye::class);
});

it('fakes Exact Online', function () {
    $fake = ExactOnline::fake()
        ->returns(Account::class, [['ID' => GUID, 'Name' => 'One']], [['Name' => 'Two']])
        ->returns(SalesEntry::class, [['EntryID' => GUID]]);

    expect(ExactOnline::crm()->accounts()->get()->pluck('Name')->all())->toBe(['One', 'Two'])
        ->and(ExactOnline::crm()->accounts()->count())->toBe(2);

    $entry = ExactOnline::salesEntry()->salesEntries()->create(['Customer' => GUID, 'Journal' => '70', 'SalesEntryLines' => [['AmountFC' => 1]]]);
    expect($entry->key())->toBe(GUID);

    $fake->assertSent('POST', SalesEntry::class, fn (array $body) => $body['Journal'] === '70', times: 1)
        ->assertNotSent('PUT', Account::class)
        ->fails(Account::class, 500, 'Dicht');
    expect(fn () => ExactOnline::crm()->accounts()->get())->toThrow(RequestRejectedException::class, 'Dicht')
        ->and(fn () => $fake->returns(SalesEntry::class, [['ID' => GUID]]))->toThrow(InvalidQueryException::class);
});

it('fakes webhooks', function () {
    $fake = ExactOnline::fake();
    $keys = [];
    ExactOnline::webhooks()->on(Topic::Items, function ($event) use (&$keys) {
        $keys[] = $event->call->key;
        expect($event->call->occurredAt->equalTo(now()))->toBeTrue();
    });

    $this->call('POST', '/exact-online/webhook/default', content: $fake->webhook(Topic::Items, GUID))->assertOk();
    expect($keys)->toBe([GUID]);
});

it('manages subscriptions and connections from the console', function () {
    config(['exact-online.webhooks.topics' => ['Accounts'], 'exact-online.webhooks.callback_url' => 'https://app.test/hook']);
    ExactOnline::fake();

    $this->artisan('exact-online:webhooks sync')->assertSuccessful()->expectsOutputToContain('Accounts');
    $this->artisan('exact-online:webhooks list')->assertSuccessful();
    $this->artisan('exact-online:webhooks clear')->assertSuccessful();
    $this->artisan('exact-online:webhooks nope')->assertFailed();
    $this->artisan('exact-online:keep-alive')->assertSuccessful();
    $this->artisan('exact-online:keep-alive gone')->assertFailed();
    $this->artisan('exact-online:divisions')->assertSuccessful();
});

it('has consistent generated entities and services', function () {
    $entities = glob(__DIR__.'/../../src/Entities/*/*.php');
    expect($entities)->toHaveCount(436);

    foreach ($entities as $file) {
        $class = 'Pdik\\ExactOnline\\Entities\\'.basename(dirname($file)).'\\'.basename($file, '.php');
        $known = [...array_keys($class::TYPES), ...array_keys($class::RELATIONS)];
        expect(is_subclass_of($class, Entity::class))->toBeTrue()
            ->and($class::METHODS)->not->toBeEmpty()
            ->and(array_diff([...$class::KEY === ['ID'] ? [] : $class::KEY, ...$class::REQUIRED, ...$class::READ_ONLY, ...$class::CREATE_ONLY, ...$class::FILTERABLE ?? []], $known))->toBe([], $class)
            ->and(array_filter($class::RELATIONS, fn (string $relation): bool => ! class_exists($relation)))->toBe([], $class);
    }

    $client = ExactOnline::client();
    foreach ((new ReflectionClass(HasServices::class))->getMethods() as $accessor) {
        $service = $client->{$accessor->name}();
        foreach ((new ReflectionClass($service))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (! $method->isConstructor() && $method->getNumberOfRequiredParameters() === 0) {
                expect($method->invoke($service)->path())->not->toBeEmpty();
            }
        }
    }

    foreach (Topic::cases() as $topic) {
        expect($topic->entity() === null || $topic->entity()::WEBHOOK)->toBeTrue($topic->value);
    }
});

it('fakes connecting and time passing', function () {
    ExactOnline::fake(division: 77);

    expect(ExactOnline::authorize('code', 'new')->division)->toBe(77);
    $this->travel(1)->days();
    expect(ExactOnline::client('new')->crm()->accounts()->get())->toBeEmpty();
});

it('fakes on top of other fakes and tenant credentials', function () {
    Http::fake(['*' => Http::response('wrong')]);
    app()->bind(CredentialsResolver::class, fn () => new class implements CredentialsResolver
    {
        public function resolve(string $connection): Credentials
        {
            return new Credentials('a', 'b', 'c', ['d'], 'https://start.exactonline.be');
        }
    });
    ExactOnline::fake()->returns(Account::class, [['Name' => 'Old']]);
    $fake = ExactOnline::fake()->returns(Account::class, [['Name' => 'New']]);

    expect(ExactOnline::crm()->accounts()->first()->Name)->toBe('New');
    $fake->assertSent('GET', Account::class, times: 1);
    $this->call('POST', '/exact-online/webhook/default', content: $fake->webhook(Topic::Items, GUID))->assertOk();
    Http::assertNothingSent();
});

it('sees Event::fake() after something was registered at boot', function () {
    ExactOnline::webhooks()->on(Topic::Items, fn () => null);
    $fake = ExactOnline::fake();
    Event::fake([WebhookReceived::class]);

    $this->call('POST', '/exact-online/webhook/default', content: $fake->webhook(Topic::Items, GUID))->assertOk();
    Event::assertDispatched(WebhookReceived::class);
});

it('follows the container of the current request, as under Octane', function () {
    ExactOnline::webhooks()->on(Topic::Items, fn () => null);
    $base = app();
    $sandbox = clone $base;
    $sandbox->instance('app', $sandbox);
    $sandbox->instance('config', clone $base['config']);
    Container::setInstance($sandbox);

    try {
        $sandbox['config']->set('exact-online.default', 'tenant-7');
        $sandbox['config']->set('exact-online.client_id', 'tenant-client');
        $sandbox->instance(TokenStore::class, $store = new ArrayTokenStore);
        $store->save('tenant-7', new Token('a', 'b', now()->toImmutable()->addMinutes(10), 7));

        expect($base->make(Pdik\ExactOnline\ExactOnline::class)->client()->division())->toBe(7)
            ->and($base->make(Pdik\ExactOnline\ExactOnline::class)->authorizationUrl('x'))->toContain('tenant-client');
    } finally {
        Container::setInstance($base);
    }
});

it('publishes migrations that do not run twice', function () {
    $paths = ServiceProvider::pathsToPublish(ExactOnlineServiceProvider::class, 'exact-online-migrations');
    expect($paths)->not->toBeEmpty()
        ->and(ServiceProvider::publishableMigrationPaths())->not->toContain(array_key_first($paths));
});
