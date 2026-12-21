<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiQuizService
{
    /**
     * Generate an NDA/CDS/AFCAT exam-style MCQ for a given news item using Google Gemini API.
     *
     * @param string $title
     * @param string $summary
     * @param string $category
     * @param string $subcategory
     * @return array|null
     */
    public static function generateMcq(string $title, string $summary, string $category = 'National', string $subcategory = ''): ?array
    {
        $apiKey = config('services.gemini.api_key', env('GEMINI_API_KEY'));
        $model = config('services.gemini.model', 'gemini-flash-lite-latest');

        if (empty($apiKey)) {
            return null;
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $prompt = <<<PROMPT
You are a senior exam paper setter for UPSC NDA (National Defence Academy), CDS (Combined Defence Services), and AFCAT exams.
Generate exactly 1 high-yield, direct, factual Multiple Choice Question (MCQ) based on the following current affairs news item.

[NEWS ITEM]
Category: {$category}
Subcategory: {$subcategory}
Headline: {$title}
Details: {$summary}

[EXAM GUIDELINES]
1. Target high-value exam facts: weapon names/ranges/types, bilateral joint military exercise names & partner countries, newly appointed chiefs/dignitaries, sports medalists & venues, space launch vehicles/satellites (ISRO/DRDO), key economic terms/rates (RBI), or national schemes.
2. Provide exactly 4 plausible, distinct options (A, B, C, D). Do NOT create repetitive or dummy options.
3. Provide the correct answer option letter ('A', 'B', 'C', or 'D').
4. Provide a crisp 1-to-2 sentence factual explanation strictly highlighting the core GK takeaway.

[OUTPUT FORMAT]
Respond ONLY with valid JSON strictly matching this schema:
{
  "question": "string (direct NDA/CDS exam question)",
  "options": {
    "A": "string",
    "B": "string",
    "C": "string",
    "D": "string"
  },
  "correct_option": "A",
  "explanation": "string (crisp 1-2 sentence explanation)"
}
PROMPT;

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.2,
                'maxOutputTokens' => 500,
            ]
        ];

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withOptions([
                'verify' => false,
                'timeout' => 15,
            ])->post($url, $payload);

            if ($response->successful()) {
                $json = $response->json();
                $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? null;

                if ($text) {
                    $decoded = json_decode($text, true);
                    if ($decoded && isset($decoded['question'], $decoded['options'], $decoded['correct_option'])) {
                        // Normalize options to A, B, C, D
                        $formattedOptions = [];
                        if (isset($decoded['options']['A'])) {
                            $formattedOptions = [
                                'A' => (string)($decoded['options']['A'] ?? ''),
                                'B' => (string)($decoded['options']['B'] ?? ''),
                                'C' => (string)($decoded['options']['C'] ?? ''),
                                'D' => (string)($decoded['options']['D'] ?? ''),
                            ];
                        } elseif (is_array($decoded['options']) && count($decoded['options']) >= 4) {
                            $keys = ['A', 'B', 'C', 'D'];
                            $vals = array_values($decoded['options']);
                            for ($i = 0; $i < 4; $i++) {
                                $formattedOptions[$keys[$i]] = (string)($vals[$i] ?? '');
                            }
                        }

                        $correctKey = strtoupper(trim((string)$decoded['correct_option']));
                        if (!in_array($correctKey, ['A', 'B', 'C', 'D'])) {
                            $correctKey = 'A';
                        }

                        return [
                            'question' => trim((string)$decoded['question']),
                            'options' => $formattedOptions,
                            'correct_option' => $correctKey,
                            'explanation' => trim((string)($decoded['explanation'] ?? '')),
                            'generated_by' => 'gemini_ai',
                        ];
                    }
                }
            } else {
                Log::warning('Gemini API MCQ generation failed: ' . $response->status() . ' - ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('GeminiQuizService exception: ' . $e->getMessage());
        }

        return null;
    }
}
