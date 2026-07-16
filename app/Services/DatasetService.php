<?php

namespace App\Services;

class DatasetService
{
    public function ajouterInformationAcademique(string $texte): void
    {
        $fichier = base_path('modele/datasets/dataset_academique_hors_academique.csv');

        if (!file_exists($fichier)) {
            return;
        }

        $fp = fopen($fichier, 'a');

        if ($fp === false) {
            return;
        }

        // Calcul du prochain id
        $lignes = file($fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $id = 1;

        if (count($lignes) > 1) {

            $derniere = str_getcsv(end($lignes));

            $id = ((int)$derniere[0]) + 1;
        }

        fputcsv($fp, [
            $id,
            $texte,
            "ACADEMIQUE"
        ]);

        fclose($fp);

    }
    public function reentrainerModele(): void
{
    $script = base_path('modele/datasets/preparation.py');

    $commande = 'py "' . $script . '"';

    shell_exec($commande);
}
}