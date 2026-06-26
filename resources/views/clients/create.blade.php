@extends('layouts.app')

@section('title', 'Ajouter un client')

@section('content')
    <h2>Ajouter un client</h2>

    <form action="{{ route('clients.store') }}" method="POST">
        @csrf

        <label>Nom</label>
        <input type="text" name="nom" value="{{ old('nom') }}" required>

        <label>Prénom</label>
        <input type="text" name="prenom" value="{{ old('prenom') }}" required>

        <label>Téléphone</label>
        <input type="text" name="telephone" value="{{ old('telephone') }}">

        <label>Adresse</label>
        <input type="text" name="adresse" value="{{ old('adresse') }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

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
        <a href="{{ route('clients.index') }}" class="btn btn-primary">Annuler</a>
    </form>
@endsection