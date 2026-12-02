<?php
require_once 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)(isset($_POST['id']) ? $_POST['id'] : 0);
    if ($id > 0) {
        $req = $pdo->prepare("DELETE FROM etudiants WHERE id_etudiant = ?");
        $req->execute([$id]);
        header('Location: etudiants.php?msg=supprime');
        exit;
    }
}
header('Location: etudiants.php');
exit;
