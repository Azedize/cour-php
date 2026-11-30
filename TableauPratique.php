<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste et Clients</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 24px;
            color: #222;
        }

        .table-pro {
            width: 100%;
            max-width: 650px;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-radius: 6px;
            overflow: hidden;
        }

        .table-pro thead {
            background-color: #2c3e50;
            color: #fff;
            text-align: left;
        }

        .table-pro th,
        .table-pro td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .table-pro tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .table-pro tbody tr:hover {
            background-color: #eef2f7;
        }

        .config-box {
            margin-top: 20px;
            padding: 14px 16px;
            max-width: 650px;
            background-color: #f8f9fa;
            border-left: 4px solid #2c3e50;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <?php
    $A = 0;
    $T = array($A++ => "Janvier", $A => "Février", "Mars", $A++ => "Avril");
    $Clients = array(
        array("code" => "123", "nom" => "Dupont", "prenom" => "Jean"),
        array("code" => "456", "nom" => "Martin", "prenom" => "Marie"),
        array("code" => "789", "nom" => "Bernard", "prenom" => "Sophie")
    );
    ?>

    <ul>
        <?php foreach ($T as $mois): ?>
            <li><?= htmlspecialchars($mois) ?></li>
        <?php endforeach; ?>
    </ul>

    <table class="table-pro">
        <thead>
            <tr>
                <th>Code</th>
                <th>Nom</th>
                <th>Prénom</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($Clients as $client): ?>
                <tr>
                    <td><?= htmlspecialchars($client['code']) ?></td>
                    <td><?= htmlspecialchars($client['nom']) ?></td>
                    <td><?= htmlspecialchars($client['prenom']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php
    $fichier = __DIR__ . '/.env';
    $config = [];

    if (file_exists($fichier)) {
        $lignes = file($fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lignes as $ligne) {
            $ligne = trim($ligne);
            if ($ligne === '' || str_starts_with($ligne, '#')) {
                continue;
            }

            $parties = explode(':', $ligne, 2);
            if (count($parties) === 2) {
                $cle = trim($parties[0]);
                $valeur = trim($parties[1]);
                $config[$cle] = $valeur;
            }
        }
    }

    $hote = $config['adr_serveur'] ?? '';
    $utilisateur = $config['nom_utilisateur'] ?? '';
    $motDePasse = $config['mot_passe'] ?? '';
    $base = $config['nom_BD'] ?? '';
    ?>

    <div class="config-box">
        <?php if (empty($config)): ?>
            <p>Fichier <strong>config.txt</strong> introuvable ou vide.</p>
        <?php else: ?>
            <p><strong>Serveur :</strong> <?= htmlspecialchars($hote) ?></p>
            <p><strong>Utilisateur :</strong> <?= htmlspecialchars($utilisateur) ?></p>
            <p><strong>Base :</strong> <?= htmlspecialchars($base) ?></p>
        <?php endif; ?>
    </div>



    <?php

        $file = __DIR__ . '/file.txt';
        $Users = [];

        if (file_exists($file)) {
            $lignes = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lignes as $ligne) {
                $ligne = trim($ligne);
                if ($ligne === '' || str_starts_with($ligne, '#')) {
                    continue;
                }

                $parties = explode(';', $ligne, 3);
                if (count($parties) === 3) {
                    $id = trim($parties[0]);
                    $nom = trim($parties[1]);
                    $prenom = trim($parties[2]);

                    $Users[] = [
                        'id' => $id,
                        'nom' => $nom,
                        'prenom' => $prenom,
                    ];

                 
                }
            }
        }

    ?>
    <ul>
    <?php foreach ($Users as $user): ?>
        <li>
            <?= htmlspecialchars($user['id']) ?> # <?= htmlspecialchars($user['prenom']) ?> # <?= htmlspecialchars($user['nom']) ?>
        </li>
    <?php endforeach; ?>
</ul>
</body>
</html>