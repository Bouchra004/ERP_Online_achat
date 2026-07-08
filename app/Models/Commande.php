<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'numero_pdf',
        'client_id',
        'agent_id',
        'description',
        'montant_total',
        'mode_paiement',
        'statut',
        'mode_expedition',
        'document_pdf',
        'date_livraison_estimee',
    ];

    protected $casts = [
        'date_livraison_estimee' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function calculerDateLivraison(): ?Carbon
    {
        if (!$this->mode_expedition) {
            return null;
        }

        $dateConfirmation = Carbon::parse($this->created_at);

        if ($this->mode_expedition === 'maritime') {
            $joursDepart = [15, 28];
            $delaiTransit = 60;
        } else {
            $joursDepart = [10, 20, 30];
            $delaiTransit = 20;
        }

        $prochainDepart = null;
        $mois = $dateConfirmation->copy()->startOfMonth();

        for ($i = 0; $i < 2; $i++) {
            foreach ($joursDepart as $jour) {
                $dateDepart = $mois->copy()->day(min($jour, $mois->daysInMonth));
                if ($dateDepart->greaterThanOrEqualTo($dateConfirmation)) {
                    $prochainDepart = $dateDepart;
                    break 2;
                }
            }
            $mois = $mois->addMonth();
        }

        return $prochainDepart ? $prochainDepart->addDays($delaiTransit) : null;
    }
}