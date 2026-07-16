<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\OfficialInformationRequest;
use App\Http\Resources\OfficialInformationResource;
use App\Services\OfficialInformationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\OfficialInformation;

class OfficialInformationController extends Controller
{
    public function __construct(protected OfficialInformationService $service)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $records = $this->service->list($request->query(), $request->query('per_page', 15));

        return response()->json([
            'data' => OfficialInformationResource::collection($records),
            'meta' => [
                'current_page' => $records->currentPage(),
                'per_page' => $records->perPage(),
                'total' => $records->total(),
            ],
        ]);
    }

   public function store(OfficialInformationRequest $request): JsonResponse
{
    $data = $request->validated();

    $data['validateur_id'] = auth()->id();

    if ($request->hasFile('image')) {

        $data['image'] = $request
            ->file('image')
            ->store('official-information', 'public');

    }

    $record = $this->service->create($data);

    return response()->json(
        new OfficialInformationResource($record),
        201
    );
}

    public function show(OfficialInformation $official_information): JsonResponse
    {
        return response()->json(['data' => new OfficialInformationResource($this->service->find($official_information->id))]);
    }

    public function update(
    OfficialInformationRequest $request,
    OfficialInformation $official_information
): JsonResponse
{
    $data = $request->validated();

    if ($request->hasFile('image')) {

        $data['image'] = $request
            ->file('image')
            ->store('official-information', 'public');

    }

    $record = $this->service->update(
        $official_information,
        $data
    );

    return response()->json(
        new OfficialInformationResource($record)
    );
}

    public function destroy(OfficialInformation $official_information): JsonResponse
    {
        $this->service->delete($official_information);
        return response()->json(['message' => 'Information officielle supprimée.']);
    }
}
