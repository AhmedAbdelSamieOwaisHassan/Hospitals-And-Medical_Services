<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use App\Models\Doctor;
use App\Models\Message;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Chatbox extends Component
{
    public $receiver;
    public $selected_conversation;
    public $receviverUser;
    public $messages;
    public $auth_email;
    public $auth_id;
    public $event_name;
    public $chat_page;

    // protected $listeners = ['load_conversationDoctor', 'load_conversationPatient', 'pushMessage'];

    public function mount()
    {
        if (Auth::guard('patient')->check()) {
            $this->auth_email = Auth::guard('patient')->user()->email;
            $this->auth_id = Auth::guard('patient')->user()->id;
        } else {
            $this->auth_email = Auth::guard('doctor')->user()->email;
            $this->auth_id = Auth::guard('doctor')->user()->id;
        }
    }

    public function getListeners()
    {
        if (Auth::guard('patient')->check()) {
            $auth_id = Auth::guard('patient')->user()->id;
            $this->event_name = 'MassageSent2';
            $this->chat_page = 'chat2';
        } else {
            $auth_id = Auth::guard('doctor')->user()->id;
            $this->event_name = 'MassageSent';
            $this->chat_page = 'chat';
        }

        return [
            "echo-private:$this->chat_page.{$auth_id},$this->event_name" => 'broadcastMassage',
            'load-conversation-patient' => 'loadConversationPatient',
            'load-conversation-doctor' => 'loadConversationDoctor',
            'push-message' => 'pushMessage',
        ];
    }

    public function broadcastMassage($event)
    {
        // dd($event);
        $broadcastMessage = Message::find($event['message']);
        $broadcastMessage->read = 1; // Set the message as read
        $this->pushMessage($broadcastMessage->id);
    }

    public function pushMessage(int $messageId)
    {
        $newMessage = Message::find($messageId);
        if ($newMessage && $this->messages) {
            $this->messages->push($newMessage);
        }
    }

    public function loadConversationDoctor(int $conversationId, int $receiverId)
    {
        $this->selected_conversation = Conversation::findOrFail($conversationId);
        $this->receviverUser = Doctor::findOrFail($receiverId);
        $this->messages = Message::where('conversation_id', $this->selected_conversation->id)->get();
    }

    public function loadConversationPatient(int $conversationId, int $receiverId)
    {
        $this->selected_conversation = Conversation::findOrFail($conversationId);
        $this->receviverUser = Patient::findOrFail($receiverId);
        $this->messages = Message::where('conversation_id', $this->selected_conversation->id)->get();
        // dd($this->messages);
    }

    public function render()
    {
        return view('livewire.chat.chatbox');
    }
}
