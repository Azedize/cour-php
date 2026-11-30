<?php
$fichierJson = __DIR__ . '/etudiants.json';
$etudiantCible = null;

// Valeurs par défaut (Question 4 : ex. Sexe = M, Langue = Ar cochée, Spécialité = Cybersécurité)
$etudiant = [
    'code' => '',
    'nom' => '',
    'prenom' => '',
    'sexe' => 'M',
    'langues' => ['Ar'],
    'specialite' => 'Cybersécurité',
    'note' => ''
];

// Question 5 : Charger etudiants.json et rechercher l'étudiant de code "C02"
if (file_exists($fichierJson)) {
    $contenu = file_get_contents($fichierJson);
    $etudiants = json_decode($contenu, true);

    if (is_array($etudiants)) {
        foreach ($etudiants as $item) {
            if (($item['code'] ?? '') === 'C02') {
                $etudiantCible = $item;
                break;
            }
        }
    }
}

// Correspondance entre les libellés du JSON et les codes des cases du formulaire
$mapLangues = [
    'Arabe' => 'Ar',
    'Ar' => 'Ar',
    'Français' => 'Fr',
    'Francais' => 'Fr',
    'Fr' => 'Fr',
    'Anglais' => 'Ang',
    'Ang' => 'Ang',
    'Espagnol' => 'Esp',
    'Esp' => 'Esp',
];

if ($etudiantCible !== null) {
    $etudiant['code'] = $etudiantCible['code'] ?? '';
    $etudiant['nom'] = $etudiantCible['nom'] ?? '';
    $etudiant['prenom'] = $etudiantCible['prenom'] ?? '';
    $etudiant['sexe'] = $etudiantCible['sexe'] ?? 'M';
    $etudiant['specialite'] = $etudiantCible['sepecialite'] ?? '';
    $etudiant['note'] = $etudiantCible['note'] ?? '';

    $languesCoches = [];
    if (!empty($etudiantCible['langues'])) {
        foreach (explode(',', $etudiantCible['langues']) as $langue) {
            $langueNettoyee = trim($langue);
            if (isset($mapLangues[$langueNettoyee])) {
                $languesCoches[] = $mapLangues[$langueNettoyee];
            }
        }
    }
    $etudiant['langues'] = $languesCoches;
}

$optionsLangues = [
    'Ar' => 'Ar',
    'Fr' => 'Fr',
    'Ang' => 'Ang',
    'Esp' => 'Esp'
];

$optionsSpecialites = [
    'Télécommunication',
    'Informatique',
    'Cybersécurité',
    'Logistique'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire Étudiant</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
        }
        .ligne {
            margin-bottom: 10px;
        }
        .label {
            display: inline-block;
            width: 110px;
            vertical-align: top;
        }
        .actions {
            margin-top: 14px;
        }
    </style>
</head>
<body>
    <?php if ($etudiantCible === null): ?>
        <p style="color: #b00020;">Étudiant avec le code « C02 » introuvable dans etudiants.json.</p>
    <?php endif; ?>

    <form method="post" action="">
        <div class="ligne">
            <label class="label" for="code">Code</label>
            <input type="text" id="code" name="code" value="<?= htmlspecialchars((string)$etudiant['code']) ?>">
        </div>

        <div class="ligne">
            <label class="label" for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars((string)$etudiant['nom']) ?>">
        </div>

        <div class="ligne">
            <label class="label" for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars((string)$etudiant['prenom']) ?>">
        </div>

        <div class="ligne">
            <span class="label">Sexe</span>
            <label>
                <input type="radio" name="sexe" value="F" <?= ($etudiant['sexe'] === 'F') ? 'checked' : '' ?>> F
            </label>
            <label>
                <input type="radio" name="sexe" value="M" <?= ($etudiant['sexe'] === 'M') ? 'checked' : '' ?>> M
            </label>
        </div>

        <div class="ligne">
            <span class="label">Langues</span>
            <?php foreach ($optionsLangues as $valeur => $libelle): ?>
                <label>
                    <input
                        type="checkbox"
                        name="langues[]"
                        value="<?= htmlspecialchars($valeur) ?>"
                        <?= in_array($valeur, $etudiant['langues'], true) ? 'checked' : '' ?>
                    >
                    <?= htmlspecialchars($libelle) ?>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="ligne">
            <label class="label" for="specialite">Spécialité</label>
            <select id="specialite" name="specialite">
                <?php foreach ($optionsSpecialites as $specialite): ?>
                    <option
                        value="<?= htmlspecialchars($specialite) ?>"
                        <?= ($etudiant['specialite'] === $specialite) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($specialite) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="ligne">
            <label class="label" for="note">Moyenne</label>
            <input type="text" id="note" name="note" value="<?= htmlspecialchars((string)$etudiant['note']) ?>">
        </div>

        <div class="actions">
            <button type="submit" name="envoyer">Envoyer</button>
            <button type="reset" name="annuler">Annuler</button>
        </div>
    </form>
</body>
</html>