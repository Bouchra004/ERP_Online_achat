<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'agent_id',
        'sender_type',
        'type',
        'contenu',
        'media_url',
        'media_mime_type',
        'wa_message_id',
        'statut',
    ];

    // Relation : un message appartient a une conversation
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    // Relation : un message peut avoir ete envoye par un agent (nullable si c'est le client)
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}