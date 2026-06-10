<?php

namespace App\Http\Controllers\API;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\CommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function __construct(protected CommentService $service)
    {
    }

    public function store(CommentRequest $request): JsonResponse
    {
        $comment = $this->service->create(array_merge($request->validated(), ['user_id' => Auth::id()]));

        return response()->json(new CommentResource($comment), 201);
    }

    public function update(CommentRequest $request, Comment $comment): JsonResponse
    {
        $this->authorizeAction($comment);

        $comment = $this->service->update($comment, $request->validated());

        return response()->json(new CommentResource($comment));
    }

    public function destroy(Comment $comment): JsonResponse
    {
        $this->authorizeAction($comment);
        $this->service->delete($comment);

        return response()->json(['message' => 'Commentaire supprimé.']);
    }

    protected function authorizeAction(Comment $comment): void
    {
        $user = Auth::user();

        if ($user->id !== $comment->user_id && !in_array($user->role, [Role::ADMIN->value, Role::MODERATOR->value], true)) {
            abort(403, 'Droits insuffisants pour modifier ce commentaire.');
        }
    }
}
