<?php

namespace App\Http\Controllers;

use App\Services\Agent\AgentClientInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Server-side proxy to the Python agent service. Keeps the agent API key
 * out of the browser and ties chat sessions to the visitor's session id.
 */
class AgentChatController extends Controller
{
    public function __construct(private AgentClientInterface $agent) {}

    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $result = $this->agent->chat(
            sessionId: $request->session()->getId(),
            message: $validated['message'],
            locale: app()->getLocale(),
        );

        return response()->json($result);
    }
}
