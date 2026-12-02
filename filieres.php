<?php
require_once 'connexion.php';
$titre = 'Liste des filières';

$filieres = $pdo->query("SELECT id_filiere, nom_filiere FROM filieres ORDER BY nom_filiere")->fetchAll();

include 'header.php';
?>
<h2>Liste des filières</h2>
<?php afficher_message(); ?>
<p><a class="bouton" href="filiere_form.php">Ajouter une filière</a></p>

<table>
    <tr>
        <th>N°</th>
        <th>Nom de la filière</th>
        <th>Actions</th>
    </tr>
    <?php if (count($filieres) === 0): ?>
        <tr><td colspan="3">Aucune filière enregistrée.</td></tr>
    <?php endif; ?>
    <?php foreach ($filieres as $f): ?>
    <tr>
        <td><?= (int)$f['id_filiere'] ?></td>
        <td><?= h($f['nom_filiere']) ?></td>
        <td class="actions">
            <a class="bouton" href="filiere_form.php?id=<?= (int)$f['id_filiere'] ?>">Modifier</a>
            <form method="post" action="filiere_supprimer.php">
                <input type="hidden" name="id" value="<?= (int)$f['id_filiere'] ?>">
                <button type="submit" class="bouton danger">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include 'footer.php'; ?>
