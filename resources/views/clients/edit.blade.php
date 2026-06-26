@extends('layouts.app')

@section('title', 'Modifier un client')

@section('content')
    <h2>Modifier le client</h2>

    <form action="{{ route('clients.update', $client->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nom</label>
        <input type="text" name="nom" value="{{ old('nom', $client->nom) }}" required>

        <label>Prénom</label>
        <input type="text" name="prenom" value="{{ old('prenom', $client->prenom) }}" required>

        <label>Téléphone</label>
        <input type="text" name="telephone" value="{{ old('telephone', $client->telephone) }}">

        <label>Adresse</label>
        <input type="text" name="adresse" value="{{ old('adresse', $client->adresse) }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $client->email) }}" required>

        @if ($errors->any())
            <div style="color:red; margin-bottom: 10px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('clients.index') }}" class="btn btn-primary">Annuler</a>
    </form>
@endsection