<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['connected']) || $_SESSION['connected'] !== true) {
    header("Location: login.php");
    exit();
}

// Traiter la déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/style.css" >
        <title>GSP Project</title>
        <script src="js/menuHamburger.js" defer></script>
    </head>
        
    <header>
        <h1>GSP Project</h1>
        <img src="img/gsb_logo.png" alt="logo gsb">
    </header>

    <body>
        <!-- Bouton pour ouvrir le menu hamburger -->
        <button id="open" class="burger-btn">
            <span class="burger-icon">
            <span></span>
            <span></span>
            <span></span>
            </span>
        </button>

        <!-- Barre de navigation latérale (Sidebar) -->
        <div id="menuJS" class="menuCSS">
            <button id="closedJS" class="closedCSS">X</button>
                <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="php/rapport.php">Rapports</a></li>
                <li><a href="php/medicaments.php">Medicaments</a></li>
                <li><a href="php/praticien.php">Praticiens</a></li>
                <li><a href="php/visiteurs.php">Visiteurs</a></li>
            </ul>
        </div>

        <main>
            <h2>Bienvenue sur la Gestion Sante Bio !</h2>
            <p>Cette application vous permet de consulter :</p>
            <ul>
                <li><strong>Rapports</strong> - Tous les rapports de visite</li>
                <li><strong>Medicaments</strong> - Base de donnees des medicaments</li>
                <li><strong>Praticiens</strong> - Annuaire des praticiens</li>
                <li><strong>Visiteurs</strong> - Annuaire des visiteurs</li>
            </ul>
            <p style="margin-top: 30px; padding: 15px; background-color: #e3f2fd; border-radius: 6px; border-left: 4px solid #2196F3;">
                Astuce : Cliquez sur le bouton menu en haut a gauche pour naviguer entre les sections.
            </p>
        </main>

        <div style="position: fixed; bottom: 20px; right: 20px; color: #666; font-size: 13px; background: white; padding: 10px 15px; border-radius: 6px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <span>Bienvenue, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
            <a href="?logout=true" style="margin-left: 10px; color: #667eea; text-decoration: none; font-weight: 600;">Déconnexion</a>
        </div>
    </body>

    <footer>
        <p>&copy; 2026 DALLET Clément | projet GSB</p>
    </footer>

</html>