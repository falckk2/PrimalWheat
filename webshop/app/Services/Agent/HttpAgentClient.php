<?php

namespace App\Services\Agent;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Talks to the Python LangGraph agent service over HTTPS. Falls back to a
 * polite error message when the cloud service is unreachable, so the shop
 * never breaks because of the assistant.
 */
class HttpAgentClient implements AgentClientInterface
{
    public function chat(string $sessionId, string $message, string $locale): array
    {
        try {
            $response = Http::withHeaders(['X-API-Key' => config('agent.api_key')])
                ->timeout((int) config('agent.timeout'))
                ->post(rtrim(config('agent.url'), '/').'/api/chat', [
                    'session_id' => $sessionId,
                    'message' => $message,
                    'locale' => $locale,
                ])
                ->throw();

            return [
                'reply' => (string) $response->json('reply'),
                'intent' => (string) $response->json('intent', 'general'),
            ];
        } catch (\Throwable $e) {
            Log::warning('Agent service unavailable', ['error' => $e->getMessage()]);

            return [
                'reply' => __('The assistant is unavailable right now. Please try again in a moment.'),
                'intent' => 'error',
            ];
        }
    }
}
