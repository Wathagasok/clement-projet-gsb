<?php
/**
 * ===================================
 * Fichier de Configuration - GSB Project
 * ===================================
 * Ce fichier gère la connexion à la base de données MySQL
 * Utilisé dans toutes les pages pour récupérer les données
 */

// Configuration des paramètres de connexion à MySQL
$host = "127.0.0.1";           // Serveur MySQL (localhost)
$user = "root";                 // Utilisateur MySQL
$password = "";                 // Mot de passe (vide par défaut)
$dbname = "gsb";                // Nom de la base de données

// Tentative de connexion à la base de données
try {
    // Créer une connexion PDO (PHP Data Objects)
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4", 
        $user, 
        $password
    );
    
    // Configurer le mode d'erreur pour afficher les exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    // En cas d'erreur de connexion, afficher le message d'erreur
    echo "Erreur de connexion a la base de donnees : " . $e->getMessage();
    die();  // Arrêter l'exécution du script
}
?>
