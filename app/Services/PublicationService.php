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
        $publication = $this->publicationRepository->create($data);

        $bdoContext = $this->officialInformationRepository->getLatestForAI(20);
        $report = $this->aiService->analyzePublication($publication->toArray(), $bdoContext);

        $this->aiReportRepository->create([
            'publication_id' => $publication->id,
            'score' => $report['score'],
            'decision' => $report['decision'],
            'justification' => $report['justification'],
        ]);

        $publication->update(['ai_status' => $report['decision']]);

        $this->notificationRepository->create([
            'user_id' => $publication->author_id,
            'type' => 'publication_validée',
            'message' => 'Votre publication a été enregistrée et analysée par le service IA.',
            'payload' => ['publication_id' => $publication->id],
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
