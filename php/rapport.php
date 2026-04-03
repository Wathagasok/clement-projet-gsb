<!DOCTYPE html>
<html lang="fr">

    <?php
        /**
         * PAGE : Rapports
         * ===============
         * Affiche tous les rapports de visite disponibles
         * Les données sont récupérées depuis la base de données
         */
        
        require_once('../config.php');
        
        // Récupérer les rapports classés par date décroissante
        $sql = "SELECT RAP_NUM, RAP_DATE, RAP_BILAN, RAP_MOTIF FROM rapport_visite ORDER BY RAP_DATE DESC";
        try {
            $stmt = $pdo->query($sql);
            $rapports = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            // En cas d'erreur, initialiser un tableau vide
            $rapports = array();
            $error_message = "Erreur lors de la récupération des rapports : " . $e->getMessage();
        }
    ?>
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/style.css" >
        <title>GSP Project - Rapport</title>
        <!-- Script du menu hamburger (doit être après les éléments du menu) -->
        <script src="../js/menuHamburger.js" defer></script>
        <!-- Script des accordéons (pour afficher/masquer les données) -->
        <script src="../js/accordion.js" defer></script>
    </head>
        
    <header>
        <h1>GSP Project</h1>
        <img src="../img/gsb_logo.png" alt="logo gsb">
    </header>

    <body>
        <!-- Création d'un menu Hamburger -->
        <button id="open" class="burger-btn">
            <span class="burger-icon">
            <span></span>
            <span></span>
            <span></span>
            </span>
        </button>

        <!-- Barre de navigation latérale (Sidebar) -->
        <div id="menuJS" class="menuCSS">
            <!-- Bouton pour fermer le menu -->
            <button id="closedJS" class="closedCSS">X</button>
            
            <!-- Liens de navigation -->
            <ul>
                <li><a href="../index.php">Accueil</a></li>
                <li><a href="rapport.php">Rapports</a></li>
                <li><a href="medicaments.php">Medicaments</a></li>
                <li><a href="praticien.php">Praticiens</a></li>
                <li><a href="visiteurs.php">Visiteurs</a></li>
            </ul>
        </div>

        <main>
            <h2>Rapports</h2>
            
            <?php if(isset($error_message)): ?>
                <div class="error-message">
                    Erreur : <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Affichage des rapports sous forme d'un accordéon contenant un tableau -->
            <div class="accordion-item">
                <button class="accordion-header">
                    <span>Tous les Rapports</span>
                    <span class="icon">▼</span>
                </button>
                <div class="accordion-content">
                    <?php if(isset($rapports) && count($rapports) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Numero</th>
                                    <th>Date</th>
                                    <th>Bilan</th>
                                    <th>Motif</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rapports as $rap): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($rap['RAP_NUM']); ?></td>
                                        <td><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($rap['RAP_DATE']))); ?></td>
                                        <td><?php echo htmlspecialchars($rap['RAP_BILAN']); ?></td>
                                        <td><?php echo htmlspecialchars($rap['RAP_MOTIF']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data">
                            Aucun rapport trouve.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
        
    </body>

    <footer>
        <p>&copy; 2026 DALLET Clément | projet GSB</p>
    </footer>

</html>