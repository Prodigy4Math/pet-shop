<?php

return [
    'driver' => env('AI_DRIVER', 'ollama'),
    'ollama_url' => env('OLLAMA_BASE_URL', 'http://127.0.0.1:11434'),
    'ollama_model' => env('OLLAMA_MODEL', 'qwen2.5:3b'),
    'timeout' => (int) env('AI_TIMEOUT', 90),
];
