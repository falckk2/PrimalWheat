<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function index(Request $request): View
    {
        $conversations = Conversation::query()
            ->involving($request->user())
            ->with(['consumer', 'farmer', 'messages' => fn ($q) => $q->latest('id')->limit(1)])
            ->latest('updated_at')
            ->paginate(15);

        return view('conversations.index', ['conversations' => $conversations]);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $this->authorize('view', $conversation);

        $conversation->load(['messages.sender', 'consumer', 'farmer']);

        // Mark messages from the other party as read.
        $conversation->messages()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $request->user()->id)
            ->update(['read_at' => now()]);

        return view('conversations.show', ['conversation' => $conversation]);
    }

    /** Start a conversation with a farmer (or, for farmers, with a consumer). */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'farmer_id' => ['required', 'exists:users,id'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $farmer = User::findOrFail($validated['farmer_id']);
        abort_unless($farmer->isApprovedFarmer(), 404);
        abort_if($farmer->id === $request->user()->id, 403);

        $conversation = Conversation::create([
            'consumer_id' => $request->user()->id,
            'farmer_id' => $farmer->id,
            'subject' => $validated['subject'],
        ]);

        $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return redirect()->route('conversations.show', $conversation);
    }
}
