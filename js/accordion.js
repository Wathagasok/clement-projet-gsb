/**
 * ===================================
 * Gestion des Accordéons (Menus Déroulants)
 * ===================================
 * Script pour contrôler l'ouverture/fermeture des accordéons
 * Chaque accordéon peut être ouvert/fermé indépendamment
 */

document.addEventListener("DOMContentLoaded", function() {
    // Sélectionner tous les en-têtes d'accordéons
    const accordionHeaders = document.querySelectorAll(".accordion-header");
    
    // Pour chaque en-tête d'accordéon
    accordionHeaders.forEach(function(header) {
        // Ajouter un écouteur d'événement au clic
        header.addEventListener("click", function() {
            // Basculer la classe 'active' pour le style
            this.classList.toggle("active");
            
            // Récupérer le contenu associé (l'élément suivant)
            const content = this.nextElementSibling;
            
            // Basculer l'affichage du contenu
            if (content && content.classList.contains("accordion-content")) {
                content.classList.toggle("show");
            }
        });
    });
    
    console.log("Accordions initialises");
});
