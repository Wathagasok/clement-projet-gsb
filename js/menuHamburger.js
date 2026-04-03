// Sélection des éléments DOM
const menu = document.getElementById("menuJS");
const openBtn = document.getElementById("open");
const closeBtn = document.getElementById("closedJS");

// Vérifier que les éléments existent
if (menu && openBtn && closeBtn) {
    // Ouvrir le menu
    openBtn.addEventListener("click", function(e) {
        menu.classList.add("active");
        openBtn.classList.add("active");
    });

    // Fermer le menu
    closeBtn.addEventListener("click", function(e) {
        e.preventDefault();
        menu.classList.remove("active");
        openBtn.classList.remove("active");
    });

    // Fermer le menu en cliquant sur un lien du menu
    const menuLinks = menu.querySelectorAll("a");
    menuLinks.forEach(link => {
        link.addEventListener("click", function() {
            menu.classList.remove("active");
            openBtn.classList.remove("active");
        });
    });

    // Fermer en cliquant en dehors du menu
    document.addEventListener("click", function(e) {
        const isClickInsideMenu = menu.contains(e.target);
        const isClickOnBtn = openBtn.contains(e.target);
        
        if (!isClickInsideMenu && !isClickOnBtn && menu.classList.contains("active")) {
            menu.classList.remove("active");
            openBtn.classList.remove("active");
        }
    });
} else {
    console.warn("Menu, openBtn ou closeBtn n'ont pas pu être trouvés.");
}