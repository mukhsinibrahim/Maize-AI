<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaizeConversation extends Model
{
    protected $table = 'maize_conversations';

    protected $fillable = [
        'uuid',
        'client_token',
        'title',
    ];

    /**
     * All messages belonging to this conversation.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(MaizeMessage::class, 'conversation_id');
    }
}
