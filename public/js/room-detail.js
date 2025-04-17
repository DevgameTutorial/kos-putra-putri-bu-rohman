/**
 * Script untuk halaman detail kamar
 * Fitur: Galeri foto, zoom foto, dll.
 */

document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi galeri foto
    initPhotoGallery();
});

/**
 * Inisialisasi galeri foto dan fungsi terkait
 */
function initPhotoGallery() {
    const mainPhoto = document.getElementById('mainPhoto');
    const thumbnails = document.querySelectorAll('.thumbnail-item');

    if (!mainPhoto || thumbnails.length === 0) return;

    // Tambahkan event listener untuk tiap thumbnail
    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', function() {
            // Dapatkan index dari thumbnail
            const index = this.getAttribute('data-index');
            const photoUrl = this.querySelector('img').src;

            // Update foto utama dengan efek fadein
            updateMainPhoto(photoUrl);

            // Update thumbnail aktif
            updateActiveThumbnail(this);
        });
    });

    // Tambahkan event untuk zoom foto saat hover (opsional)
    if (mainPhoto) {
        mainPhoto.addEventListener('mousemove', function(e) {
            const zoomer = this;
            const x = (e.offsetX / zoomer.offsetWidth) * 100;
            const y = (e.offsetY / zoomer.offsetHeight) * 100;
            zoomer.style.transform = 'scale(1.1)';
            zoomer.style.transformOrigin = `${x}% ${y}%`;
        });

        mainPhoto.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    }
}

/**
 * Update foto utama dengan efek transisi
 */
function updateMainPhoto(photoUrl) {
    const mainPhoto = document.getElementById('mainPhoto');

    if (!mainPhoto) return;

    // Tambahkan class untuk transisi
    mainPhoto.classList.add('fade-in');

    // Ganti foto
    mainPhoto.src = photoUrl;

    // Hapus class setelah transisi selesai
    setTimeout(() => {
        mainPhoto.classList.remove('fade-in');
    }, 300);
}

/**
 * Update thumbnail aktif
 */
function updateActiveThumbnail(activeThumb) {
    // Reset semua thumbnail
    document.querySelectorAll('.thumbnail-item').forEach(thumb => {
        thumb.classList.remove('border-blue-500');
        thumb.classList.add('border-transparent');
    });

    // Set thumbnail aktif
    activeThumb.classList.remove('border-transparent');
    activeThumb.classList.add('border-blue-500');
}
