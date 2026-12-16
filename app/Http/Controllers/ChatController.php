<?php

namespace App\Http\Controllers;

use App\Services\AiChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ChatController extends Controller
{
    private const RATE_LIMIT = 20;

    private const DECAY_SECONDS = 3600;

    public function __invoke(Request $request, AiChatService $chat): JsonResponse
    {
        $rateKey = 'chat:'.$request->ip();

        if (RateLimiter::tooManyAttempts($rateKey, self::RATE_LIMIT)) {
            return response()->json(
                $chat->fallbackResponse(reason: 'rate'),
                429,
            );
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'history' => ['sometimes', 'array', 'max:20'],
            'history.*.role' => ['required_with:history', 'in:user,assistant'],
            'history.*.content' => ['required_with:history', 'string', 'max:4000'],
        ]);

        RateLimiter::hit($rateKey, self::DECAY_SECONDS);

        $payload = $chat->chat(
            $validated['message'],
            $validated['history'] ?? [],
        );

        return response()->json($payload);
    }
}
