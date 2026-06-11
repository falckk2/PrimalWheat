<?php

return [
    // Base URL of the Python agent service (FastAPI on Cloud Run/Render).
    'url' => env('AGENT_URL', 'http://localhost:8081'),

    // Shared secret — must match AGENT_API_KEY in the agent service.
    'api_key' => env('AGENT_API_KEY', 'dev-key'),

    'timeout' => (int) env('AGENT_TIMEOUT', 30),
];
