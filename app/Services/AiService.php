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
            'q' => 'cardiac surgery tourism agency boston cardiology clinic aftercare',
            'a' => 'Myoraft runs cardiology briefs, clinic-match desks, procedure stacks, records packet routing, recovery lodging logistics, and aftercare-week support for Boston cardiac travelers.',
        ],
        [
            'q' => 'cardiology brief goals imaging companions',
            'a' => 'Myoraft stores clinic windows and the first aftercare hold with the brief.',
        ],
        [
            'q' => 'clinic match desk OR clearance notes',
            'a' => 'Match jobs publish OR times and clearance notes.',
        ],
        [
            'q' => 'procedure stack aftercare schedule backup',
            'a' => 'Procedure jobs store aftercare notes and schedule backups.',
        ],
        [
            'q' => 'boston cambridge brookline newton service area',
            'a' => 'We serve Boston, Greater Boston, and U.S. cardiac surgery tourism corridors.',
        ],
        [
            'q' => 'cost price cardiac estimate',
            'a' => 'Fees depend on days and clinic depth. Myoraft quotes after the brief.',
        ],
        [
            'q' => 'whatsapp cardiac status',
            'a' => 'Message Myoraft on WhatsApp or call (617) 555-3704 for case status.',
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
            'blog' => "Write a concise blog post outline and intro for a cardiac surgery tourism agency about: {$prompt}",
            'description' => "Write a compelling service description for a cardiac surgery tourism agency: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a cardiac surgery tourism agency ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this cardiac surgery tourism agency operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Myoraft Heart Pathways. We run Boston cardiac circuits and clinic matches. Ask about planning - or call (617) 555-3704.';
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
                        'content' => 'You are the Myoraft Heart Pathways assistant for a Boston, MA cardiac surgery tourism agency. Be concise about cardiology briefs, clinics, and aftercare. Never invent medical outcomes, survival guarantees, or unsafe clinical advice.',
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
                            ['text' => "You are the Myoraft Heart Pathways assistant for a Boston, MA cardiac surgery tourism agency. Be concise about cardiology briefs, clinics, and aftercare. Never invent medical outcomes, survival guarantees, or unsafe clinical advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
