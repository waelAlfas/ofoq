<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventSuspendedMutation
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && method_exists($user, 'isSuspended') && $user->isSuspended() && ! $request->isMethodSafe()) {
            return back()->withErrors([
                'suspended' => 'حسابك معلّق حالياً (وضع القراءة فقط). لا يمكنك تنفيذ أي تعديلات أو حذف.',
            ]);
        }

        return $next($request);
    }
}
