<?php
require_once 'connexion.php';
$titre = 'Liste des niveaux';

$niveaux = $pdo->query("SELECT id_niveau, libelle FROM niveaux ORDER BY libelle")->fetchAll();

include 'header.php';
?>
<h2>Liste des niveaux</h2>
<?php afficher_message(); ?>
<p><a class="bouton" href="niveau_form.php">Ajouter un niveau</a></p>

<table>
    <tr>
        <th>N°</th>
        <th>Niveau</th>
        <th>Actions</th>
    </tr>
    <?php if (count($niveaux) === 0): ?>
        <tr><td colspan="3">Aucun niveau enregistré.</td></tr>
    <?php endif; ?>
    <?php foreach ($niveaux as $n): ?>
    <tr>
        <td><?= (int)$n['id_niveau'] ?></td>
        <td><?= h($n['libelle']) ?></td>
        <td class="actions">
            <a class="bouton" href="niveau_form.php?id=<?= (int)$n['id_niveau'] ?>">Modifier</a>
            <form method="post" action="niveau_supprimer.php">
                <input type="hidden" name="id" value="<?= (int)$n['id_niveau'] ?>">
                <button type="submit" class="bouton danger">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include 'footer.php'; ?>
