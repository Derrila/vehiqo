const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');

menuToggle?.addEventListener('click', () => {
    const isOpen = sidebar.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', String(isOpen));
});

document.querySelectorAll('.nav-item-v').forEach(link => {
    const path = new URL(link.href).pathname;
    if (location.pathname === path || (path !== '/' && location.pathname.startsWith(`${path}/`))) {
        link.classList.add('active');
    }
});
