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
            'q' => 'longevity hotel specialist san diego biomarker restorative lodging',
            'a' => 'Chronovale runs intake briefs, biomarker-match desks, longevity itinerary stacks, restorative lodging logistics, protocol packet routing, and stay-week support for San Diego travelers.',
        ],
        [
            'q' => 'intake brief hotels biomarker suite',
            'a' => 'Chronovale stores biomarker windows and the first suite hold with the brief.',
        ],
        [
            'q' => 'biomarker match desk consult panel notes',
            'a' => 'Match jobs publish consult times and panel notes.',
        ],
        [
            'q' => 'longevity itinerary protocol schedule backup',
            'a' => 'Longevity jobs store protocol notes and schedule backups.',
        ],
        [
            'q' => 'san diego la jolla del mar carlsbad service area',
            'a' => 'We serve San Diego, Southern California, and U.S. longevity hotel specialist corridors.',
        ],
        [
            'q' => 'cost price longevity hotel estimate',
            'a' => 'Fees depend on nights and biomarker depth. Chronovale quotes after the intake.',
        ],
        [
            'q' => 'whatsapp longevity hotels status',
            'a' => 'Message Chronovale on WhatsApp or call (858) 555-4923 for stay status.',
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
            'blog' => "Write a concise blog post outline and intro for a longevity hotel specialist about: {$prompt}",
            'description' => "Write a compelling service description for a longevity hotel specialist: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a longevity hotel specialist ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this longevity hotel specialist operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Chronovale Longevity Hotels. We match San Diego longevity hotels and biomarker suites. Ask about planning - or call (858) 555-4923.';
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
                        'content' => 'You are the Chronovale Longevity Hotels assistant for a San Diego, CA longevity hotel specialist. Be concise about intakes, biomarkers, and restorative suites. Never invent medical outcomes, longevity guarantees, or legal advice.',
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
                            ['text' => "You are the Chronovale Longevity Hotels assistant for a San Diego, CA longevity hotel specialist. Be concise about intakes, biomarkers, and restorative suites. Never invent medical outcomes, longevity guarantees, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
