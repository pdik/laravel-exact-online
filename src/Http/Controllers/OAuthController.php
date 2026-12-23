<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Http\Controllers;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Pdik\ExactOnline\ExactOnline;

final readonly class OAuthController
{
    private const string STATE = 'exact-online.state';

    public function __construct(
        private ExactOnline $exact,
        private Repository $config,
    ) {}

    public function connect(Request $request): RedirectResponse
    {
        $state = Str::random(40);
        $request->session()->put(self::STATE, $state);

        return redirect()->away($this->exact->authorizationUrl($state));
    }

    public function callback(Request $request): RedirectResponse
    {
        $expected = $request->session()->pull(self::STATE);
        $state = $request->query('state');
        $code = $request->query('code');

        abort_unless(is_string($expected) && is_string($state) && hash_equals($expected, $state), 403, 'Invalid OAuth state.');
        abort_unless(is_string($code) && $code !== '', 400, 'Exact Online did not return an authorisation code.');

        $this->exact->authorize($code);

        return redirect()->to((string) $this->config->get('exact-online.oauth.redirect_to', '/'));
    }
}
