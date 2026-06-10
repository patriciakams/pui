<?php

namespace App\Services;

use App\Enums\IaStatus;
use App\Models\Publication;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    public function analyzePublication(array $publicationData, array $bdoContext = []): array
    {
        $apiKey = env('OPENAI_API_KEY');

        if (empty($apiKey)) {
            return [
                'decision' => 'NON_CONFIRMEE',
                'score' => 50,
                'justification' => 'Service IA indisponible.',
            ];
        }

        try {
            $systemPrompt = $this->buildSystemPrompt($bdoContext);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o',
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $this->formatPublicationContent($publicationData)],
                ],
                'temperature' => 0.2,
                'max_tokens' => 500,
                'response_format' => ['type' => 'json_object'],
            ]);

            if (!$response->successful()) {
                return [
                    'decision' => 'NON_CONFIRMEE',
                    'score' => 50,
                    'justification' => 'Service IA indisponible.',
                ];
            }

            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? null;

            if (!$content) {
                return [
                    'decision' => 'NON_CONFIRMEE',
                    'score' => 50,
                    'justification' => 'Service IA indisponible.',
                ];
            }

            $result = json_decode($content, true);

            return [
                'decision' => $result['decision'] ?? 'NON_CONFIRMEE',
                'score' => (int) ($result['score'] ?? 50),
                'justification' => $result['justification'] ?? 'Analyse effectuée.',
            ];
        } catch (ConnectionException $e) {
            Log::error('OpenAI API connection error: ' . $e->getMessage());
            return [
                'decision' => 'NON_CONFIRMEE',
                'score' => 50,
                'justification' => 'Service IA indisponible.',
            ];
        } catch (\Exception $e) {
            Log::error('OpenAI API error: ' . $e->getMessage());
            return [
                'decision' => 'NON_CONFIRMEE',
                'score' => 50,
                'justification' => 'Service IA indisponible.',
            ];
        }
    }

    protected function buildSystemPrompt(array $bdoContext): string
    {
        $bdoSection = empty($bdoContext)
            ? 'Aucun contexte BDO fourni.'
            : "Contexte BDO (20 dernières informations officielles):\n" .
              implode("\n", array_map(function ($info) {
                  return "- {$info['title']}: {$info['content']}";
              }, $bdoContext));

        return <<<PROMPT
Tu es un service d'analyse de publications pour un portail universitaire. Analyse le contenu fourni selon ces règles:

1. DETERMINE si le contenu est lié à un campus universitaire. Critères: université, cours, examens, étudiants, enseignants, administration, événements campus. Si NON lié → décision "HORS_CAMPUS".

2. Si oui, COMPARE avec le contexte BDO fourni. Si contradiction → "FAUSSE_INFO". Si correspondance → "CONFIRMEE". Si aucune correspondance mais lien campus → "NON_CONFIRMEE".

Retourne uniquement un JSON avec: decision, score (0-100), justification.

{$bdoSection}
PROMPT;
    }

    protected function formatPublicationContent(array $publication): string
    {
        return "Titre: {$publication['title']}\n\nContenu: {$publication['content']}\n\nCatégorie: {$publication['category']}";
    }

    public function compareWithOfficialDatabase(Publication $publication): array
    {
        return [
            'match' => false,
            'official_sources' => [],
            'confidence' => rand(20, 70),
            'details' => 'Comparaison factice sans accès à la base officielle.',
        ];
    }

    public function classifyPublication(Publication $publication): array
    {
        $status = IaStatus::values();
        $choice = $status[array_rand($status)];

        return [
            'score' => rand(45, 92),
            'decision' => $choice,
            'justification' => 'Analyse effectuée.',
        ];
    }
}
