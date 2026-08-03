const toggleBtn = document.getElementById('toggleMenu');
const menu = document.getElementById('menu');
// const icon = document.getElementById('menu-icon');

if(toggleBtn && menu) {     
toggleBtn.addEventListener('click', function () {

    const isOpen = menu.classList.contains('max-h-40');

    // Toggle menu
    menu.classList.toggle('max-h-0');
    menu.classList.toggle('max-h-40'); // sesuaikan tinggi
    menu.classList.toggle('opacity-0');
    menu.classList.toggle('mt-5');
    menu.classList.toggle('opacity-100');

    
});
}