<?php
require_once 'connexion.php';

$erreur = '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$etudiant = [
    'matricule' => '', 'nom' => '', 'prenom' => '',
    'date_naissance' => '', 'email' => '',
    'id_filiere' => 0, 'id_niveau' => 0,
];

// Modification : on charge l'étudiant existant
if ($id > 0) {
    $req = $pdo->prepare("SELECT * FROM etudiants WHERE id_etudiant = ?");
    $req->execute([$id]);
    $trouve = $req->fetch();
    if (!$trouve) {
        header('Location: etudiants.php');
        exit;
    }
    $etudiant = $trouve;
}

$filieres = $pdo->query("SELECT id_filiere, nom_filiere FROM filieres ORDER BY nom_filiere")->fetchAll();
$niveaux = $pdo->query("SELECT id_niveau, libelle FROM niveaux ORDER BY libelle")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['matricule', 'nom', 'prenom', 'date_naissance', 'email'] as $champ) {
        $etudiant[$champ] = trim(isset($_POST[$champ]) ? $_POST[$champ] : '');
    }
    $etudiant['id_filiere'] = (int)(isset($_POST['id_filiere']) ? $_POST['id_filiere'] : 0);
    $etudiant['id_niveau'] = (int)(isset($_POST['id_niveau']) ? $_POST['id_niveau'] : 0);

    $date = DateTime::createFromFormat('Y-m-d', $etudiant['date_naissance']);

    if ($etudiant['matricule'] === '' || $etudiant['nom'] === '' || $etudiant['prenom'] === ''
        || $etudiant['date_naissance'] === '' || $etudiant['email'] === '') {
        $erreur = 'Tous les champs sont obligatoires.';
    } elseif (!$date || $date->format('Y-m-d') !== $etudiant['date_naissance']) {
        $erreur = 'La date de naissance est invalide.';
    } elseif (!filter_var($etudiant['email'], FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email est invalide.";
    } elseif ($etudiant['id_filiere'] <= 0 || $etudiant['id_niveau'] <= 0) {
        $erreur = 'Veuillez choisir une filière et un niveau.';
    } else {
        try {
            if ($id > 0) {
                $req = $pdo->prepare(
                    "UPDATE etudiants
                     SET matricule = ?, nom = ?, prenom = ?, date_naissance = ?, email = ?,
                         id_filiere = ?, id_niveau = ?
                     WHERE id_etudiant = ?"
                );
                $req->execute([
                    $etudiant['matricule'], $etudiant['nom'], $etudiant['prenom'],
                    $etudiant['date_naissance'], $etudiant['email'],
                    $etudiant['id_filiere'], $etudiant['id_niveau'], $id,
                ]);
                header('Location: etudiants.php?msg=modifie');
            } else {
                $req = $pdo->prepare(
                    "INSERT INTO etudiants (matricule, nom, prenom, date_naissance, email, id_filiere, id_niveau)
                     VALUES (?, ?, ?, ?, ?, ?, ?)"
                );
                $req->execute([
                    $etudiant['matricule'], $etudiant['nom'], $etudiant['prenom'],
                    $etudiant['date_naissance'], $etudiant['email'],
                    $etudiant['id_filiere'], $etudiant['id_niveau'],
                ]);
                header('Location: etudiants.php?msg=ajoute');
            }
            exit;
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
                $erreur = 'Ce matricule existe déjà.';
            } elseif (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1452) {
                $erreur = 'La filière ou le niveau choisi est invalide.';
            } else {
                throw $e;
            }
        }
    }
}

$titre = $id > 0 ? 'Modifier un étudiant' : 'Ajouter un étudiant';
include 'header.php';
?>
<h2><?= h($titre) ?></h2>
<?php if ($erreur !== ''): ?>
    <p class="message erreur"><?= h($erreur) ?></p>
<?php endif; ?>

<?php if (count($filieres) === 0): ?>
    <p class="message erreur">Aucune filière n'existe encore. <a href="filiere_form.php">Ajoutez d'abord une filière</a>.</p>
<?php endif; ?>

<form method="post" action="etudiant_form.php<?= $id > 0 ? '?id=' . $id : '' ?>">
    <label for="matricule">Matricule</label>
    <input type="text" id="matricule" name="matricule" maxlength="20" value="<?= h($etudiant['matricule']) ?>" required>

    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" maxlength="50" value="<?= h($etudiant['nom']) ?>" required>

    <label for="prenom">Prénom</label>
    <input type="text" id="prenom" name="prenom" maxlength="50" value="<?= h($etudiant['prenom']) ?>" required>

    <label for="date_naissance">Date de naissance</label>
    <input type="date" id="date_naissance" name="date_naissance" value="<?= h($etudiant['date_naissance']) ?>" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" maxlength="100" value="<?= h($etudiant['email']) ?>" required>

    <label for="id_filiere">Filière</label>
    <select id="id_filiere" name="id_filiere" required>
        <option value="">-- Choisir une filière --</option>
        <?php foreach ($filieres as $f): ?>
            <option value="<?= (int)$f['id_filiere'] ?>" <?= (int)$etudiant['id_filiere'] === (int)$f['id_filiere'] ? 'selected' : '' ?>>
                <?= h($f['nom_filiere']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_niveau">Niveau</label>
    <select id="id_niveau" name="id_niveau" required>
        <option value="">-- Choisir un niveau --</option>
        <?php foreach ($niveaux as $n): ?>
            <option value="<?= (int)$n['id_niveau'] ?>" <?= (int)$etudiant['id_niveau'] === (int)$n['id_niveau'] ? 'selected' : '' ?>>
                <?= h($n['libelle']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="bouton"><?= $id > 0 ? 'Enregistrer les modifications' : 'Ajouter' ?></button>
    <a class="bouton gris" href="etudiants.php">Annuler</a>
</form>
<?php include 'footer.php'; ?>
