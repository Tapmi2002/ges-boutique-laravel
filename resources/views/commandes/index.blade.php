@extends('layouts.app')

@section('title', 'Liste des commandes')

@section('content')
    <h2>Liste des commandes</h2>

    <a href="{{ route('commandes.create') }}" class="btn btn-primary">+ Nouvelle commande</a>

    <table>
        <tr>
            <th>N°</th>
            <th>Client</th>
            <th>Date</th>
            <th>Montant total</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
        @foreach ($commandes as $commande)
            <tr>
                <td>{{ $commande->id }}</td>
                <td>{{ $commande->client->nom }} {{ $commande->client->prenom }}</td>
                <td>{{ $commande->date_commande }}</td>
                <td>{{ number_format($commande->montant_total, 0) }} FCFA</td>
                <td>{{ $commande->statut }}</td>
                <td>
                    <a href="{{ route('commandes.show', $commande->id) }}" class="btn btn-primary">Voir / Facture</a>

                    <form action="{{ route('commandes.destroy', $commande->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer cette commande ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection