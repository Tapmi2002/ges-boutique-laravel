@extends('layouts.app')

@section('title', 'Nouvelle commande')

@section('content')
    <h2>Nouvelle commande</h2>

    @if ($errors->any())
        <div style="color:red; margin-bottom: 10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('commandes.store') }}" method="POST" id="form-commande">
        @csrf

        <label>Client</label>
        <select name="client_id" required>
            <option value="">-- Choisir un client --</option>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}">{{ $client->nom }} {{ $client->prenom }}</option>
            @endforeach
        </select>

        <label>Date de la commande</label>
        <input type="date" name="date_commande" value="{{ date('Y-m-d') }}" required>

        <h3>Produits commandés</h3>

        <table id="table-produits">
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th></th>
            </tr>
            <tr class="ligne-produit">
                <td>
                    <select name="produit_id[]" class="select-produit" required>
                        <option value="">-- Choisir --</option>
                        @foreach ($produits as $produit)
                            <option value="{{ $produit->id }}" data-prix="{{ $produit->prix_unitaire }}">
                                {{ $produit->designation }} (Stock: {{ $produit->quantite_stock }})
                            </option>
                        @endforeach
                    </select>
                </td>
                <td><span class="prix-affiche">0</span> FCFA</td>
                <td><input type="number" name="quantite[]" min="1" value="1" required></td>
                <td><button type="button" class="btn btn-danger btn-supprimer-ligne">X</button></td>
            </tr>
        </table>

        <br>
        <button type="button" id="btn-ajouter-ligne" class="btn btn-primary">+ Ajouter une ligne</button>

        <br><br>

        <button type="submit" class="btn btn-success">Enregistrer la commande</button>
        <a href="{{ route('commandes.index') }}" class="btn btn-primary">Annuler</a>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const table = document.getElementById('table-produits');
            const btnAjouter = document.getElementById('btn-ajouter-ligne');

            function mettreAJourPrix(select) {
                const option = select.options[select.selectedIndex];
                const prix = option.getAttribute('data-prix') || 0;
                const ligne = select.closest('tr');
                ligne.querySelector('.prix-affiche').textContent = prix;
            }

            function attacherEvenements(ligne) {
                const select = ligne.querySelector('.select-produit');
                select.addEventListener('change', function () {
                    mettreAJourPrix(select);
                });

                const btnSupprimer = ligne.querySelector('.btn-supprimer-ligne');
                btnSupprimer.addEventListener('click', function () {
                    if (document.querySelectorAll('.ligne-produit').length > 1) {
                        ligne.remove();
                    } else {
                        alert('Une commande doit avoir au moins un produit.');
                    }
                });
            }

            document.querySelectorAll('.ligne-produit').forEach(attacherEvenements);

            btnAjouter.addEventListener('click', function () {
                const premiereLigne = document.querySelector('.ligne-produit');
                const nouvelleLigne = premiereLigne.cloneNode(true);

                nouvelleLigne.querySelector('select').selectedIndex = 0;
                nouvelleLigne.querySelector('input[type=number]').value = 1;
                nouvelleLigne.querySelector('.prix-affiche').textContent = 0;

                table.appendChild(nouvelleLigne);
                attacherEvenements(nouvelleLigne);
            });

        });
    </script>
@endsection