<?php
require_once 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)(isset($_POST['id']) ? $_POST['id'] : 0);
    if ($id > 0) {
        try {
            $req = $pdo->prepare("DELETE FROM niveaux WHERE id_niveau = ?");
            $req->execute([$id]);
            header('Location: niveaux.php?msg=supprime');
        } catch (PDOException $e) {
            // 1451 : le niveau est encore utilisé par des étudiants
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1451) {
                header('Location: niveaux.php?msg=lie');
            } else {
                throw $e;
            }
        }
        exit;
    }
}
header('Location: niveaux.php');
exit;
