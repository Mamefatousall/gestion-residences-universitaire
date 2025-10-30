<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement Réussi</title>
</head>
<body>
    <h2>Bonjour {{ $paiement->etudiant->prenom }} {{ $paiement->etudiant->nom }},</h2>

    <p>Nous confirmons que votre paiement a été effectué avec succès.</p>

    <ul>
        <li><strong>Montant :</strong> {{ $paiement->montant }} FCFA</li>
        <li><strong>Méthode :</strong> {{ $paiement->methode }}</li>
        <li><strong>Référence :</strong> {{ $paiement->reference }}</li>
        <li><strong>Date :</strong> {{ $paiement->date_paiement->format('d/m/Y à H:i') }}</li>
    </ul>

    <p>Merci pour votre confiance.</p>
    <p>Cordialement, <br>L’administration des logements</p>
</body>
</html>
