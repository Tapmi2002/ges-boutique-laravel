@extends('layouts.app')

@section('title', 'Détail de la commande')

@section('content')
    <h2>Commande N° {{ $commande->id }}</h2>

    <p><strong>Client :</strong> {{ $commande->client->nom }} {{ $commande->client->prenom }}</p>
    <p><strong>Téléphone :</strong> {{ $commande->client->telephone }}</p>
    <p><strong>Adresse :</strong> {{ $commande->client->adresse }}</p>
    <p><strong>Date de la commande :</strong> {{ $commande->date_commande }}</p>
    <p><strong>Statut :</strong> {{ $commande->statut }}</p>

    <h3>Produits commandés</h3>

    <table>
        <tr>
            <th>Désignation</th>
            <th>Prix unitaire</th>
            <th>Quantité</th>
            <th>Sous-total</th>
        </tr>
        @foreach ($commande->produits as $produit)
            <tr>
                <td>{{ $produit->designation }}</td>
                <td>{{ number_format($produit->pivot->prix_unitaire, 0) }} FCFA</td>
                <td>{{ $produit->pivot->quantite }}</td>
                <td>{{ number_format($produit->pivot->prix_unitaire * $produit->pivot->quantite, 0) }} FCFA</td>
            </tr>
        @endforeach
    </table>

    <h3 style="text-align:right;">Montant total : {{ number_format($commande->montant_total, 0) }} FCFA</h3>

    <br>

     n<a href="{{ route('commandes.facture', $commande->id) }}" class="btn btn-success">Télécharger la facture PDF</a>
     <a href="{{ route('commandes.facture.imprimable', $commande->id) }}" class="btn btn-warning" target="_blank">Voir / Imprimer la facture</a>
    <a href="{{ route('commandes.index') }}" class="btn btn-primary">Retour à la liste</a>
@endsection