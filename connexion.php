<?php
// Connexion à la base de données MySQL avec PDO
$hote = 'localhost';
$base = 'gestion_etudiants';
$utilisateur = 'root';
$mot_de_passe = ''; // WampServer : mot de passe vide par défaut

try {
    $pdo = new PDO(
        "mysql:host=$hote;dbname=$base;charset=utf8mb4",
        $utilisateur,
        $mot_de_passe,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . htmlspecialchars($e->getMessage()));
}

// Protège l'affichage des données
function h($valeur)
{
    return htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
}

// Affiche un message après une action (ajout, modification, suppression)
function afficher_message()
{
    $messages = [
        'ajoute'   => ['succes', 'Enregistrement ajouté avec succès.'],
        'modifie'  => ['succes', 'Enregistrement modifié avec succès.'],
        'supprime' => ['succes', 'Enregistrement supprimé avec succès.'],
        'lie'      => ['erreur', 'Suppression impossible : cet enregistrement est utilisé par des étudiants.'],
    ];
    if (isset($_GET['msg']) && isset($messages[$_GET['msg']])) {
        list($type, $texte) = $messages[$_GET['msg']];
        echo '<p class="message ' . $type . '">' . h($texte) . '</p>';
    }
}
