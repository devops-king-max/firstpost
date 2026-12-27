<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Default AI Provider Names
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the AI providers below should be the
    | default for AI operations when no explicit provider is provided
    | for the operation. This should be any provider defined below.
    |
    */

    'default' => env('AI_TEXT_PROVIDER', 'openai'),
    /*
    | The provider and model the post writing assistant uses. Writing a whole
    | post in a team's own voice benefits from a stronger model than the quick
    | helpers (e.g. AI_WRITING_PROVIDER=anthropic, AI_WRITING_MODEL=claude-sonnet-5-5).
    | Leave both empty to use the default text provider and its default model.
    */
    'writing_provider' => env('AI_WRITING_PROVIDER'),
    'writing_model' => env('AI_WRITING_MODEL'),

    /*
    | Caption for ideas imported from a content plan (content-plan:sync). The
    | default is Cloudflare Workers AI (Llama), so no Gemini key is needed; set
    | AI_CONTENT_PLAN_PROVIDER=gemini to write it with Gemini instead. The image
    | is chosen by trypost.content_plan.image_provider (CONTENT_PLAN_IMAGE_PROVIDER).
    */
    'content_plan_provider' => env('AI_CONTENT_PLAN_PROVIDER', 'cloudflare'),
    'content_plan_model' => env('AI_CONTENT_PLAN_MODEL'),

    /*
    | Monthly content ideas ("Ý tưởng content"). Claude by default; when that provider has no key,
    | the default text provider and its default model are used instead.
    */
    'content_ideas_provider' => env('AI_CONTENT_IDEAS_PROVIDER', 'anthropic'),
    'content_ideas_model' => env('AI_CONTENT_IDEAS_MODEL', 'claude-sonnet-5-5'),

    'default_for_audio' => env('AI_AUDIO_PROVIDER', 'openai'),
    'default_for_transcription' => env('AI_TRANSCRIPTION_PROVIDER', 'openai'),
    'default_for_embeddings' => env('AI_EMBEDDINGS_PROVIDER', 'openai'),
    'default_for_reranking' => env('AI_RERANKING_PROVIDER', 'cohere'),

    /*
    |--------------------------------------------------------------------------
    | Caching
    |--------------------------------------------------------------------------
    |
    | Below you may configure caching strategies for AI related operations
    | such as embedding generation. You are free to adjust these values
    | based on your application's available caching stores and needs.
    |
    */

    'caching' => [
        'embeddings' => [
            'cache' => false,
            'store' => env('CACHE_STORE', 'database'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | AI Providers
    |--------------------------------------------------------------------------
    |
    | Below are each of your AI providers defined for this application. Each
    | represents an AI provider and API key combination which can be used
    | to perform tasks like text and audio creation via agents.
    |
    */

    'providers' => [
        // Workers AI through its OpenAI-compatible Chat Completions endpoint.
        'cloudflare' => [
            'driver' => 'openai-compatible',
            'key' => env('CLOUDFLARE_AI_API_TOKEN'),
            'url' => rtrim((string) env('CLOUDFLARE_API_URL', 'https://api.cloudflare.com'), '/').'/client/v4/accounts/'.env('CLOUDFLARE_ACCOUNT_ID').'/ai/v1',
            'models' => [
                'text' => ['default' => env('CONTENT_PLAN_TEXT_MODEL', '@cf/meta/llama-3.3-70b-instruct-fp8-fast')],
            ],
        ],

        'anthropic' => [
            'driver' => 'anthropic',
            'key' => env('ANTHROPIC_API_KEY'),
            'url' => env('ANTHROPIC_URL', 'https://api.anthropic.com/v1'),
            'models' => [
                'text' => ['default' => env('ANTHROPIC_TEXT_MODEL')],
            ],
        ],

        // "Tạo ảnh": the Claude API itself, or the bridge to a Claude Code login (docker/claude-bridge), which speaks the same API.
        'image_studio' => [
            'driver' => 'anthropic',
            'key' => env('IMAGE_STUDIO_AI_KEY'),
            'url' => env('IMAGE_STUDIO_AI_URL', 'https://api.anthropic.com/v1'),
        ],

        'azure' => [
            'driver' => 'azure',
            'key' => env('AZURE_OPENAI_API_KEY'),
            'url' => env('AZURE_OPENAI_URL'),
            'api_version' => env('AZURE_OPENAI_API_VERSION', '2025-04-01-preview'),
            'deployment' => env('AZURE_OPENAI_DEPLOYMENT', 'gpt-4o'),
            'embedding_deployment' => env('AZURE_OPENAI_EMBEDDING_DEPLOYMENT', 'text-embedding-3-small'),
            'store' => env('AZURE_OPENAI_STORE', true),
        ],

        'bedrock' => [
            'driver' => 'bedrock',
            'region' => env('AWS_BEDROCK_REGION', 'us-east-1'),
            'key' => env('AWS_BEARER_TOKEN_BEDROCK'),
            'access_key_id' => env('AWS_ACCESS_KEY_ID'),
            'secret_access_key' => env('AWS_SECRET_ACCESS_KEY'),
            'session_token' => env('AWS_SESSION_TOKEN'),
            'use_default_credential_provider' => env('AWS_USE_DEFAULT_CREDENTIALS', true),
            'assume_role' => [
                'arn' => env('AWS_BEDROCK_ASSUME_ROLE_ARN'),
                'session_name' => env('AWS_BEDROCK_ASSUME_ROLE_SESSION_NAME'),
                'duration_seconds' => env('AWS_BEDROCK_ASSUME_ROLE_DURATION_SECONDS'),
                'external_id' => env('AWS_BEDROCK_ASSUME_ROLE_EXTERNAL_ID'),
            ],
            'models' => [
                'text' => ['default' => env('AWS_BEDROCK_TEXT_MODEL')],
                'embeddings' => ['default' => env('AWS_BEDROCK_EMBEDDINGS_MODEL')],
            ],
        ],

        'cohere' => [
            'driver' => 'cohere',
            'key' => env('COHERE_API_KEY'),
            'models' => [
                'embeddings' => ['default' => env('COHERE_EMBEDDINGS_MODEL')],
                'reranking' => ['default' => env('COHERE_RERANKING_MODEL')],
            ],
        ],

        'deepseek' => [
            'driver' => 'deepseek',
            'key' => env('DEEPSEEK_API_KEY'),
            'models' => [
                'text' => ['default' => env('DEEPSEEK_TEXT_MODEL')],
            ],
        ],

        'eleven' => [
            'driver' => 'eleven',
            'key' => env('ELEVENLABS_API_KEY'),
            'models' => [
                'audio' => ['default' => env('ELEVENLABS_AUDIO_MODEL')],
                'transcription' => ['default' => env('ELEVENLABS_TRANSCRIPTION_MODEL')],
            ],
        ],

        'gemini' => [
            'driver' => 'gemini',
            'key' => env('GEMINI_API_KEY'),
            'url' => env('GEMINI_URL', 'https://generativelanguage.googleapis.com/v1beta/'),
            'models' => [
                'text' => ['default' => env('GEMINI_TEXT_MODEL')],
                'audio' => ['default' => env('GEMINI_AUDIO_MODEL')],
                'transcription' => ['default' => env('GEMINI_TRANSCRIPTION_MODEL')],
                'embeddings' => ['default' => env('GEMINI_EMBEDDINGS_MODEL')],
                'image' => ['default' => env('GEMINI_IMAGE_MODEL', 'gemini-3.1-flash-image-preview')],
            ],
        ],

        'groq' => [
            'driver' => 'groq',
            'key' => env('GROQ_API_KEY'),
            'models' => [
                'text' => ['default' => env('GROQ_TEXT_MODEL')],
            ],
        ],

        'jina' => [
            'driver' => 'jina',
            'key' => env('JINA_API_KEY'),
            'models' => [
                'embeddings' => ['default' => env('JINA_EMBEDDINGS_MODEL')],
                'reranking' => ['default' => env('JINA_RERANKING_MODEL')],
            ],
        ],

        'mistral' => [
            'driver' => 'mistral',
            'key' => env('MISTRAL_API_KEY'),
            'models' => [
                'text' => ['default' => env('MISTRAL_TEXT_MODEL')],
                'transcription' => ['default' => env('MISTRAL_TRANSCRIPTION_MODEL')],
                'embeddings' => ['default' => env('MISTRAL_EMBEDDINGS_MODEL')],
            ],
        ],

        'ollama' => [
            'driver' => 'ollama',
            'key' => env('OLLAMA_API_KEY', ''),
            'url' => env('OLLAMA_URL', 'http://localhost:11434'),
            'models' => [
                'text' => ['default' => env('OLLAMA_TEXT_MODEL')],
                'embeddings' => ['default' => env('OLLAMA_EMBEDDINGS_MODEL')],
            ],
        ],

        'openai' => [
            'driver' => 'openai',
            'key' => env('OPENAI_API_KEY'),
            'url' => env('OPENAI_URL', 'https://api.openai.com/v1'),
            'store' => env('OPENAI_STORE', true),
            'models' => [
                'text' => ['default' => env('OPENAI_TEXT_MODEL')],
                'audio' => ['default' => env('OPENAI_AUDIO_MODEL')],
                'transcription' => ['default' => env('OPENAI_TRANSCRIPTION_MODEL')],
                'embeddings' => ['default' => env('OPENAI_EMBEDDINGS_MODEL')],
            ],
        ],

        'openai-compatible' => [
            'driver' => 'openai-compatible',
            'url' => env('OPENAI_COMPATIBLE_URL'),
            'key' => env('OPENAI_COMPATIBLE_API_KEY'),
            // OpenCode Go refuses chat requests without a session id to route them by.
            'headers' => array_filter([
                'x-opencode-session' => env('OPENAI_COMPATIBLE_SESSION_ID'),
            ]),
            'models' => [
                'text' => ['default' => env('OPENAI_COMPATIBLE_TEXT_MODEL')],
                'embeddings' => ['default' => env('OPENAI_COMPATIBLE_EMBEDDINGS_MODEL')],
            ],
        ],

        'openrouter' => [
            'driver' => 'openrouter',
            'key' => env('OPENROUTER_API_KEY'),
            'models' => [
                'text' => ['default' => env('OPENROUTER_TEXT_MODEL')],
                'audio' => ['default' => env('OPENROUTER_AUDIO_MODEL')],
                'transcription' => ['default' => env('OPENROUTER_TRANSCRIPTION_MODEL')],
                'embeddings' => ['default' => env('OPENROUTER_EMBEDDINGS_MODEL')],
            ],
        ],

        'voyageai' => [
            'driver' => 'voyageai',
            'key' => env('VOYAGEAI_API_KEY'),
            'models' => [
                'embeddings' => ['default' => env('VOYAGEAI_EMBEDDINGS_MODEL')],
                'reranking' => ['default' => env('VOYAGEAI_RERANKING_MODEL')],
            ],
        ],

        'xai' => [
            'driver' => 'xai',
            'key' => env('XAI_API_KEY'),
            'models' => [
                'text' => ['default' => env('XAI_TEXT_MODEL')],
            ],
        ],
    ],
];
