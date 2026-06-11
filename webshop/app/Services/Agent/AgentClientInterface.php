<?php

namespace App\Services\Agent;

interface AgentClientInterface
{
    /**
     * Send a chat message to the grain assistant.
     *
     * @return array{reply: string, intent: string}
     */
    public function chat(string $sessionId, string $message, string $locale): array;
}
