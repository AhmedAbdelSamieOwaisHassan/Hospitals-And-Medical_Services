<?php

namespace App\Livewire\Chat;

use App\Events\MassageSent;
use App\Events\MassageSent2;
use App\Models\Conversation;
use App\Models\Doctor;
use App\Models\Message;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SendMessage extends Component
{
    public $body;
    public $selected_conversation;
    public $receviverUser;
    public $auth_email;
    public $sender;
    public $createdMessage;
    protected $listeners = [
        'update-message' => 'updateMessage',
        'update-message-2' => 'updateMessage2',
    ];

    public function mount()
    {
        if (Auth::guard('patient')->check()) {
            $this->auth_email = Auth::guard('patient')->user()->email;
            $this->sender = Auth::guard('patient')->user();
        } else {
            $this->auth_email = Auth::guard('doctor')->user()->email;
            $this->sender = Auth::guard('doctor')->user();
        }
    }

    public function updateMessage(int $conversationId, int $receiverId)
    {
        $this->selected_conversation = Conversation::findOrFail($conversationId);
        $this->receviverUser = Doctor::findOrFail($receiverId);
    }

    public function updateMessage2(int $conversationId, int $receiverId)
    {
        $this->selected_conversation = Conversation::findOrFail($conversationId);
        $this->receviverUser = Patient::findOrFail($receiverId);
    }

    public function sendMessage()
    {
        // dd($this->selected_conversation, $this->receviverUser, $this->auth_email, $this->body);
        if ($this->body == null) {
            return null;
        }
        // Save the new message to the database
        $this->createdMessage = Message::create([
            'conversation_id' => $this->selected_conversation->id,
            'sender_email' => $this->auth_email,
            'receiver_email' => $this->receviverUser->email,
            'body' => $this->body,
        ]);
        $this->selected_conversation->last_time_message = $this->createdMessage->created_at;
        $this->selected_conversation->save();
        $this->reset('body');
        // End Save the new message to the database

        $this->dispatch('push-message', messageId: $this->createdMessage->id)->to('chat.chatbox');
        $this->dispatch('refresh')->to('chat.chatlist');
        $this->dispatchSentMassage();
    }

    public function dispatchSentMassage()
    {
        if (Auth::guard('patient')->check()) {
            broadcast(new MassageSent(
                $this->sender,
                //    dd($this->createdMessage),
                $this->createdMessage,// Message
                $this->selected_conversation,
                $this->receviverUser
            ));
        } else {
            broadcast(new MassageSent2(
                $this->sender,
                $this->createdMessage,
                $this->selected_conversation,
                $this->receviverUser
            ));
        }
    }

    public function render()
    {
        return view('livewire.chat.send-message');
    }
}
