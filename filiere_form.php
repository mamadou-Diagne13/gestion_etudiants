<?php
require_once 'connexion.php';

$erreur = '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$filiere = ['nom_filiere' => ''];

if ($id > 0) {
    $req = $pdo->prepare("SELECT * FROM filieres WHERE id_filiere = ?");
    $req->execute([$id]);
    $trouve = $req->fetch();
    if (!$trouve) {
        header('Location: filieres.php');
        exit;
    }
    $filiere = $trouve;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filiere['nom_filiere'] = trim(isset($_POST['nom_filiere']) ? $_POST['nom_filiere'] : '');

    if ($filiere['nom_filiere'] === '') {
        $erreur = 'Le nom de la filière est obligatoire.';
    } else {
        try {
            if ($id > 0) {
                $req = $pdo->prepare("UPDATE filieres SET nom_filiere = ? WHERE id_filiere = ?");
                $req->execute([$filiere['nom_filiere'], $id]);
                header('Location: filieres.php?msg=modifie');
            } else {
                $req = $pdo->prepare("INSERT INTO filieres (nom_filiere) VALUES (?)");
                $req->execute([$filiere['nom_filiere']]);
                header('Location: filieres.php?msg=ajoute');
            }
            exit;
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
                $erreur = 'Cette filière existe déjà.';
            } else {
                throw $e;
            }
        }
    }
}

$titre = $id > 0 ? 'Modifier une filière' : 'Ajouter une filière';
include 'header.php';
?>
<h2><?= h($titre) ?></h2>
<?php if ($erreur !== ''): ?>
    <p class="message erreur"><?= h($erreur) ?></p>
<?php endif; ?>

<form method="post" action="filiere_form.php<?= $id > 0 ? '?id=' . $id : '' ?>">
    <label for="nom_filiere">Nom de la filière</label>
    <input type="text" id="nom_filiere" name="nom_filiere" maxlength="100" value="<?= h($filiere['nom_filiere']) ?>" required>

    <button type="submit" class="bouton"><?= $id > 0 ? 'Enregistrer les modifications' : 'Ajouter' ?></button>
    <a class="bouton gris" href="filieres.php">Annuler</a>
</form>
<?php include 'footer.php'; ?>
