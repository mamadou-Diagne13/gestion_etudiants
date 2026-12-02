<?php
require_once 'connexion.php';
$titre = 'Liste des étudiants';

$etudiants = $pdo->query(
    "SELECT e.id_etudiant, e.matricule, e.nom, e.prenom, e.date_naissance, e.email,
            f.nom_filiere, n.libelle
     FROM etudiants e
     INNER JOIN filieres f ON e.id_filiere = f.id_filiere
     INNER JOIN niveaux n ON e.id_niveau = n.id_niveau
     ORDER BY e.nom, e.prenom"
)->fetchAll();

include 'header.php';
?>
<h2>Liste des étudiants</h2>
<?php afficher_message(); ?>
<p><a class="bouton" href="etudiant_form.php">Ajouter un étudiant</a></p>

<table>
    <tr>
        <th>Matricule</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Date de naissance</th>
        <th>Email</th>
        <th>Filière</th>
        <th>Niveau</th>
        <th>Actions</th>
    </tr>
    <?php if (count($etudiants) === 0): ?>
        <tr><td colspan="8">Aucun étudiant enregistré.</td></tr>
    <?php endif; ?>
    <?php foreach ($etudiants as $e): ?>
    <tr>
        <td><?= h($e['matricule']) ?></td>
        <td><?= h($e['nom']) ?></td>
        <td><?= h($e['prenom']) ?></td>
        <td><?= h($e['date_naissance']) ?></td>
        <td><?= h($e['email']) ?></td>
        <td><?= h($e['nom_filiere']) ?></td>
        <td><?= h($e['libelle']) ?></td>
        <td class="actions">
            <a class="bouton" href="etudiant_form.php?id=<?= (int)$e['id_etudiant'] ?>">Modifier</a>
            <form method="post" action="etudiant_supprimer.php">
                <input type="hidden" name="id" value="<?= (int)$e['id_etudiant'] ?>">
                <button type="submit" class="bouton danger">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include 'footer.php'; ?>
