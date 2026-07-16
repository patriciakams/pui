<?php

namespace App\Services;

use App\Models\Publication;
use App\Repositories\AIReportRepository;
use App\Repositories\OfficialInformationRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\PublicationRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class PublicationService
{
    public function __construct(
        protected PublicationRepository $publicationRepository,
        protected AIService $aiService,
        protected AIReportRepository $aiReportRepository,
        protected NotificationRepository $notificationRepository,
        protected OfficialInformationRepository $officialInformationRepository
    ) {
    }

    public function list(array $filters, int $perPage = 12): LengthAwarePaginator
    {
        return $this->publicationRepository->paginate($filters, $perPage);
    }

  public function create(array $data): Publication
{
    // Analyse de la publication par les deux modèles IA
    $report = $this->aiService->analyzePublication($data);

    // Si la publication est hors campus, on refuse
    if ($report['decision'] === 'HORS_CAMPUS') {
        throw new \Exception("Cette publication ne concerne pas le cadre académique.");
    }

    // Si le modèle n'arrive pas à déterminer le contexte
    if ($report['decision'] === 'NON_RECONNU') {
      throw new \Exception("Contenu non reconnu");
    }

    // Enregistrement du résultat de l'analyse
    $data['ai_status'] = $report['decision'];
    $data['ai_score'] = $report['score'];
    $data['ai_reason'] = $report['justification'];

    // Création de la publication
    $publication = $this->publicationRepository->create($data);

    // Création du rapport IA
    $this->aiReportRepository->create([
        'publication_id' => $publication->id,
        'score' => $report['score'],
        'decision' => $report['decision'],
        'justification' => $report['justification'],
    ]);

    // Notification à l'utilisateur
    $this->notificationRepository->create([
        'user_id' => $publication->author_id,
        'type' => 'publication_validée',
        'message' => 'Votre publication a été analysée par le système IA.',
        'payload' => [
            'publication_id' => $publication->id,
        ],
    ]);

    return $publication;
}

    public function find(int $id): ?Publication
    {
        return $this->publicationRepository->find($id);
    }

    public function update(Publication $publication, array $data): Publication
    {
        if (isset($data['content']) || isset($data['title']) || isset($data['category'])) {
            $bdoContext = $this->officialInformationRepository->getLatestForAI(20);
            $report = $this->aiService->analyzePublication(array_merge($publication->toArray(), $data), $bdoContext);

            $this->aiReportRepository->create([
                'publication_id' => $publication->id,
                'score' => $report['score'],
                'decision' => $report['decision'],
                'justification' => $report['justification'],
            ]);

            $publication->update(['ai_status' => $report['decision']]);
        }

        return $this->publicationRepository->update($publication, $data);
    }

    public function updateAiStatus(Publication $publication, string $aiStatus): Publication
    {
        $publication->update(['ai_status' => $aiStatus]);
        return $publication;
    }

    public function delete(Publication $publication): void
    {
        $this->publicationRepository->delete($publication);
    }
}
