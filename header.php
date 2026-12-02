<?php require_once 'connexion.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= h(isset($titre) ? $titre : 'Gestion des étudiants') ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>Gestion des étudiants</h1>
    <nav>
        <a href="etudiants.php">Étudiants</a>
        <a href="filieres.php">Filières</a>
        <a href="niveaux.php">Niveaux</a>
    </nav>
</header>
<main>
