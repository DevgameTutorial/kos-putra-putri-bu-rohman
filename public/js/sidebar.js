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

    // Inisialisasi elemen yang dibutuhkan
    const sidebar = document.querySelector('aside');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const mainContent = document.getElementById('main-content');

    // Mobile menu toggle
    const mobileMenuButton = document.createElement('button');
    mobileMenuButton.classList.add('mobile-menu-button', 'fixed', 'top-4', 'left-4', 'z-50', 'bg-blue-800', 'text-white', 'p-2', 'rounded-md', 'shadow-lg');
    mobileMenuButton.innerHTML = '<i class="fas fa-bars"></i>';
    document.body.appendChild(mobileMenuButton);

    let sidebarVisible = true;

    // Fungsi untuk menampilkan sidebar
    function showSidebar() {
        sidebar.classList.remove('sidebar-hidden');
        sidebar.classList.add('sidebar-visible');
        if (window.innerWidth <= 768) {
            sidebarOverlay.classList.remove('hidden');
        }
        sidebarVisible = true;
    }

    // Fungsi untuk menyembunyikan sidebar
    function hideSidebar() {
        sidebar.classList.remove('sidebar-visible');
        sidebar.classList.add('sidebar-hidden');
        sidebarOverlay.classList.add('hidden');
        sidebarVisible = false;
    }

    // Toggle sidebar saat tombol menu diklik
    mobileMenuButton.addEventListener('click', function() {
        if (sidebarVisible) {
            hideSidebar();
        } else {
            showSidebar();
        }
    });

    // Sembunyikan sidebar saat overlay diklik
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', hideSidebar);
    }

    // Cek ukuran layar dan sesuaikan tampilan
    function checkScreenSize() {
        if (window.innerWidth <= 768) {
            hideSidebar();
            if (mainContent) {
                mainContent.classList.remove('ml-80');
            }
        } else {
            showSidebar();
            if (sidebarOverlay) {
                sidebarOverlay.classList.add('hidden');
            }
            if (mainContent) {
                mainContent.classList.add('ml-80');
            }
        }
    }

    // Cek pada saat halaman dimuat
    checkScreenSize();

    // Cek pada saat resize
    window.addEventListener('resize', checkScreenSize);
});
