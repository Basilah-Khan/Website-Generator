<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;


use App\Http\Resources\AiGenerationLogResource;
use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AiGenerationLogController extends Controller
{
    /**
     * List all AI generation logs for the authenticated user (paginated).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $logs = $request->user()
            ->aiGenerationLogs()
            ->latest()
            ->paginate(15);

        return AiGenerationLogResource::collection($logs);
    }

    /**
     * List AI generation logs for a specific website.
     */
    public function forWebsite(Request $request, Website $website): AnonymousResourceCollection
    {
        if ($website->user_id !== $request->user()->id) {
            abort(403, 'Forbidden.');
        }

        $logs = $website->aiGenerationLogs()->latest()->paginate(15);

        return AiGenerationLogResource::collection($logs);
    }
}
