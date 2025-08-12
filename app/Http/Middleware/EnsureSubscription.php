<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user()->hasRole('superadmin') || auth()->user()->hasRole('demo')) {
            return $next($request);
        }

        $user = User::find(business_id());
        if (!$user->last_subscription) {
            return redirect()->back()->with('error', 'You have no subscription, please contact FourBIT.');
        }

        if ($user->last_subscription->end_date < now()) {
            return redirect()->back()->with('error', 'Your subscription has expired, please contact FourBIT.');
        }

        return $next($request);
    }
}
