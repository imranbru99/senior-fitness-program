<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'senior fitness portland steadystride intake',
            'a' => 'Steadystride books senior fitness intakes in Portland. Call (503) 555-0191 or use the contact form.',
        ],
        [
            'q' => 'balance lab fall prevention',
            'a' => 'Balance labs train fall-prevention drills with coach spotting.',
        ],
        [
            'q' => 'chair strength seated stand',
            'a' => 'Chair strength offers seated and stand options for functional power.',
        ],
        [
            'q' => 'mobility flow range of motion',
            'a' => 'Mobility flows prioritize gentle range-of-motion sequences.',
        ],
        [
            'q' => 'walking club neighborhood routes',
            'a' => 'Walking clubs include pace options and cool-downs.',
        ],
        [
            'q' => 'caregiver partner session spotting',
            'a' => 'Partner sessions teach safe spotting and home carryover.',
        ],
        [
            'q' => 'beaverton lake oswego pearl district',
            'a' => 'We serve Portland, Beaverton, Lake Oswego, and the Pearl District.',
        ],
        [
            'q' => 'membership pricing booking',
            'a' => 'Ask about memberships during booking; staff note scope on the member record.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for senior fitness / balance and mobility about: {$prompt}",
            'description' => "Write a compelling service description for senior fitness class or membership: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a senior fitness program SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this senior fitness program operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Steadystride Fitness. We run senior fitness programs in Portland. Ask about an intake — or call (503) 555-0191.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Steadystride Fitness assistant for a Portland, OR senior fitness program. Be concise about classes and booking. Never invent medical diagnoses or prescribe treatment.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Steadystride Fitness assistant for a Portland, OR senior fitness program. Be concise about classes and booking. Never invent medical diagnoses or prescribe treatment.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}