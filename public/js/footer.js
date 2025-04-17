// JavaScript untuk Footer Kos Putra Putri Bu Rohman

document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk menampilkan tahun berjalan pada copyright
    const updateCopyright = () => {
        const currentYear = new Date().getFullYear();
        const copyrightElement = document.getElementById('footer-copyright-year');

        if (copyrightElement) {
            copyrightElement.textContent = currentYear;
        }
    };

    // Fungsi untuk efek hover pada ikon sosial media
    const setupSocialIcons = () => {
        const socialIcons = document.querySelectorAll('.footer-icon');

        socialIcons.forEach(icon => {
            icon.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px)';
            });

            icon.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    };

    // Panggil fungsi-fungsi
    updateCopyright();
    setupSocialIcons();

    // Fungsi untuk animasi scroll to top
    const setupScrollToTop = () => {
        const scrollTopButton = document.getElementById('scroll-to-top');

        if (scrollTopButton) {
            // Tampilkan tombol saat scroll lebih dari 300px
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    scrollTopButton.classList.remove('hidden');
                    scrollTopButton.classList.add('flex');
                } else {
                    scrollTopButton.classList.remove('flex');
                    scrollTopButton.classList.add('hidden');
                }
            });

            // Scroll ke atas saat tombol diklik
            scrollTopButton.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    };

    // Panggil fungsi scroll to top
    setupScrollToTop();
});