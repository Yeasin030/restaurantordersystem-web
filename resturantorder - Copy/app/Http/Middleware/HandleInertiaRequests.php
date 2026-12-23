<?php

namespace App\Http\Middleware;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user() ?? Auth::guard('customers')->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user instanceof Customer
                    ? $user->only(['id', 'name', 'email', 'phone'])
                    : $user?->only(['id', 'name', 'email', 'phone', 'role']),
            ],
            'flash' => [
                'order_confirmation' => $request->session()->get('order_confirmation'),
                'status' => $request->session()->get('status'),
            ],
        ];
    }
}
