function openModal(imageUrl, title) {
    document.getElementById('modalImage').src = imageUrl;
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('photoModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden'; // Mencegah scroll pada halaman
}

function closeModal() {
    document.getElementById('photoModal').classList.add('hidden');
    document.body.style.overflow = 'auto'; // Mengembalikan scroll pada halaman
}

// Menutup modal saat mengklik di luar modal
document.getElementById('photoModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

// Menutup modal saat menekan tombol ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('photoModal').classList.contains('hidden')) {
        closeModal();
    }
});

// Hover effect untuk thumbnail
document.addEventListener('DOMContentLoaded', function() {
    const thumbnails = document.querySelectorAll('.relative.overflow-hidden.rounded-lg');

    thumbnails.forEach(thumbnail => {
        const icon = thumbnail.querySelector('.absolute div');

        thumbnail.addEventListener('mouseenter', function() {
            icon.classList.remove('opacity-0');
            icon.classList.add('opacity-100');
        });

        thumbnail.addEventListener('mouseleave', function() {
            icon.classList.remove('opacity-100');
            icon.classList.add('opacity-0');
        });
    });
});