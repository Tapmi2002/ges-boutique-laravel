@extends('layouts.app')

@section('title', 'Ajouter un produit')

@section('content')
    <h2>Ajouter un produit</h2>

    <form action="{{ route('produits.store') }}" method="POST">
        @csrf

        <label>Référence</label>
        <input type="text" name="reference" value="{{ old('reference') }}" required>

        <label>Désignation</label>
        <input type="text" name="designation" value="{{ old('designation') }}" required>

        <label>Prix unitaire (FCFA)</label>
        <input type="number" step="0.01" name="prix_unitaire" value="{{ old('prix_unitaire') }}" required>

        <label>Quantité en stock</label>
        <input type="number" name="quantite_stock" value="{{ old('quantite_stock') }}" required>

        <label>Description</label>
        <textarea name="description" rows="3">{{ old('description') }}</textarea>

        @if ($errors->any())
            <div style="color:red; margin-bottom: 10px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('produits.index') }}" class="btn btn-primary">Annuler</a>
    </form>
@endsection