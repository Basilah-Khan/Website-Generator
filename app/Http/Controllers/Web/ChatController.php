<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\Website;
use App\Services\AiGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChatController extends Controller
{
    private const DAILY_LIMIT = 5;

    public function __construct(private AiGeneratorService $aiGenerator) {}

    public function index(): View
    {
        $messages = ChatMessage::where('user_id', Auth::id())
            ->orderBy('created_at', 'asc')
            ->get();

        $groupedMessages = $messages->groupBy(function($msg) {
            return $msg->created_at->format('Y-m-d');
        });

        return view('chat', compact('groupedMessages'));
    }

    public function sendMessage(Request $request): JsonResponse
    {
        $user = $request->user();

        // Check daily limit
        if ($user->dailyGenerationCount() >= self::DAILY_LIMIT) {
            return response()->json([
                'role'    => 'assistant',
                'message' => 'Sorry, you have reached your daily limit of 5 AI generations. Please try again tomorrow.',
            ]);
        }

        $prompt = $request->input('message');

        // Store user message
        $user->chatMessages()->create([
            'role'    => 'user',
            'message' => $prompt,
        ]);

        // Generate content
        $result = $this->aiGenerator->generateFromChat($prompt);

        // Store website
        $website = $user->websites()->create([
            'business_name' => $result['business_name'],
            'business_type' => $result['business_type'],
            'description'   => $result['description'],
            'website_title' => $result['website_title'],
            'tagline'       => $result['tagline'],
            'about_section' => $result['about_section'],
            'services'      => $result['services'],
            'template'      => $result['template'],
            'styles'        => $result['styles'],
        ]);

        // Store prompt history log
        $user->aiGenerationLogs()->create([
            'website_id' => $website->id,
            'prompt'     => ['message' => $prompt],
            'response'   => $result,
        ]);

        $aiMessage = "I've generated a {$result['template']} website for **{$result['business_name']}** based on your request. You can now preview it below.";

        // Store assistant message
        $user->chatMessages()->create([
            'role'    => 'assistant',
            'message' => $aiMessage,
        ]);

        return response()->json([
            'role'       => 'assistant',
            'message'    => $aiMessage,
            'website_id' => $website->id,
        ]);
    }
}
