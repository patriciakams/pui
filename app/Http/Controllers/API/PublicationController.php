<?php

namespace App\Http\Controllers\API;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\PublicationRequest;
use App\Http\Resources\PublicationResource;
use App\Services\PublicationFileService;
use App\Services\PublicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Publication;

class PublicationController extends Controller
{
    public function __construct(
        protected PublicationService $service,
        protected PublicationFileService $fileService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $publications = $this->service->list($request->query(), $request->query('per_page', 12));

        return response()->json([
            'data' => PublicationResource::collection($publications),
            'meta' => [
                'current_page' => $publications->currentPage(),
                'per_page' => $publications->perPage(),
                'total' => $publications->total(),
            ],
        ]);
    }

    public function store(PublicationRequest $request): JsonResponse
    {
        $data = $this->preparePublicationData($request);

        $publication = $this->service->create($data);

        return response()->json(new PublicationResource($publication), 201);
    }

    public function show(Publication $publication): JsonResponse
    {
        return response()->json(['data' => new PublicationResource($this->service->find($publication->id))]);
    }

    public function update(PublicationRequest $request, Publication $publication): JsonResponse
    {
        $this->authorizeAction($publication->author_id);

        $publication = $this->service->update($publication, $this->preparePublicationData($request, $publication));

        return response()->json(new PublicationResource($publication));
    }

    public function destroy(Publication $publication): JsonResponse
    {
        $this->authorizeAction($publication->author_id);
        $this->fileService->deleteStored($publication->image);
        $this->fileService->deleteStored($publication->document_pdf);
        $this->service->delete($publication);

        return response()->json(['message' => 'Publication supprimée avec succès.']);
    }

    public function updateAiStatus(Request $request, Publication $publication): JsonResponse
    {
        $this->authorizeModerator();

        $request->validate([
            'ai_status' => ['required', 'in:EN_ATTENTE,CONFIRMEE,NON_CONFIRMEE,FAUSSE_INFO,HORS_CAMPUS'],
        ]);

        $publication = $this->service->updateAiStatus($publication, $request->ai_status);

        return response()->json(new PublicationResource($publication));
    }

    protected function authorizeAction(int $authorId): void
    {
        $user = Auth::user();

        if ($user->id !== $authorId && !in_array($user->role, [Role::ADMIN->value, Role::MODERATOR->value], true)) {
            abort(403, 'Droits insuffisants.');
        }
    }

    protected function authorizeModerator(): void
    {
        $user = Auth::user();

        if (!in_array($user->role, [Role::ADMIN->value, Role::MODERATOR->value], true)) {
            abort(403, 'Seuls les modérateurs et administrateurs peuvent modifier le statut IA.');
        }
    }

    protected function preparePublicationData(PublicationRequest $request, ?Publication $existing = null): array
    {
        $data = $request->validated();
        unset($data['image_file'], $data['document_file']);

        $data['author_id'] = $existing?->author_id ?? Auth::id();
        $data['ai_status'] = $data['ai_status'] ?? $existing?->ai_status ?? 'EN_ATTENTE';

        if ($request->hasFile('image_file')) {
            $this->fileService->deleteStored($existing?->image);
            $data['image'] = $this->fileService->storeImage($request->file('image_file'));
        } elseif (!array_key_exists('image', $data) && $existing) {
            $data['image'] = $existing->image;
        }

        if ($request->hasFile('document_file')) {
            $this->fileService->deleteStored($existing?->document_pdf);
            $data['document_pdf'] = $this->fileService->storeDocument($request->file('document_file'));
        } elseif (!array_key_exists('document_pdf', $data) && $existing) {
            $data['document_pdf'] = $existing->document_pdf;
        }

        return $data;
    }
}
