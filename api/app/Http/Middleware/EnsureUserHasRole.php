<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        abort_unless($user !== null, 401);
        abort_unless(in_array($user->role->value, $roles, true), 403);

        $isQuestionnaireRoute = $request->routeIs('traveler.questionnaire.*')
            || $request->is('api/v1/traveler/questionnaire');

        if (
            $user->isTraveler()
            && ! $user->profile_completed
            && ! $isQuestionnaireRoute
        ) {
            if ($request->expectsJson()) {
                return new JsonResponse([
                    'message' => 'Traveler questionnaire must be completed before accessing this resource.',
                    'code' => 'profile_incomplete',
                ], 409);
            }

            return redirect()->route('traveler.questionnaire.edit');
        }

        return $next($request);
    }
}
