@extends('layouts.app')

@section('title', 'Liste des produits')

@section('content')
    <h2>Liste des produits</h2>

    <a href="{{ route('produits.create') }}" class="btn btn-primary">+ Ajouter un produit</a>

    <table>
        <tr>
            <th>Référence</th>
            <th>Désignation</th>
            <th>Prix unitaire</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
        @foreach ($produits as $produit)
            <tr>
                <td>{{ $produit->reference }}</td>
                <td>{{ $produit->designation }}</td>
                <td>{{ number_format($produit->prix_unitaire, 0) }} FCFA</td>
                <td>{{ $produit->quantite_stock }}</td>
                <td>
                    <a href="{{ route('produits.edit', $produit->id) }}" class="btn btn-warning">Modifier</a>

                    <form action="{{ route('produits.destroy', $produit->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer ce produit ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection