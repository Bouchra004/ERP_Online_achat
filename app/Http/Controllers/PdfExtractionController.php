<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;

class PdfExtractionController extends Controller
{
    public function extract(Request $request)
    {
        $request->validate([
            'document_pdf' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $file = $request->file('document_pdf');
        $parser = new Parser();
        $pdf = $parser->parseFile($file->getPathname());
        $texte = $pdf->getText();

        $donnees = $this->analyserTexte($texte);

        if ($donnees['numero_commande']) {
            $existe = Commande::where('numero_pdf', $donnees['numero_commande'])->first();
            if ($existe) {
                return response()->json([
                    'erreur' => true,
                    'message' => 'Cette commande a deja ete enregistree (numero #' . $donnees['numero_commande'] . ').',
                    'commande_id' => $existe->id,
                ]);
            }
        }

        return response()->json($donnees);
    }

    private function analyserTexte(string $texte): array
    {
        $donnees = [
            'numero_commande' => null,
            'date' => null,
            'client_nom' => null,
            'telephone' => null,
            'mode_expedition' => null,
            'mode_paiement' => null,
            'description' => null,
            'montant_total' => null,
        ];

        if (preg_match('/commande\s*#?(\d+)/i', $texte, $m)) {
            $donnees['numero_commande'] = $m[1];
        }

        if (preg_match('/Date\s*:\s*([\d\-]+\s[\d:]+)/i', $texte, $m)) {
            $donnees['date'] = trim($m[1]);
        }

        if (preg_match('/Client\s*:\s*(.+?)(?:\n|Téléphone)/i', $texte, $m)) {
            $donnees['client_nom'] = trim($m[1]);
        }

        if (preg_match('/Téléphone\s*:\s*(\d+)/i', $texte, $m)) {
            $donnees['telephone'] = trim($m[1]);
        }

        if (preg_match('/(Maritime|Aérien|Aerien)/i', $texte, $m)) {
            $mode = strtolower($m[1]);
            $donnees['mode_expedition'] = str_starts_with($mode, 'aer') ? 'aerien' : 'maritime';
        }

        if (preg_match('/paiement\s*à\s*la\s*réception/i', $texte)) {
            $donnees['mode_paiement'] = 'reception';
        } elseif (preg_match('/paiement\s*immédiat/i', $texte)) {
            $donnees['mode_paiement'] = 'immediat';
        }

        if (preg_match('/Total\s*:\s*([\d.,]+)\s*CFA/i', $texte, $m)) {
            $montant = str_replace(['.', ' '], '', $m[1]);
            $donnees['montant_total'] = (int) $montant;
        }

        if (preg_match('/Produit\s*Quantité\s*(.+?)\s*Total Quantité/is', $texte, $m)) {
            $donnees['description'] = trim(preg_replace('/\s+/', ' ', $m[1]));
        }

        return $donnees;
    }
}