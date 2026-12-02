<?php
require_once 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)(isset($_POST['id']) ? $_POST['id'] : 0);
    if ($id > 0) {
        try {
            $req = $pdo->prepare("DELETE FROM filieres WHERE id_filiere = ?");
            $req->execute([$id]);
            header('Location: filieres.php?msg=supprime');
        } catch (PDOException $e) {
            // 1451 : la filière est encore utilisée par des étudiants
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1451) {
                header('Location: filieres.php?msg=lie');
            } else {
                throw $e;
            }
        }
        exit;
    }
}
header('Location: filieres.php');
exit;
