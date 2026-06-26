<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Client;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::with('client')->orderByDesc('date_commande')->get();
        return view('commandes.index', compact('commandes'));
    }

    public function create()
    {
        $clients = Client::orderBy('nom')->get();
        $produits = Produit::orderBy('designation')->get();
        return view('commandes.create', compact('clients', 'produits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date_commande' => 'required|date',
            'produit_id' => 'required|array|min:1',
            'produit_id.*' => 'required|exists:produits,id',
            'quantite' => 'required|array|min:1',
            'quantite.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            $commande = Commande::create([
                'client_id' => $request->client_id,
                'date_commande' => $request->date_commande,
                'montant_total' => 0,
                'statut' => 'validée',
            ]);

            $montantTotal = 0;

            foreach ($request->produit_id as $index => $produitId) {
                $produit = Produit::findOrFail($produitId);
                $quantite = $request->quantite[$index];

                if ($quantite > $produit->quantite_stock) {
                    throw new \Exception('Stock insuffisant pour le produit : ' . $produit->designation);
                }

                $sousTotal = $produit->prix_unitaire * $quantite;
                $montantTotal += $sousTotal;

                $commande->produits()->attach($produitId, [
                    'quantite' => $quantite,
                    'prix_unitaire' => $produit->prix_unitaire,
                ]);

                $produit->decrement('quantite_stock', $quantite);
            }

            $commande->update(['montant_total' => $montantTotal]);
        });

        return redirect()->route('commandes.index')->with('success', 'Commande créée avec succès.');
    }

    public function show(Commande $commande)
    {
        $commande->load('client', 'produits');
        return view('commandes.show', compact('commande'));
    }

    public function destroy(Commande $commande)
    {
        $commande->delete();
        return redirect()->route('commandes.index')->with('success', 'Commande supprimée avec succès.');
    }
    public function facture(Commande $commande)
    {
        $commande->load('client', 'produits');

        $pdf = Pdf::loadView('commandes.facture', compact('commande'));

        return $pdf->download('facture_commande_' . $commande->id . '.pdf');
    }
    public function factureImprimable(Commande $commande)
    {
        $commande->load('client', 'produits');

        return view('commandes.facture', compact('commande'));
    }
}