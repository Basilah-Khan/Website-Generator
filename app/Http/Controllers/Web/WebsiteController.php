<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Website\GenerateWebsiteRequest;
use App\Models\Website;
use App\Services\AiGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    private const DAILY_LIMIT = 5;

    public function __construct(private AiGeneratorService $aiGenerator) {}

    public function store(GenerateWebsiteRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->dailyGenerationCount() >= self::DAILY_LIMIT) {
            return back()->withErrors([
                'error' => 'Daily AI generation limit reached. Try again tomorrow.',
            ])->withInput();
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

        return redirect()->route('websites.preview', $website)->with('success', 'Website generated successfully!');
    }

    public function preview(Website $website): View
    {
        $this->authorizeWebsite($website);

        return view('web.preview', compact('website'));
    }

    public function download(Website $website): Response
    {
        $this->authorizeWebsite($website);

        $html = view('web.preview', compact('website'))->render();

        // Strip Laravel specific things if necessary, but here we just want a standalone version.
        // The preview view will be designed to be standalone-ish with CDN.

        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . Str::slug($website->business_name) . '.html"');
    }

    private function authorizeWebsite(Website $website): void
    {
        if ($website->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
