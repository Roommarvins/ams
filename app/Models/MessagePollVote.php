<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessagePollVote extends Model
{
    protected $fillable = [
        'message_id',
        'user_id',
        'option_index',
    ];

    protected function casts(): array
    {
        return [
            'option_index' => 'integer',
        ];
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
