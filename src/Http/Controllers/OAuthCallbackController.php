<?php

namespace Tasklink\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Tasklink\Tasklink;

/**
 * Receives the OAuth redirect, exchanges the code for a token, and stores it for
 * the current owner. The owner is the authenticated user id by default; override by
 * passing ?owner= or by wrapping this route with your own controller.
 */
class OAuthCallbackController
{
    public function __invoke(Request $request, Tasklink $tasklink): JsonResponse
    {
        $code = (string) $request->query('code');

        if ($code === '') {
            return response()->json(['error' => 'Missing authorization code.'], 422);
        }

        $owner = (string) ($request->query('owner') ?? optional($request->user())->getAuthIdentifier() ?? 'default');

        $tasklink->handleCallback($code, $owner);

        return response()->json(['connected' => true, 'owner' => $owner]);
    }
}
