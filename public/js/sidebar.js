// Sidebar Functionality
document.addEventListener('DOMContentLoaded', function() {
    // Add active class to current page
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('aside nav a');

    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPath || (currentPath.includes(href) && href !== '#')) {
            link.classList.add('sidebar-active');
        }
    });

    // Mobile menu toggle
    const mobileMenuButton = document.createElement('button');
    mobileMenuButton.classList.add('mobile-menu-button', 'fixed', 'top-4', 'left-4', 'z-50', 'bg-blue-800', 'text-white', 'p-2', 'rounded-md');
    mobileMenuButton.innerHTML = '<i class="fas fa-bars"></i>';
    document.body.appendChild(mobileMenuButton);

    const sidebar = document.querySelector('aside');
    sidebar.classList.add('sidebar-visible');

    let sidebarVisible = true;

    mobileMenuButton.addEventListener('click', function() {
        sidebarVisible = !sidebarVisible;
        if (sidebarVisible) {
            sidebar.classList.remove('sidebar-hidden');
            sidebar.classList.add('sidebar-visible');
        } else {
            sidebar.classList.remove('sidebar-visible');
            sidebar.classList.add('sidebar-hidden');
        }
    });

    // Hide sidebar by default on mobile
    function checkScreenSize() {
        if (window.innerWidth <= 768) {
            sidebarVisible = false;
            sidebar.classList.remove('sidebar-visible');
            sidebar.classList.add('sidebar-hidden');
        } else {
            sidebarVisible = true;
            sidebar.classList.remove('sidebar-hidden');
            sidebar.classList.add('sidebar-visible');
        }
    }

    // Check on page load
    checkScreenSize();

    // Check on resize
    window.addEventListener('resize', checkScreenSize);
});
