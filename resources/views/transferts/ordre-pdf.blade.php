<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ordre de transfert</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 18px;
            margin: 5px 0;
            text-transform: uppercase;
        }

        .header p {
            margin: 3px 0;
        }

        .reference {
            text-align: right;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .document-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin: 25px 0;
        }

        .section-title {
            background: #e9ecef;
            padding: 7px;
            font-weight: bold;
            border: 1px solid #999;
            margin-top: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
        }

        td, th {
            border: 1px solid #999;
            padding: 7px;
            vertical-align: top;
        }

        th {
            background: #f2f2f2;
            text-align: left;
        }

        .label {
            width: 35%;
            font-weight: bold;
        }

        .instruction {
            margin-top: 20px;
            line-height: 1.7;
            text-align: justify;
        }

        .signatures {
            width: 100%;
            margin-top: 55px;
        }

        .signatures td {
            border: none;
            text-align: center;
            width: 33.33%;
            padding-top: 10px;
        }

        .signature-space {
            height: 65px;
        }

        .footer {
            position: fixed;
            bottom: -15px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            border-top: 1px solid #999;
            padding-top: 5px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>COMMISSARIAT DE POLICE</h1>
        <p>Document administratif de transfert</p>
    </div>

    <div class="reference">
        Référence : {{ $transfert->numero_ordre }}
    </div>

    <div class="document-title">
        ORDRE OFFICIEL DE TRANSFERT
    </div>

    <p>
        Le présent document autorise le transfert de la personne mentionnée
        ci-dessous vers la destination indiquée, conformément aux informations
        enregistrées dans le système.
    </p>

    <div class="section-title">
        1. INFORMATIONS SUR LE TRANSFERT
    </div>

    <table>
        <tr>
            <td class="label">Numéro de l'ordre</td>
            <td>{{ $transfert->numero_ordre }}</td>
        </tr>
        <tr>
            <td class="label">Destination</td>
            <td>{{ $transfert->destination }}</td>
        </tr>
        <tr>
            <td class="label">Date et heure prévues</td>
            <td>
                {{ $transfert->date_heure_prevue
                    ? $transfert->date_heure_prevue->format('d/m/Y à H:i')
                    : 'Non renseignées' }}
            </td>
        </tr>
        <tr>
            <td class="label">Statut</td>
            <td>{{ $transfert->statut }}</td>
        </tr>
    </table>

    <div class="section-title">
        2. IDENTIFICATION DE LA PERSONNE TRANSFÉRÉE
    </div>

    <table>
        <tr>
            <td class="label">Nom et prénom</td>
            <td>
                {{ $transfert->gardeAVue?->suspect?->prenom ?? '' }}
                {{ $transfert->gardeAVue?->suspect?->nom ?? 'Non renseigné' }}
            </td>
        </tr>
        <tr>
            <td class="label">Numéro d'écrou</td>
            <td>{{ $transfert->gardeAVue?->numero_ecrou ?? 'Non renseigné' }}</td>
        </tr>
        <tr>
            <td class="label">Affaire concernée</td>
            <td>
                {{ $transfert->gardeAVue?->affaire?->numero_affaire ?? 'Non renseignée' }}
            </td>
        </tr>
    </table>

    <div class="section-title">
        3. INFORMATIONS SUR LE VÉHICULE
    </div>

    <table>
        <tr>
            <td class="label">Code du véhicule</td>
            <td>{{ $transfert->vehicule?->code_equipement ?? 'Non renseigné' }}</td>
        </tr>
        <tr>
            <td class="label">Immatriculation / numéro</td>
            <td>{{ $transfert->vehicule?->numero_serie_ou_plaque ?? 'Non renseigné' }}</td>
        </tr>
        <tr>
            <td class="label">Catégorie</td>
            <td>{{ $transfert->vehicule?->categorie ?? 'Non renseignée' }}</td>
        </tr>
    </table>

    <div class="section-title">
        4. PERSONNEL D'ESCORTE
    </div>

    <table>
        <thead>
            <tr>
                <th>Nom et prénom</th>
                <th>Matricule</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transfert->personnels as $personnel)
                <tr>
                    <td>{{ $personnel->prenom }} {{ $personnel->nom }}</td>
                    <td>{{ $personnel->matricule ?? 'Non renseigné' }}</td>
                    <td>{{ $personnel->grade ?? 'Non renseigné' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Aucun personnel d'escorte renseigné.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="instruction">
        <strong>INSTRUCTION :</strong>
        Le personnel désigné est chargé d'assurer le transfert de la personne
        identifiée dans le présent ordre vers la destination indiquée, dans le
        respect des procédures et des dispositions applicables.
    </div>

    <table class="signatures">
        <tr>
            <td>
                **Responsable ayant autorisé le transfert**
                <div class="signature-space"></div>
                Signature :
            </td>
            <td>
                **Responsable de l'escorte**
                <div class="signature-space"></div>
                Signature :
            </td>
            <td>
                **Autorité destinataire**
                <div class="signature-space"></div>
                Signature :
            </td>
        </tr>
    </table>

    <div class="footer">
        Ordre de transfert : {{ $transfert->numero_ordre }}
    </div>

</body>
</html>