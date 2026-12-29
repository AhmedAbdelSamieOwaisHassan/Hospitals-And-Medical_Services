<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Chatlist extends Component
{
    public $conversations;
    public $auth_email;
    public $receviverUser;
    public $selected_conversation;
    protected $listeners = ['refresh' => '$refresh'];

    public function mount()
    {
        $this->auth_email = auth()->user()->email;
    }

    public function getUsers(Conversation $conversation, string $attribute): mixed
    {
        $otherEmail = $conversation->sender_email === $this->auth_email
            ? $conversation->receiver_email
            : $conversation->sender_email;

        $this->receviverUser = Auth::guard('patient')->check()
            ? Doctor::where('email', $otherEmail)->first()
            : Patient::where('email', $otherEmail)->first();

        return $this->receviverUser?->{$attribute};
    }

    public function chatUserSelected(int $conversationId): void
    {
        $conversation = Conversation::query()
            ->whereKey($conversationId)
            ->where(function ($query) {
                $query->where('sender_email', $this->auth_email)
                    ->orWhere('receiver_email', $this->auth_email);
            })
            ->firstOrFail();

        $otherEmail = $conversation->sender_email === $this->auth_email
            ? $conversation->receiver_email
            : $conversation->sender_email;

        $this->selected_conversation = $conversation;
        $this->receviverUser = Auth::guard('patient')->check()
            ? Doctor::where('email', $otherEmail)->firstOrFail()
            : Patient::where('email', $otherEmail)->firstOrFail();

        if (Auth::guard('patient')->check()) {
            $this->dispatch(
                'load-conversation-doctor',
                conversationId: $conversation->id,
                receiverId: $this->receviverUser->id,
            )->to('chat.chatbox');
            $this->dispatch(
                'update-message',
                conversationId: $conversation->id,
                receiverId: $this->receviverUser->id,
            )->to('chat.send-message');
        } else {
            $this->dispatch(
                'load-conversation-patient',
                conversationId: $conversation->id,
                receiverId: $this->receviverUser->id,
            )->to('chat.chatbox');
            $this->dispatch(
                'update-message-2',
                conversationId: $conversation->id,
                receiverId: $this->receviverUser->id,
            )->to('chat.send-message');
        }
    }

    public function render()
    {
        $this->conversations = Conversation::where('sender_email', $this->auth_email)->orwhere('receiver_email', $this->auth_email)
            ->with('messages')
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('livewire.chat.chatlist');
    }
}
