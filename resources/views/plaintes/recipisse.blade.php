
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Récépissé de plainte</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 35px;
        }

        .entete {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .entete h2 {
            margin-bottom: 5px;
        }

        .numero {
            text-align: center;
            font-size: 17px;
            font-weight: bold;
            margin: 20px 0;
            padding: 12px;
            border: 1px solid #333;
        }

        h3 {
            background-color: #eeeeee;
            padding: 8px;
            margin-top: 20px;
        }

        .ligne {
            margin: 9px 0;
        }

        .signature {
            margin-top: 65px;
            text-align: right;
        }

        .pied {
            margin-top: 60px;
            text-align: center;
            font-size: 10px;
            border-top: 1px solid #999;
            padding-top: 10px;
        }
    </style>
</head>

<body>

    <div class="entete">
        <h2>COMMISSARIAT DE POLICE</h2>
        <p>Récépissé officiel de dépôt de plainte</p>
    </div>

    <div class="numero">
        NUMÉRO PV : {{ $plainte->numero_pv }}
    </div>

    <h3>1. Informations sur la plainte</h3>

    <div class="ligne">
        <strong>Date de dépôt :</strong>
        {{ $plainte->date_depot->format('d/m/Y à H:i') }}
    </div>

    <div class="ligne">
        <strong>Date des faits :</strong>
        {{ $plainte->date_faits->format('d/m/Y à H:i') }}
    </div>

    <div class="ligne">
        <strong>Lieu des faits :</strong>
        {{ $plainte->lieu_faits }}
    </div>

    <div class="ligne">
        <strong>Nature de l'infraction :</strong>
        {{ $plainte->nature_infraction }}
    </div>

    <div class="ligne">
        <strong>Description :</strong><br>
        {{ $plainte->description }}
    </div>

    <h3>2. Informations sur la victime</h3>

    <div class="ligne">
        <strong>Nom :</strong>
        {{ $plainte->victime->nom }}
    </div>

    <div class="ligne">
        <strong>Prénom :</strong>
        {{ $plainte->victime->prenom }}
    </div>

    <div class="ligne">
        <strong>Numéro de pièce :</strong>
        {{ $plainte->victime->numero_piece }}
    </div>

    <div class="ligne">
        <strong>Adresse :</strong>
        {{ $plainte->victime->adresse_complete }}
    </div>

    <div class="ligne">
        <strong>Téléphone :</strong>
        {{ $plainte->victime->telephone ?? 'Non renseigné' }}
    </div>

    <h3>3. Policier responsable</h3>

    <div class="ligne">
        <strong>Nom :</strong>
        {{ $plainte->policier->prenom }}
        {{ $plainte->policier->nom }}
    </div>

    <div class="ligne">
        <strong>Matricule :</strong>
        {{ $plainte->policier->matricule }}
    </div>

    <h3>4. Témoins</h3>

    @forelse($plainte->temoins as $temoin)
        <div class="ligne">
            <strong>{{ $temoin->prenom }} {{ $temoin->nom }}</strong><br>
            Déposition : {{ $temoin->pivot->deposition ?? 'Aucune déposition renseignée' }}
        </div>
    @empty
        <p>Aucun témoin enregistré.</p>
    @endforelse

    <div class="signature">
        <p>Signature du responsable</p>
        <br><br>
        __________________________
    </div>

    <div class="pied">
        Document généré automatiquement par le système de gestion du commissariat.
    </div>

</body>
</html>
