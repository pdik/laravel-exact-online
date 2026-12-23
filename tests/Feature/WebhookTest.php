<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Pdik\ExactOnline\Entities\Crm\Account;
use Pdik\ExactOnline\Events\WebhookReceived;
use Pdik\ExactOnline\Events\WebhookRejected;
use Pdik\ExactOnline\Exceptions\ConfigurationException;
use Pdik\ExactOnline\Exceptions\RequestRejectedException;
use Pdik\ExactOnline\Exceptions\WebhookRejectedException;
use Pdik\ExactOnline\Facades\ExactOnline;
use Pdik\ExactOnline\Jobs\ProcessWebhook;
use Pdik\ExactOnline\Webhooks\Action;
use Pdik\ExactOnline\Webhooks\Signature;
use Pdik\ExactOnline\Webhooks\Topic;

final class AccountTouched
{
    public function __construct(public readonly WebhookReceived $webhook) {}
}

function signed(array $content = [], string $secret = 'hook-secret'): string
{
    $json = json_encode($content + [
        'Topic' => 'Accounts', 'ClientId' => GUID, 'Division' => 100, 'Action' => 'Update', 'Key' => GUID,
        'ExactOnlineEndpoint' => "https://start.exactonline.nl/api/v1/100/crm/Accounts(guid'".GUID."')",
        'EventCreatedOn' => '2026-06-15T13:59:58.46',
    ], JSON_UNESCAPED_SLASHES);

    return '{"Content":'.$json.',"HashCode":"'.strtoupper(hash_hmac('sha256', $json, $secret)).'"}';
}

function deliver(string $body, string $path = '/exact-online/webhook/default')
{
    return test()->call('POST', $path, server: ['CONTENT_TYPE' => 'application/json'], content: $body);
}

it('answers the validation ping', function () {
    Queue::fake();

    deliver('')->assertOk();
    Queue::assertNothingPushed();
});

it('queues a signed webhook once', function () {
    Queue::fake();

    deliver(signed())->assertOk();
    deliver(signed())->assertOk();
    deliver(signed(['EventCreatedOn' => '2026-06-15T14:00:00']))->assertOk();

    Queue::assertPushed(ProcessWebhook::class, 2);
});

it('refuses anything that is not signed by Exact', function (string $body) {
    Queue::fake();
    Event::fake([WebhookRejected::class]);

    deliver($body)->assertUnauthorized();
    Queue::assertNothingPushed();
    Event::assertDispatched(WebhookRejected::class);
})->with([
    'wrong secret' => fn () => signed(secret: 'other'),
    'tampered' => fn () => str_replace('"Division":100', '"Division":200', signed()),
    'no json' => 'hello',
    'second content node' => fn () => str_replace(',"HashCode"', ',"Content":{"Topic":"Items","Division":1,"Key":"x"},"HashCode"', signed()),
    'nested content node' => fn () => '{"Content":{"Topic":"Items","Division":1,"Key":"x","x":'.signed().'},"HashCode":"AB"}',
]);

it('never accepts an empty secret', function () {
    expect(fn () => Signature::verify(signed(secret: ''), ['']))->toThrow(ConfigurationException::class);
});

it('accepts the previous secret while rotating, and odd whitespace', function () {
    config(['exact-online.webhooks.previous_secret' => 'old']);
    Queue::fake();

    deliver(signed(secret: 'old'))->assertOk();
    expect(Signature::verify(str_replace(['{"Content":', ',"HashCode":"'], ["{ \"Content\" :\n", " ,\n\"HashCode\" : \""], signed()), 'hook-secret')->topic)->toBe('Accounts');
});

it('reads the notification', function () {
    $call = Signature::verify(signed(['Action' => 'DELETE']), 'hook-secret');

    expect($call->action)->toBe(Action::Delete)
        ->and($call->knownTopic())->toBe(Topic::Accounts)
        ->and($call->is(Topic::Accounts, Action::Delete))->toBeTrue()
        ->and($call->division)->toBe(100)
        ->and($call->occurredAt->format('H:i:s.v'))->toBe('13:59:58.460')
        ->and(fn () => Signature::verify('{"Content":{"a":1},"HashCode":"'.Signature::sign('{"a":1}', 's').'"}', 's'))->toThrow(WebhookRejectedException::class);
});

it('fires the package event, named events, configured events and callbacks', function () {
    config(['exact-online.webhooks.events' => ['Accounts' => [AccountTouched::class], 'Accounts.Delete' => ['Nope']]]);
    $heard = [];
    Event::listen(WebhookReceived::class, function ($event) use (&$heard) {
        $heard[] = 'package';
    });
    Event::listen('exact-online.webhook.Accounts.*', function (string $name, array $payload) use (&$heard) {
        $heard[] = $name;
    });
    Event::listen(AccountTouched::class, function ($event) use (&$heard) {
        $heard[] = $event->webhook->call->key;
    });
    ExactOnline::webhooks()->on(Topic::Accounts, function ($event) use (&$heard) {
        $heard[] = 'callback';
    }, Action::Update);
    ExactOnline::webhooks()->on(Topic::Items, fn () => $this->fail());

    deliver(signed())->assertOk();

    expect($heard)->toBe(['package', 'exact-online.webhook.Accounts.Update', GUID, 'callback']);
});

