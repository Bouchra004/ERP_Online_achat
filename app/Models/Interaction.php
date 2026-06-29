<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Interaction extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'client_id',
        'agent_id',
        'type',
        'contenu',
        'resultat',
        'date_rappel',
    ];

    protected $casts = [
        'date_rappel' => 'date',
    ];

    // Relation : une interaction appartient à un client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Relation : une interaction appartient à un agent (utilisateur)
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}


