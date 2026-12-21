<?php

namespace App\Http\Controllers;

use App\Services\Chatbot\ChatbotEngineService;
use App\Services\Chatbot\ConversationStateService;
use App\Services\Chatbot\InputNormalizerService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    public function __construct(
        private readonly ConversationStateService $stateService,
        private readonly ChatbotEngineService $engine
    ) {
    }

    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'conversation_token' => ['nullable', 'uuid'],
            'channel' => ['nullable', 'string', 'in:web_widget,mobile_pwa'],
        ]);

        $conversation = $this->stateService->startOrResume(
            $validated['conversation_token'] ?? null,
            Auth::user(),
            $request->session()->getId(),
            $validated['channel'] ?? 'web_widget'
        );

        $messages = $conversation->messages()->take(50)->get()->map(fn ($m) => [
            'id' => $m->id,
            'sender' => $m->sender,
            'message_type' => $m->message_type,
            'text' => $m->raw_text,
            'payload' => $m->payload ?? [],
            'created_at' => $m->created_at?->toIso8601String(),
        ])->values();

        return response()->json([
            'ok' => true,
            'conversation_token' => $conversation->conversation_token,
            'brand' => [
                'name' => 'Crystal ऊर्जा Assistant',
                'subtitle' => 'Your Personal Spiritual Shopping Assistant',
            ],
            'welcome_message' => 'Namaste! Welcome to Crystal ऊर्जा. Ask me about healing crystals, gifting, order tracking, or booking a consultation.',
            'quick_actions' => $this->engine->getInitialQuickActions(),
            'messages' => $messages,
            'state' => [
                'current_intent' => $conversation->current_intent,
                'current_step' => $conversation->current_step,
            ],
        ]);
    }

    public function message(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'conversation_token' => ['required', 'uuid'],
            'message' => ['required', 'string', 'min:1', 'max:' . InputNormalizerService::MAX_INPUT_LENGTH],
        ]);

        try {
            $conversation = $this->stateService->resolveOwned(
                $validated['conversation_token'],
                Auth::user(),
                $request->session()->getId()
            );
        } catch (AuthorizationException $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 403);
        }

        $result = $this->engine->processMessage($conversation, $validated['message'], Auth::user());

        return response()->json($result);
    }

    public function action(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'conversation_token' => ['required', 'uuid'],
            'action' => ['required', 'string', 'max:60'],
            'params' => ['nullable', 'array'],
        ]);

        try {
            $conversation = $this->stateService->resolveOwned(
                $validated['conversation_token'],
                Auth::user(),
                $request->session()->getId()
            );
        } catch (AuthorizationException $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 403);
        }

        $result = $this->engine->processAction(
            $conversation,
            $validated['action'],
            $validated['params'] ?? [],
            Auth::user()
        );

        return response()->json($result);
    }

    public function history(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'conversation_token' => ['required', 'uuid'],
        ]);

        try {
            $conversation = $this->stateService->resolveOwned(
                $validated['conversation_token'],
                Auth::user(),
                $request->session()->getId(),
                true
            );
        } catch (AuthorizationException $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 403);
        }

        $messages = $conversation->messages()->take(100)->get()->map(fn ($m) => [
            'id' => $m->id,
            'sender' => $m->sender,
            'message_type' => $m->message_type,
            'text' => $m->raw_text,
            'matched_intent' => $m->matched_intent_slug,
            'payload' => $m->payload ?? [],
            'created_at' => $m->created_at?->toIso8601String(),
        ])->values();

        return response()->json([
            'ok' => true,
            'conversation_token' => $conversation->conversation_token,
            'status' => $conversation->status,
            'messages' => $messages,
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'conversation_token' => ['required', 'uuid'],
        ]);

        try {
            $conversation = $this->stateService->resolveOwned(
                $validated['conversation_token'],
                Auth::user(),
                $request->session()->getId(),
                true
            );
        } catch (AuthorizationException $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 403);
        }

        $this->stateService->resetConversation($conversation);

        return response()->json([
            'ok' => true,
            'conversation_token' => $conversation->conversation_token,
            'quick_actions' => $this->engine->getInitialQuickActions(),
        ]);
    }
}
