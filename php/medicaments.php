<?php
    /**
     * PAGE : Médicaments
     * =================
     * Affiche tous les médicaments disponibles avec leurs familles et compositions
     * Les données sont récupérées depuis la base de données (table 'medicament' et 'famille')
     */
    
    require_once('../config.php');
    
    // Récupérer les médicaments avec leurs familles
    $sql = "SELECT m.MED_NOMCOMMERCIAL, m.MED_COMPOSITION, m.MED_EFFETS, f.FAM_LIBELLE 
            FROM medicament m
            LEFT JOIN famille f ON m.FAM_CODE = f.FAM_CODE 
            ORDER BY m.MED_NOMCOMMERCIAL";
    
    try {
        $stmt = $pdo->query($sql);
        $medicaments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        // En cas d'erreur, initialiser un tableau vide
        $medicaments = array();
        $error_message = "Erreur lors de la récupération des médicaments : " . $e->getMessage();
    }
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/style.css" >
        <title>GSP Project - Médicaments</title>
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
            <h2>Medicaments</h2>
            
            <?php if(isset($error_message)): ?>
                <div class="error-message">
                    Erreur : <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Affichage des médicaments sous forme d'un accordéon contenant un tableau -->
            <div class="accordion-item">
                <button class="accordion-header">
                    <span>Tous les Medicaments</span>
                    <span class="icon">▼</span>
                </button>
                <div class="accordion-content">
                    <?php if(count($medicaments) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Nom Commercial</th>
                                    <th>Famille</th>
                                    <th>Composition</th>
                                    <th>Effets</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($medicaments as $med): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($med['MED_NOMCOMMERCIAL']); ?></td>
                                        <td><?php echo htmlspecialchars($med['FAM_LIBELLE'] ?? 'Non classe'); ?></td>
                                        <td><?php echo htmlspecialchars($med['MED_COMPOSITION']); ?></td>
                                        <td><?php echo htmlspecialchars($med['MED_EFFETS'] ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data">
                            Aucun medicament trouve.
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