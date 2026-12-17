document.querySelectorAll('.profile-menu').forEach((menu) => {
    menu.addEventListener('mouseenter', () => {
        menu.open = true;
    });

    menu.addEventListener('mouseleave', () => {
        menu.open = false;
    });
});
