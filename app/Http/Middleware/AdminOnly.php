<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    private array $adminEmails = [
        'viewbrilliant251@gmail.com',
        'iemazharuddin3@gmail.com',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $email = strtolower(auth()->user()->email);

        if (!in_array($email, $this->adminEmails, true)) {
            return redirect()->route('orders.index')
                ->with('error', 'You do not have admin permission.');
        }

        return $next($request);
    }
}
