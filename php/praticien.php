<?php
    /**
     * PAGE : Praticiens
     * =================
     * Affiche la liste de tous les praticiens médicaux
     * Les données incluent : numéro, nom, prénom, adresse, code postal, ville
     */
    
    require_once('../config.php');
    
    // Récupérer les praticiens classés par nom
    $sql = "SELECT PRA_NUM, PRA_NOM, PRA_PRENOM, PRA_ADRESSE, PRA_CP, PRA_VILLE FROM praticien ORDER BY PRA_NOM";
    try {
        $stmt = $pdo->query($sql);
        $praticiens = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        // En cas d'erreur
        $praticiens = array();
        $error_message = "Erreur lors de la récupération des praticiens : " . $e->getMessage();
    }
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/style.css" >
        <title>GSP Project - Praticiens</title>
        <!-- Script du menu hamburger -->
        <script src="../js/menuHamburger.js" defer></script>
        <!-- Script des accordéons -->
        <script src="../js/accordion.js" defer></script>
    </head>
        
    <header>
        <h1>GSP Project</h1>
        <img src="../img/gsb_logo.png" alt="logo gsb">
    </header>

    <body>
        <!-- Bouton menu hamburger -->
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
                <li><a href="../index.php">Accueil</a></li>
                <li><a href="rapport.php">Rapports</a></li>
                <li><a href="medicaments.php">Medicaments</a></li>
                <li><a href="praticien.php">Praticiens</a></li>
                <li><a href="visiteurs.php">Visiteurs</a></li>
            </ul>
        </div>

        <main>
            <h2>Praticiens</h2>
            
            <?php if(isset($error_message)): ?>
                <div class="error-message">
                    Erreur : <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Affichage des praticiens sous forme d'un accordéon contenant un tableau -->
            <div class="accordion-item">
                <button class="accordion-header">
                    <span>Tous les Praticiens</span>
                    <span class="icon">▼</span>
                </button>
                <div class="accordion-content">
                    <?php if(isset($praticiens) && count($praticiens) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Numero</th>
                                    <th>Nom</th>
                                    <th>Prenom</th>
                                    <th>Adresse</th>
                                    <th>CP</th>
                                    <th>Ville</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($praticiens as $pra): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($pra['PRA_NUM']); ?></td>
                                        <td><?php echo htmlspecialchars($pra['PRA_NOM']); ?></td>
                                        <td><?php echo htmlspecialchars($pra['PRA_PRENOM']); ?></td>
                                        <td><?php echo htmlspecialchars($pra['PRA_ADRESSE']); ?></td>
                                        <td><?php echo htmlspecialchars($pra['PRA_CP']); ?></td>
                                        <td><?php echo htmlspecialchars($pra['PRA_VILLE']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data">
                            Aucun praticien trouve.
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