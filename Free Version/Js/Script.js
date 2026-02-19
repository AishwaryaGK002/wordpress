// This script will be used for interactive features
document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('mobile-menu');
    const navMenu = document.querySelector('.nav-menu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            // This "toggles" a class called 'active' on the menu
            navMenu.classList.toggle('active');
            
            // This changes the hamburger icon look when clicked
            menuToggle.classList.toggle('is-active');
        });
    }
});