it('fetches the record behind a webhook in the right division', function () {
    $this->connect(division: 1);
    Http::fake(['*' => Http::response(rows([['ID' => GUID, 'Name' => 'Acme']]))]);
    $entity = null;
    ExactOnline::webhooks()->on('*', function ($event) use (&$entity) {
        $entity = $event->entity('ID', 'Name');
    });

    deliver(signed());
    expect($entity)->toBeInstanceOf(Account::class)->and($entity->Name)->toBe('Acme');
    Http::assertSent(fn (Request $request) => str_contains($request->url(), '/v1/100/crm/Accounts'));

    deliver(signed(['Action' => 'Delete']));
    expect($entity)->toBeNull();
});

it('finds the connections by division when the url names none', function () {
    Queue::fake();
    Event::fake([WebhookRejected::class]);
    $this->connect('a', division: 100);
    $this->connect('b', division: 100);
    $this->connect('c', division: 300);

    deliver(signed(), '/exact-online/webhook')->assertOk();
    Queue::assertPushed(ProcessWebhook::class, 2);

    deliver(signed(['Division' => 999]), '/exact-online/webhook')->assertOk();
    Queue::assertPushed(ProcessWebhook::class, 2);
    Event::assertDispatched(WebhookRejected::class);
});

it('lets a repeat through when queueing failed', function () {
    Queue::shouldReceive('connection')->andThrow(new RuntimeException('queue down'))->once();
    config(['exact-online.webhooks.queue_connection' => 'redis']);
    deliver(signed())->assertServerError();

    Queue::clearResolvedInstances();
    Queue::fake();
    deliver(signed())->assertOk();
    Queue::assertPushed(ProcessWebhook::class, 1);
});

it('brings subscriptions in line', function () {
    $this->connect();
    $url = 'https://app.test/hook';
    Http::fake(['*' => fn (Request $request) => match ($request->method()) {
        'GET' => Http::response(rows([
            ['ID' => GUID, 'Topic' => 'Accounts', 'CallbackURL' => $url],
            ['ID' => str_replace('1', '2', GUID), 'Topic' => 'Items', 'CallbackURL' => 'https://old.test'],
            ['ID' => str_replace('1', '3', GUID), 'Topic' => 'Projects', 'CallbackURL' => $url],
        ])),
        'POST' => $request['Topic'] === 'Quotations'
            ? Http::response(exactError('Data already exists'), 500)
            : Http::response(['d' => ['ID' => GUID]], 201),
        default => Http::response('', 204),
    }]);

    expect(ExactOnline::webhookSubscriptions()->ensure([Topic::Accounts, 'Accounts', Topic::Items, 'SalesInvoices', 'Quotations'], $url, prune: true))
        ->toBe(['created' => ['SalesInvoices'], 'updated' => ['Items'], 'kept' => ['Accounts'], 'blocked' => ['Quotations'], 'removed' => ['Projects']]);
    // Escaped slashes make Exact fail.
    Http::assertSent(fn (Request $request) => $request->body() === '{"Topic":"SalesInvoices","CallbackURL":"https://app.test/hook"}');
    Http::assertSent(fn (Request $request) => $request->method() === 'PUT' && $request->body() === '{"CallbackURL":"https://app.test/hook"}');
});

it('accepts that someone else subscribed already, but no other failure', function () {
    $this->connect();
    Http::fakeSequence()->push(exactError('Gegeven bestaat reeds.'), 500)->push(exactError('Invalid: Post to callback URL endpoint returns 500'), 500);

    expect(ExactOnline::webhookSubscriptions()->subscribe(Topic::Items, 'https://app.test/hook'))->toBeNull()
        ->and(fn () => ExactOnline::webhookSubscriptions()->subscribe(Topic::Items, 'https://app.test/hook'))->toThrow(RequestRejectedException::class)
        ->and(fn () => ExactOnline::webhookSubscriptions()->subscribe(Topic::Items, 'http://app.test/hook'))->toThrow(ConfigurationException::class);
});

it('keeps retrying while Exact is down, but not for a broken listener', function (Closure $listener, int $runs) {
    $this->connect();
    config(['queue.default' => 'database', 'queue.connections.database.connection' => null]);
    Schema::create('jobs', function ($table) {
        $table->id();
        $table->string('queue');
        $table->longText('payload');
        $table->unsignedTinyInteger('attempts');
        $table->unsignedInteger('reserved_at')->nullable();
        $table->unsignedInteger('available_at');
        $table->unsignedInteger('created_at');
    });
    $count = 0;
    Http::fake(['*' => Http::response('', 503)]);
    ExactOnline::webhooks()->on('*', function ($event) use ($listener, &$count) {
        $count++;
        $listener($event);
    });
    deliver(signed())->assertOk();

    foreach (range(1, 6) as $ignored) {
        $this->artisan('queue:work', ['--once' => true, '--sleep' => 0]);
        $this->travel(61)->minutes();
        $this->connect();
    }

    expect($count)->toBe($runs)
        ->and(config('exact-online.http.retries'))->toBe(2);
})->with([
    'outage' => [fn ($event) => $event->entity('ID'), 6],
    'bug' => [fn ($event) => throw new LogicException('bug'), 3],
]);

it('lets Exact repeat a webhook that failed without a queue', function () {
    $this->connect();
    Http::fake(['*' => Http::response('', 503)]);
    $runs = 0;
    ExactOnline::webhooks()->on('*', function ($event) use (&$runs) {
        $runs++;
        $event->entity('ID');
    });

    deliver(signed())->assertServerError();
    deliver(signed())->assertServerError();
    expect($runs)->toBe(2);
});
