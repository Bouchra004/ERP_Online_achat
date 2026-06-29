<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'telephone',
        'type',
        'categorie',
        'source',
        'statut',
    ];

    public function interactions()
    {
        return $this->hasMany(Interaction::class)->latest();
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'client_tag');
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class)->latest();
    }
}