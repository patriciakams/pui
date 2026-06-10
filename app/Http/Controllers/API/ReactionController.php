<?php

namespace App\Http\Controllers\API;

use App\Enums\ReactionType;
use App\Http\Controllers\Controller;
use App\Services\ReactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReactionController extends Controller
{
    public function __construct(protected ReactionService $service)
    {
    }

    public function toggle(Request $request): JsonResponse
    {
        $request->validate([
            'publication_id' => ['required', 'integer', 'exists:publications,id'],
            'type' => ['required', 'string', 'in:'.implode(',', ReactionType::values())],
        ]);

        $reaction = $this->service->toggle(
            $request->input('publication_id'),
            Auth::id(),
            $request->input('type')
        );

        if (!$reaction->exists) {
            return response()->json(['message' => 'Réaction supprimée.']);
        }

        return response()->json(['message' => 'Réaction enregistrée.', 'reaction' => $reaction]);
    }
}
