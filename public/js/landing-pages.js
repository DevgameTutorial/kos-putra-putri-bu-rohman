// JavaScript for Kos Putra Putri Bu Rohman Landing Page

document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Close mobile menu when clicking a menu item
    const mobileMenuItems = mobileMenu ? mobileMenu.querySelectorAll('a') : [];
    mobileMenuItems.forEach(item => {
        item.addEventListener('click', function() {
            mobileMenu.classList.add('hidden');
        });
    });

    // Navbar scroll effect
    const header = document.querySelector('header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();

            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                const headerHeight = header.offsetHeight;
                const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset;

                window.scrollTo({
                    top: targetPosition - headerHeight,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Contact form handling
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form input values
            const name = document.getElementById('name').value;
            const phone = document.getElementById('phone').value;
            const message = document.getElementById('message').value;

            // Basic validation
            if (!name || !phone || !message) {
                alert('Mohon isi semua kolom form');
                return;
            }

            // Here you would typically send the form data to a server
            // For now, let's just show a success message
            alert('Terima kasih! Pesan Anda telah dikirim. Kami akan segera menghubungi Anda.');

            // Reset form
            contactForm.reset();
        });
    }

    // Add animation classes to elements when they come into view
    const animateOnScrollElements = document.querySelectorAll('.facility-card, .testimonial-card');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.2
    });

    animateOnScrollElements.forEach(element => {
        observer.observe(element);
    });

    // Room availability hover effect
    const roomCards = document.querySelectorAll('#kamar .bg-white');
    roomCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.classList.add('shadow-md');
            this.style.transform = 'translateY(-5px)';
        });

        card.addEventListener('mouseleave', function() {
            this.classList.remove('shadow-md');
            this.style.transform = 'translateY(0)';
        });
    });

    // Add hover effect to detail buttons
    const detailButtons = document.querySelectorAll('#kamar .bg-white a');
    detailButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.classList.remove('bg-blue-100');
            this.classList.add('bg-blue-900');
            this.classList.remove('text-blue-700');
            this.classList.add('text-white');
        });

        button.addEventListener('mouseleave', function() {
            this.classList.add('bg-blue-100');
            this.classList.remove('bg-blue-900');
            this.classList.add('text-blue-700');
            this.classList.remove('text-white');
        });
    });

    // Add hover effect to facility tags
    const facilityTags = document.querySelectorAll('.bg-blue-50');
    facilityTags.forEach(tag => {
        tag.addEventListener('mouseenter', function() {
            this.classList.remove('bg-blue-50');
            this.classList.add('bg-blue-600');
            this.classList.remove('text-blue-600');
            this.classList.add('text-white');
        });

        tag.addEventListener('mouseleave', function() {
            this.classList.add('bg-blue-50');
            this.classList.remove('bg-blue-600');
            this.classList.add('text-blue-600');
            this.classList.remove('text-white');
        });
    });

    // Initialize the animation for facility icons
    const facilityIcons = document.querySelectorAll('.text-blue-700 svg');
    facilityIcons.forEach(icon => {
        icon.classList.add('facility-icon');
    });

    // Add classes to availability tags for animation
    const availabilityTags = document.querySelectorAll('.bg-green-100, .bg-red-100');
    availabilityTags.forEach(tag => {
        tag.classList.add('availability-tag');
    });
});
