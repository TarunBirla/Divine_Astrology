<?php

namespace App\Services\Chatbot;

use App\Models\ChatbotConversation;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Str;

class ConversationStateService
{
    public const SESSION_TOKEN_KEY = 'divine_chatbot_token';

    public const SESSION_OWNED_TOKENS_KEY = 'divine_chatbot_owned_tokens';

    public function getTtlMinutes(): int
    {
        return max(15, (int) config('session.lifetime', 120));
    }

    /**
     * Start a new conversation or resume an owned, active, non-expired conversation.
     */
    public function startOrResume(
        ?string $requestedToken,
        ?User $user,
        ?string $sessionId,
        string $channel = 'web_widget'
    ): ChatbotConversation {
        $token = $requestedToken ?: session(self::SESSION_TOKEN_KEY);
        $ownedTokens = $this->getSessionOwnedTokens();

        if ($token) {
            $existing = ChatbotConversation::where('conversation_token', $token)->first();
            if ($existing && $existing->isOwnedBy($user?->id, $sessionId, $ownedTokens)) {
                if (! $existing->isExpired() && $existing->status === 'active') {
                    $this->bindOwnerAndTouch($existing, $user, $sessionId);

                    return $existing->fresh();
                }

                if ($existing->isExpired() && $existing->status === 'active') {
                    $existing->update(['status' => 'expired']);
                }
            }
        }

        if ($user) {
            $userConv = ChatbotConversation::active()
                ->notExpired()
                ->where('user_id', $user->id)
                ->latest('last_activity_at')
                ->first();

            if ($userConv) {
                $this->bindOwnerAndTouch($userConv, $user, $sessionId);

                return $userConv->fresh();
            }
        }

        $conversation = ChatbotConversation::create([
            'conversation_token' => (string) Str::uuid(),
            'user_id' => $user?->id,
            'session_id' => $sessionId,
            'channel' => $channel,
            'status' => 'active',
            'state' => [],
            'last_activity_at' => now(),
            'expires_at' => now()->addMinutes($this->getTtlMinutes()),
        ]);

        $this->rememberTokenInSession($conversation->conversation_token);

        return $conversation;
    }

    /**
     * Resolve an existing conversation and strictly verify caller ownership & expiry.
     *
     * @throws AuthorizationException
     */
    public function resolveOwned(string $token, ?User $user, ?string $sessionId, bool $allowExpired = false): ChatbotConversation
    {
        $conversation = ChatbotConversation::where('conversation_token', $token)->first();
        $ownedTokens = $this->getSessionOwnedTokens();

        if (! $conversation || ! $conversation->isOwnedBy($user?->id, $sessionId, $ownedTokens)) {
            throw new AuthorizationException('You do not have access to this conversation.');
        }

        if (! $allowExpired && $conversation->isExpired()) {
            if ($conversation->status !== 'expired') {
                $conversation->update(['status' => 'expired']);
            }

            throw new AuthorizationException('This conversation has expired. Please start a new chat.');
        }

        $this->bindOwnerAndTouch($conversation, $user, $sessionId);

        return $conversation;
    }

    public function setStep(ChatbotConversation $conversation, ?string $intent, ?string $step, array $state): void
    {
        $conversation->update([
            'current_intent' => $intent,
            'current_step' => $step,
            'state' => $state,
            'last_activity_at' => now(),
            'expires_at' => now()->addMinutes($this->getTtlMinutes()),
        ]);
    }

    public function updateStateOnly(ChatbotConversation $conversation, array $mergeData): void
    {
        $state = array_merge($conversation->state ?? [], $mergeData);
        $conversation->update([
            'state' => $state,
            'last_activity_at' => now(),
            'expires_at' => now()->addMinutes($this->getTtlMinutes()),
        ]);
    }

    public function clearFlowState(ChatbotConversation $conversation): void
    {
        $existing = $conversation->state ?? [];
        $preserved = array_intersect_key($existing, array_flip(['last_product_ids', 'last_product_id']));

        $conversation->update([
            'current_intent' => null,
            'current_step' => null,
            'state' => $preserved,
            'last_activity_at' => now(),
            'expires_at' => now()->addMinutes($this->getTtlMinutes()),
        ]);
    }

    public function resetConversation(ChatbotConversation $conversation): void
    {
        $conversation->update([
            'current_intent' => null,
            'current_step' => null,
            'state' => [],
            'status' => 'active',
            'last_activity_at' => now(),
            'expires_at' => now()->addMinutes($this->getTtlMinutes()),
        ]);
    }

    private function bindOwnerAndTouch(ChatbotConversation $conversation, ?User $user, ?string $sessionId): void
    {
        $updates = [
            'last_activity_at' => now(),
            'expires_at' => now()->addMinutes($this->getTtlMinutes()),
        ];

        if ($user && $conversation->user_id === null) {
            $updates['user_id'] = $user->id;
        }
        if ($sessionId && $conversation->session_id !== $sessionId) {
            $updates['session_id'] = $sessionId;
        }

        $conversation->update($updates);

        $this->rememberTokenInSession($conversation->conversation_token);
    }

    private function getSessionOwnedTokens(): array
    {
        if (! app()->bound('session.store')) {
            return [];
        }

        return array_values(array_filter((array) session(self::SESSION_OWNED_TOKENS_KEY, []), 'is_string'));
    }

    private function rememberTokenInSession(string $token): void
    {
        if (! app()->bound('session.store') || $token === '') {
            return;
        }

        $tokens = $this->getSessionOwnedTokens();
        if (! in_array($token, $tokens, true)) {
            $tokens[] = $token;
            // Keep at most last 10 tokens in session
            $tokens = array_slice($tokens, -10);
        }

        session([
            self::SESSION_TOKEN_KEY => $token,
            self::SESSION_OWNED_TOKENS_KEY => $tokens,
        ]);
    }
}
