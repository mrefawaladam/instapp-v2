<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Symfony\Component\HttpFoundation\Response;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'csrf_token' => csrf_token(),
        ];
    }

    /**
     * Handle Inertia responses and ensure CSRF cookie is set
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = parent::handle($request, $next);

        $csrfToken = csrf_token();
        $cookieName = 'XSRF-TOKEN';

        $secure = config('session.secure', false);
        $sameSite = config('session.same_site', 'lax');

        $response->headers->setCookie(
            cookie(
                $cookieName,
                $csrfToken,
                120, 
                '/',
                null,
                $secure, 
                false     
            )->withSameSite($sameSite)  
        );

        return $response;
    }
}
