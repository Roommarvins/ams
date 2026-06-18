<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\AuditLog;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class MessageController extends Controller
{
    public function store(StoreMessageRequest $request, Conversation $conversation): RedirectResponse
    {
        $this->authorize('sendMessage', $conversation);

        $message = $conversation->messages()->create([
            'user_id' => auth()->id(),
            'body' => $request->validated('body'),
        ]);

        $auditAction = $conversation->isAlumniPeer() ? 'peer.message.sent' : 'message.sent';
        AuditLog::record($auditAction, $message);

        return redirect()->route('conversations.show', $conversation)
            ->with('success', 'Message sent.');
    }

    public function index(Conversation $conversation): JsonResponse
    {
        $this->authorize('view', $conversation);

        $afterId = request()->integer('after_id', 0);

        $messages = $conversation->messages()
            ->with('user:id,name')
            ->when($afterId > 0, fn ($query) => $query->where('id', '>', $afterId))
            ->orderBy('id')
            ->get()
            ->map(fn (Message $message) => [
                'id' => $message->id,
                'body' => $message->body,
                'user_id' => $message->user_id,
                'user_name' => $message->user->name,
                'created_at' => $message->created_at->toIso8601String(),
                'is_mine' => $message->user_id === auth()->id(),
            ]);

        if ($messages->isNotEmpty()) {
            app(\App\Services\ConversationService::class)
                ->markMessagesAsRead($conversation, auth()->user());
        }

        return response()->json([
            'messages' => $messages,
        ]);
    }
}
