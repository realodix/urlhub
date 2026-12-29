<?php

namespace App\Http\Middleware;

use App\Services\KeyGeneratorService;
use App\Settings\GeneralSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Uri;

class UrlHubLinkChecker
{
    /**
     * Handle an incoming request.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, \Closure $next)
    {
        // 1. Check access permissions
        abort_unless(
            auth()->check() || app(GeneralSettings::class)->public_shortening,
            403,
        );

        // 2. Check if the long URL contains the current host or the app URL
        if (
            str_contains($request->long_url, $request->getHost())
            || str_contains($request->long_url, Uri::of(config('app.url'))->host())
        ) {
            return redirect()->back()
                ->with('flash_error', 'Sorry, we do not allow shortening internal links.');
        }

        // 3. Ensure that unique random keys can be generated
        if (app(KeyGeneratorService::class)->remainingCapacity() === 0) {
            return redirect()->back()
                ->with(
                    'flash_error',
                    'Sorry, our service is currently under maintenance.',
                );
        }

        return $next($request);
    }
}
