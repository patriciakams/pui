<?php

namespace App\Services;

use App\Models\OfficialInformation;
use App\Repositories\OfficialInformationRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class OfficialInformationService
{
  public function __construct(
    protected OfficialInformationRepository $repository,
    protected DatasetService $datasetService
) {
}

    public function list(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

public function create(array $data): OfficialInformation
{
    $information = $this->repository->create($data);

    // Ajouter l'information au dataset
    $this->datasetService->ajouterInformationAcademique(
        $information->content
    );

    // Réentraîner le modèle
    $this->datasetService->reentrainerModele();

    return $information;
}

    public function find(int $id): ?OfficialInformation
    {
        return $this->repository->find($id);
    }

    public function update(OfficialInformation $information, array $data): OfficialInformation
    {
        return $this->repository->update($information, $data);
    }

    public function delete(OfficialInformation $information): void
    {
        $this->repository->delete($information);
    }
    public function retrainModel()
{
    $script = base_path('modele/datasets/preparation.py');

    $commande = 'py "' . $script . '"';

    $resultat = shell_exec($commande);

    return response()->json([
        'message' => 'Le modèle a été réentraîné avec succès.',
        'output' => $resultat
    ]);
}
}
