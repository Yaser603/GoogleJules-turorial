// This file can be used for any custom JavaScript for the admin panel.

document.addEventListener('DOMContentLoaded', function() {
    console.log('Admin panel JS loaded.');

    // Example: Add an active class to the current sidebar link based on URL
    const currentUrl = window.location.href;
    const sidebarLinks = document.querySelectorAll('#sidebarMenu .nav-link');

    sidebarLinks.forEach(link => {
        if (link.href === currentUrl) {
            link.classList.add('active');
        } else {
            link.classList.remove('active'); // Ensure only one is active
        }
    });
});
