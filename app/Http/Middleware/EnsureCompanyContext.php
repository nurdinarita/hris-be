<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureCompanyContext
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Platform role boleh lintas company
        if (in_array($user->role, ['owner', 'platform_staff', 'support'])) {
            return $next($request);
        }

        // User HR / employee wajib punya company
        if (!$user->company_id) {
            return response()->json([
                'message' => 'Company context not found.'
            ], 403);
        }

        // Inject ke request (read-only)
        $request->merge([
            'company_id' => $user->company_id
        ]);

        return $next($request);
    }
}
