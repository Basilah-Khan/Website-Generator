<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;


use App\Http\Requests\Website\GenerateWebsiteRequest;
use App\Http\Requests\Website\UpdateWebsiteRequest;
use App\Http\Resources\WebsiteResource;
use App\Models\Website;
use App\Services\AiGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WebsiteController extends Controller
{
    private const DAILY_LIMIT = 5;

    public function __construct(private AiGeneratorService $aiGenerator) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $websites = $request->user()
            ->websites()
            ->latest()
            ->paginate(10);

        return WebsiteResource::collection($websites);
    }

    public function store(GenerateWebsiteRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($user->dailyGenerationCount() >= self::DAILY_LIMIT) {
            return response()->json([
                'message' => 'Daily AI generation limit of ' . self::DAILY_LIMIT . ' reached. Try again tomorrow.',
            ], 429);
        }

        $data = $request->validated();

        $generated = $this->aiGenerator->generate(
            $data['business_name'],
            $data['business_type'],
            $data['description']
        );

        $website = $user->websites()->create([
            ...$data,
            ...$generated,
        ]);

        // Log the prompt and response
        $user->aiGenerationLogs()->create([
            'website_id' => $website->id,
            'prompt'     => $data,
            'response'   => $generated,
        ]);

        return response()->json([
            'message' => 'Website generated successfully.',
            'data'    => new WebsiteResource($website),
        ], 201);
    }

    public function show(Request $request, Website $website): JsonResponse
    {
        $this->authorizeWebsite($request, $website);

        return response()->json(['data' => new WebsiteResource($website)]);
    }

    public function update(UpdateWebsiteRequest $request, Website $website): JsonResponse
    {
        $this->authorizeWebsite($request, $website);

        $website->update($request->validated());

        return response()->json([
            'message' => 'Website updated successfully.',
            'data'    => new WebsiteResource($website->fresh()),
        ]);
    }

    public function destroy(Request $request, Website $website): JsonResponse
    {
        $this->authorizeWebsite($request, $website);

        $website->delete();

        return response()->json(['message' => 'Website deleted successfully.']);
    }

    private function authorizeWebsite(Request $request, Website $website): void
    {
        if ($website->user_id !== $request->user()->id) {
            abort(403, 'Forbidden.');
        }
    }
}
