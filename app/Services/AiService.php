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
            'q' => 'how long dry cure time traffic',
            'a' => 'PitchLine sealcoating typically accepts foot traffic in 4–8 hours and vehicle traffic in 24 hours when overnight lows stay above about 50°F and rain is not expected. Full hardness continues over several days.',
        ],
        [
            'q' => 'driveway cost price estimate sealcoat',
            'a' => 'Most residential driveway sealcoating projects in Central Ohio run about $0.25–$0.55 per sq ft installed, depending on crack fill volume, oil-spot prep, and number of coats. Request a free curb measure for an exact quote.',
        ],
        [
            'q' => 'crack fill oil spot prep asphalt',
            'a' => 'We clean oil spots, fill cracks with rubberized asphalt, edge weeds, and blow debris before sealing. Skipping prep is the fastest way for a new coat to peel or look patchy.',
        ],
        [
            'q' => 'weather rain temperature schedule',
            'a' => 'We seal on dry pavement with a dry forecast and overnight lows that allow emulsion to cure. If storms move in, PitchLine reschedules — wet seal never lasts.',
        ],
        [
            'q' => 'warranty maintenance clean',
            'a' => 'Residential seal jobs include a 2-year workmanship warranty on adhesion when prep recommendations are followed. Avoid power washing for the first week and keep tire marks from turning hard until the film sets.',
        ],
        [
            'q' => 'commercial lot hoa street striping',
            'a' => 'For commercial lots and HOA streets we phase stalls, coordinate restriping, and provide resident notice plans. Ask about multi-year maintenance calendars for boards and property managers.',
        ],
        [
            'q' => 'schedule appointment quote contact',
            'a' => 'Call or text (614) 555-0192, use the contact form, or WhatsApp us. Curb visits for Columbus, Dublin, Westerville, and surrounding Central Ohio cities are usually available within 2–3 business days in season.',
        ],
        [
            'q' => 'peeling bubbles alligator pothole patch',
            'a' => 'Peeling often means oil under the film or sealing over wet pavement. Alligator cracking and potholes need patch first — sealcoating alone will not rebuild failed structure.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a driveway sealcoating company about: {$prompt}",
            'description' => "Write a compelling product/service description for driveway sealing: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a driveway sealcoating SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this driveway sealcoating operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching PitchLine Sealcoating. We seal residential driveways, fill cracks, and maintain small commercial lots across Central Ohio. Ask about cure times, crack fill, oil-spot prep, pricing, or scheduling—or call (614) 555-0192 for a free curb visit.';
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
                        'content' => 'You are the PitchLine Sealcoating assistant for a Columbus, OH driveway sealing company. Be concise, practical, and focused on sealcoating, crack fill, oil-spot prep, and asphalt care. Never invent illegal claims.',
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
                            ['text' => "You are PitchLine Sealcoating assistant (Columbus driveway sealing). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
