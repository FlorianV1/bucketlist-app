<?php

namespace App\Http\Middleware;

use App\Enums\Category;
use App\Enums\Theme;
use Illuminate\Http\Request;
use Inertia\Middleware;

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
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'bio' => $user->bio,
                    'avatar_url' => $user->avatar_path ? asset('storage/'.$user->avatar_path) : null,
                    'theme' => $user->theme->value,
                    'is_public' => $user->is_public,
                    'is_admin' => $user->is_admin,
                ] : null,
            ],
            'flash' => [
                'status' => $request->session()->get('status'),
                'celebrate' => $request->session()->get('celebrate'),
            ],
            'categories' => Category::options(),
            'themes' => Theme::options(),
        ];
    }
}
