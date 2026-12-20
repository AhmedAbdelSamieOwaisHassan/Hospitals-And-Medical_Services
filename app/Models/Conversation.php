<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'sender_email',
        'receiver_email',
        'last_time_message',
    ];

    // protected $guarded = [];
    public function scopeBetweenParticipants(Builder $query, string $firstEmail, string $secondEmail): Builder
    {
        return $query
            ->where(function (Builder $query) use ($firstEmail, $secondEmail) {
                $query->where('sender_email', $firstEmail)
                    ->where('receiver_email', $secondEmail);
            })
            ->orWhere(function (Builder $query) use ($firstEmail, $secondEmail) {
                $query->where('sender_email', $secondEmail)
                    ->where('receiver_email', $firstEmail);
            });
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }
}
