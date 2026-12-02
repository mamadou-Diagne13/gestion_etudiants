<?php
require_once 'connexion.php';

$erreur = '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$niveau = ['libelle' => ''];

if ($id > 0) {
    $req = $pdo->prepare("SELECT * FROM niveaux WHERE id_niveau = ?");
    $req->execute([$id]);
    $trouve = $req->fetch();
    if (!$trouve) {
        header('Location: niveaux.php');
        exit;
    }
    $niveau = $trouve;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $niveau['libelle'] = trim(isset($_POST['libelle']) ? $_POST['libelle'] : '');

    if ($niveau['libelle'] === '') {
        $erreur = 'Le libellé du niveau est obligatoire.';
    } else {
        try {
            if ($id > 0) {
                $req = $pdo->prepare("UPDATE niveaux SET libelle = ? WHERE id_niveau = ?");
                $req->execute([$niveau['libelle'], $id]);
                header('Location: niveaux.php?msg=modifie');
            } else {
                $req = $pdo->prepare("INSERT INTO niveaux (libelle) VALUES (?)");
                $req->execute([$niveau['libelle']]);
                header('Location: niveaux.php?msg=ajoute');
            }
            exit;
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
                $erreur = 'Ce niveau existe déjà.';
            } else {
                throw $e;
            }
        }
    }
}

$titre = $id > 0 ? 'Modifier un niveau' : 'Ajouter un niveau';
include 'header.php';
?>
<h2><?= h($titre) ?></h2>
<?php if ($erreur !== ''): ?>
    <p class="message erreur"><?= h($erreur) ?></p>
<?php endif; ?>

<form method="post" action="niveau_form.php<?= $id > 0 ? '?id=' . $id : '' ?>">
    <label for="libelle">Niveau (exemple : L1)</label>
    <input type="text" id="libelle" name="libelle" maxlength="10" value="<?= h($niveau['libelle']) ?>" required>

    <button type="submit" class="bouton"><?= $id > 0 ? 'Enregistrer les modifications' : 'Ajouter' ?></button>
    <a class="bouton gris" href="niveaux.php">Annuler</a>
</form>
<?php include 'footer.php'; ?>
