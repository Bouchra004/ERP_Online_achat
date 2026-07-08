<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'numero_whatsapp',
        'nom_contact',
        'dernier_message_at',
        'lu',
    ];

    protected function casts(): array
    {
        return [
            'dernier_message_at' => 'datetime',
            'lu'                 => 'boolean',
        ];
    }

    // Relation : une conversation appartient a un client (optionnel)
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Relation : une conversation a plusieurs messages
    public function messages()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    // Tous les messages de la conversation, dans l'ordre chronologique
    public function messagesAll()
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }
}