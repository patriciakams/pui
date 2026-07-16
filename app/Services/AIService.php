<?php

namespace App\Services;

use App\Models\OfficialInformation;

class AIService
{
    public function analyzePublication(array $publicationData, array $bdoContext = []): array
    {
        $texte = trim($publicationData['content']);

        /*
        |--------------------------------------------------------------------------
        | ETAPE 1 : Vérification dans la base officielle
        |--------------------------------------------------------------------------
        */

        $information = OfficialInformation::whereRaw(
            "LOWER(TRIM(content)) = ?",
            [mb_strtolower($texte)]
        )->first();

        if ($information) {

            return [
                'score' => 100,
                'decision' => 'CONFIRMEE',
                'justification' => 'Information trouvée dans la base officielle.'
            ];

        }

        /*
        |--------------------------------------------------------------------------
        | ETAPE 2 : Vérification du contexte académique
        |--------------------------------------------------------------------------
        */

        $scriptContexte = base_path('modele/datasets/predict_contexte.py');

        $commande =
            'py "' .
            $scriptContexte .
            '" ' .
            escapeshellarg($texte);

        $resultat = trim(shell_exec($commande) ?? '');

        switch ($resultat) {

            case "ACADEMIQUE":

                return [

                    'score' => 60,

                    'decision' => 'NON_CONFIRMEE',

                    'justification' => 'Information académique mais absente de la base officielle.'

                ];

            case "HORS_ACADEMIQUE":

                return [

                    'score' => 100,

                    'decision' => 'HORS_CAMPUS',

                    'justification' => 'Publication hors du cadre académique.'

                ];

            case "NON_RECONNU":

                return [

                    'score' => 20,

                    'decision' => 'FAUSSE_INFO',

                    'justification' => 'Information inconnue ou non reconnue.'

                ];

            default:

                return [

                    'score' => 20,

                    'decision' => 'FAUSSE_INFO',

                    'justification' => 'Le modèle n\'a pas pu classifier cette publication.'

                ];
        }
    }

    public function compareWithOfficialDatabase(array $publication): array
    {
        return [];
    }

    public function classifyPublication(array $publication): array
    {
        return [];
    }
}