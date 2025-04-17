// Profile page functionality
document.addEventListener('DOMContentLoaded', function() {
    // Preview uploaded profile image
    const profilePictureInput = document.querySelector('input[name="profile_picture"]');
    if (profilePictureInput) {
        profilePictureInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const profilePhotoContainer = document.querySelector('.w-32.h-32.rounded-full');
                    if (profilePhotoContainer) {
                        // Clear existing content
                        profilePhotoContainer.innerHTML = '';

                        // Create and add image element
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = 'Foto Profil Preview';
                        img.className = 'w-full h-full object-cover';
                        profilePhotoContainer.appendChild(img);
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // Preview uploaded ID card image
    const idCardPhotoInput = document.querySelector('input[name="id_card_photo"]');
    if (idCardPhotoInput) {
        idCardPhotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    let previewContainer = idCardPhotoInput.closest('.mb-4').querySelector('div.my-2');

                    // Jika container tidak ada, buat baru
                    if (!previewContainer) {
                        previewContainer = document.createElement('div');
                        previewContainer.className = 'my-2';
                        idCardPhotoInput.parentElement.parentElement.insertBefore(previewContainer, idCardPhotoInput.parentElement);
                    } else {
                        // Jika sudah ada, kosongkan
                        previewContainer.innerHTML = '';
                    }

                    // Buat dan tambahkan elemen gambar
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = 'Foto KTP Preview';
                    img.className = 'h-16 object-cover rounded-md';
                    previewContainer.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // Preview uploaded family card image
    const familyCardPhotoInput = document.querySelector('input[name="family_card_photo"]');
    if (familyCardPhotoInput) {
        familyCardPhotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    let previewContainer = familyCardPhotoInput.closest('.mb-4').querySelector('div.my-2');

                    // Jika container tidak ada, buat baru
                    if (!previewContainer) {
                        previewContainer = document.createElement('div');
                        previewContainer.className = 'my-2';
                        familyCardPhotoInput.parentElement.parentElement.insertBefore(previewContainer, familyCardPhotoInput.parentElement);
                    } else {
                        // Jika sudah ada, kosongkan
                        previewContainer.innerHTML = '';
                    }

                    // Buat dan tambahkan elemen gambar
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = 'Foto KK Preview';
                    img.className = 'h-16 object-cover rounded-md';
                    previewContainer.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // Password validation
    const newPasswordInput = document.getElementById('new_password');
    const confirmPasswordInput = document.getElementById('new_password_confirmation');
    const submitButton = document.querySelector('button[type="submit"]');

    if (newPasswordInput && confirmPasswordInput) {
        const validatePasswords = function() {
            if (newPasswordInput.value && confirmPasswordInput.value) {
                if (newPasswordInput.value !== confirmPasswordInput.value) {
                    confirmPasswordInput.setCustomValidity('Password tidak cocok');
                } else {
                    confirmPasswordInput.setCustomValidity('');
                }
            } else {
                confirmPasswordInput.setCustomValidity('');
            }
        };

        newPasswordInput.addEventListener('change', validatePasswords);
        confirmPasswordInput.addEventListener('keyup', validatePasswords);
    }

    // Form validation
    const profileForm = document.querySelector('form');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            const requiredFields = document.querySelectorAll('input[required], select[required], textarea[required]');
            let hasError = false;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    hasError = true;
                    field.classList.add('border-red-500');
                } else {
                    field.classList.remove('border-red-500');
                }
            });

            if (hasError) {
                e.preventDefault();
                const firstErrorField = document.querySelector('.border-red-500');
                if (firstErrorField) {
                    firstErrorField.focus();
                }

                // Menampilkan pesan error
                const errorDiv = document.createElement('div');
                errorDiv.className = 'bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4';
                errorDiv.innerHTML = '<p>Harap isi semua kolom yang wajib diisi.</p>';

                const existingError = document.querySelector('.bg-red-100');
                if (existingError) {
                    existingError.remove();
                }

                profileForm.insertBefore(errorDiv, profileForm.firstChild);
            }
        });
    }

    // Setup modal gambar
    setupImageModal();
});

// Fungsi untuk membuka modal gambar - dibuat global agar bisa dipanggil dari atribut onclick pada HTML
window.openImageModal = function(imageUrl, title) {
    const modalImage = document.getElementById('modalImage');
    const imageModalTitle = document.getElementById('imageModalTitle');
    const imageModal = document.getElementById('imageModal');

    if (modalImage && imageModalTitle && imageModal) {
        modalImage.src = imageUrl;
        imageModalTitle.textContent = title;
        imageModal.classList.remove('hidden');
        imageModal.classList.add('flex');
        document.body.style.overflow = 'hidden'; // Mencegah scrolling pada body
    }
};

// Fungsi untuk menutup modal gambar - dibuat global agar bisa dipanggil dari atribut onclick pada HTML
window.closeImageModal = function() {
    const imageModal = document.getElementById('imageModal');

    if (imageModal) {
        imageModal.classList.remove('flex');
        imageModal.classList.add('hidden');
        document.body.style.overflow = ''; // Mengembalikan scrolling pada body
    }
};

// Setup event listener untuk modal gambar
function setupImageModal() {
    const imageModal = document.getElementById('imageModal');

    if (imageModal) {
        // Event listener untuk menutup modal dengan tombol Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                window.closeImageModal();
            }
        });

        // Event listener untuk menutup modal dengan klik di luar gambar
        imageModal.addEventListener('click', function(event) {
            if (event.target === this) {
                window.closeImageModal();
            }
        });
    }
}
