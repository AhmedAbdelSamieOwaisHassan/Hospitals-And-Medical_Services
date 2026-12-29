<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use App\Models\Doctor;
use App\Models\Message;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Createchat extends Component
{
    public $users;
    public $auth_email;

    public function mount()
    {
        $this->auth_email = auth()->user()->email;
    }

    public function createConversation($receiver_email)
    {
        // dd($receiver_email);
        $conversationExists = Conversation::betweenParticipants($this->auth_email, $receiver_email)->exists();
        if (!$conversationExists) {
            DB::transaction(function () use ($receiver_email) {
                $conversation = Conversation::create([
                    'sender_email' => $auth_email,
                    'receiver_email' => $receiver_email,
                    'last_time_message' => null,
                ]);
                // create a default message for the new conversation
                Message::create([
                    'conversation_id' => $conversation->id,
                    'sender_email' => $this->auth_email,
                    'receiver_email' => $receiver_email,
                    'body' => 'السلام عليكم',
                ]);
                // DB::commit();
            });
        }
    }

    // public function check()
    // {
    //     dd('check');
    // }

    public function render()
    {
        if (Auth::guard('patient')->check()) {
            $this->users = Doctor::all();
        } else {
            $this->users = Patient::all();
        }
        // dd($this->users);

        return view('livewire.chat.createchat')->extends('Dashboard.layouts.master');
    }
}
