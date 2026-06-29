<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'couleur',
    ];

    // Relation : un tag peut être sur plusieurs clients
    public function clients()
    {
        return $this->belongsToMany(Client::class, 'client_tag');
    }
}
