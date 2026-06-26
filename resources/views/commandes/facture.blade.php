<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Facture N° {{ $commande->id }}</title>
    <style>
        @media print {
    .no-print { display: none; }
}
        body { font-family: Arial, sans-serif; font-size: 14px; color: #333; }
        .entete { text-align: center; margin-bottom: 30px; }
        .entete h1 { margin: 0; color: #2c3e50; }
        .infos { width: 100%; margin-bottom: 20px; }
        .infos td { vertical-align: top; padding: 5px; }
        table.produits { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table.produits th, table.produits td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }
        table.produits th { background: #2c3e50; color: white; }
        .total { text-align: right; font-size: 18px; font-weight: bold; margin-top: 20px; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div style="text-align:center; margin-bottom: 20px;" class="no-print">
    <button onclick="window.print()" style="padding:10px 20px; background:#27ae60; color:white; border:none; border-radius:5px; cursor:pointer;">
        Imprimer la facture
    </button>
</div>

    <div class="entete">
        <h1>Boutique Monsieur Ali</h1>
        <p>Facture N° {{ str_pad($commande->id, 5, '0', STR_PAD_LEFT) }}</p>
    </div>

    <table class="infos">
        <tr>
            <td>
                <strong>Client :</strong><br>
                {{ $commande->client->nom }} {{ $commande->client->prenom }}<br>
                {{ $commande->client->telephone }}<br>
                {{ $commande->client->adresse }}
            </td>
            <td style="text-align: right;">
                <strong>Date :</strong> {{ $commande->date_commande }}<br>
                <strong>Statut :</strong> {{ $commande->statut }}
            </td>
        </tr>
    </table>

    <table class="produits">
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

    <p class="total">Montant total à payer : {{ number_format($commande->montant_total, 0) }} FCFA</p>

    <div class="footer">
        Merci pour votre confiance — Boutique Monsieur Ali
    </div>

</body>
</html>