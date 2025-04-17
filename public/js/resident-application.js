// Resident Application JS

document.addEventListener('DOMContentLoaded', function() {
    // Setup preview untuk bukti percakapan
    for (let i = 1; i <= 5; i++) {
        setupSinglePhotoPreview('conversation_proof_' + i, 'conversationPreview' + i);
    }

    // Setup preview untuk bukti pembayaran
    for (let i = 1; i <= 5; i++) {
        setupSinglePhotoPreview('payment_proof_' + i, 'paymentPreview' + i);
    }

    // Room selection handling
    const roomRadios = document.querySelectorAll('.room-radio');

    roomRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                // Add active styling to selected card
                document.querySelectorAll('.room-card').forEach(card => {
                    card.classList.remove('border-blue-500', 'bg-blue-50');
                });

                this.nextElementSibling.classList.add('border-blue-500', 'bg-blue-50');
            }
        });
    });

    // Payment method selection handling
    const paymentRadios = document.querySelectorAll('.payment-radio');

    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                // Add active styling to selected card
                document.querySelectorAll('.payment-card').forEach(card => {
                    card.classList.remove('border-blue-500', 'bg-blue-50');
                });

                this.nextElementSibling.classList.add('border-blue-500', 'bg-blue-50');
            }
        });
    });

    // Form validation
    const form = document.querySelector('form#residentApplicationForm');

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent default form submission

            let hasError = false;
            // Clear all previous errors
            document.querySelectorAll('.error-message').forEach(errorDiv => {
                errorDiv.remove();
            });

            // Validate room number
            const roomNumberChecked = document.querySelector('input[name="room_number"]:checked');
            if (!roomNumberChecked) {
                showError(document.querySelector('.room-selection-card'), 'Silahkan pilih kamar terlebih dahulu.');
                hasError = true;
            }

            // Validate payment method
            const paymentMethodChecked = document.querySelector('input[name="payment_method"]:checked');
            if (!paymentMethodChecked) {
                showError(document.querySelector('.payment-selection-card'), 'Silahkan pilih metode pembayaran terlebih dahulu.');
                hasError = true;
            }

            // Validate at least one file is uploaded for conversation_proof
            let hasConversationProof = false;
            document.querySelectorAll('input[name="conversation_proof[]"]').forEach(input => {
                if (input.files && input.files.length > 0) {
                    hasConversationProof = true;
                }
            });

            if (!hasConversationProof) {
                showError(document.querySelector('input[name="conversation_proof[]"]').closest('.grid'), 'Setidaknya satu bukti percakapan harus diunggah.');
                hasError = true;
            }

            // Validate at least one file is uploaded for payment_proof
            let hasPaymentProof = false;
            document.querySelectorAll('input[name="payment_proof[]"]').forEach(input => {
                if (input.files && input.files.length > 0) {
                    hasPaymentProof = true;
                }
            });

            if (!hasPaymentProof) {
                showError(document.querySelector('input[name="payment_proof[]"]').closest('.grid'), 'Setidaknya satu bukti pembayaran harus diunggah.');
                hasError = true;
            }

            // Validasi ukuran dan format file
            const validateFiles = (inputName, errorMessage) => {
                const files = document.querySelectorAll(`input[name="${inputName}[]"]`);
                let isValid = true;

                files.forEach(input => {
                    if (input.files && input.files.length > 0) {
                        const file = input.files[0];
                        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
                        const maxSize = 5 * 1024 * 1024; // 5MB

                        if (!allowedTypes.includes(file.type)) {
                            showError(input.closest('.grid'), 'File harus berformat JPG, PNG, atau PDF.');
                            isValid = false;
                        }

                        if (file.size > maxSize) {
                            showError(input.closest('.grid'), 'Ukuran file maksimal 5MB.');
                            isValid = false;
                        }
                    }
                });

                return isValid;
            };

            if (!validateFiles('conversation_proof', 'Bukti percakapan')) {
                hasError = true;
            }

            if (!validateFiles('payment_proof', 'Bukti pembayaran')) {
                hasError = true;
            }

            if (hasError) {
                // Scroll to first error
                const firstError = document.querySelector('.error-message');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            } else {
                // Tampilkan loading overlay
                const loadingOverlay = document.getElementById('loadingOverlay');
                if (loadingOverlay) {
                    loadingOverlay.classList.remove('hidden');
                }

                // Tampilkan loading spinner pada tombol submit
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                }

                // Submit form
                form.submit();
            }
        });
    }

    // Helper functions for form validation
    function showError(input, message) {
        // Remove existing error message first
        clearError(input);

        // Create error message element
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message text-red-500 text-sm mt-1';
        errorDiv.textContent = message;

        // Insert after input's parent div
        const parentDiv = input.closest('div');
        parentDiv.insertAdjacentElement('afterend', errorDiv);

        // Highlight input
        input.classList.add('border-red-500');
    }

    function clearError(input) {
        const parentDiv = input.closest('div');
        const errorDiv = parentDiv.nextElementSibling;

        if (errorDiv && errorDiv.classList.contains('error-message')) {
            errorDiv.remove();
        }

        input.classList.remove('border-red-500');
    }

    /**
     * Setup preview untuk satu input file foto
     */
    function setupSinglePhotoPreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const previewContainer = document.getElementById(previewId);

        if (!input || !previewContainer) return;

        input.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];

                // Validasi tipe file
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
                if (!allowedTypes.includes(file.type)) {
                    alert('File harus berformat JPG, PNG, atau PDF');
                    this.value = '';
                    return;
                }

                // Validasi ukuran file (maksimal 5MB)
                const maxSize = 5 * 1024 * 1024; // 5MB
                if (file.size > maxSize) {
                    alert('Ukuran file maksimal 5MB');
                    this.value = '';
                    return;
                }

                // Validasi tipe file
                if (file.type.startsWith('image/')) {
                    // Preview untuk gambar
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = previewContainer.querySelector('img');
                        img.src = e.target.result;
                        previewContainer.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                } else if (file.type === 'application/pdf') {
                    // Tampilkan ikon PDF karena tidak bisa di-preview langsung
                    const img = previewContainer.querySelector('img');
                    img.src = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M9 15h6"></path><path d="M9 11h6"></path></svg>';
                    img.style.filter = 'invert(12%) sepia(100%) saturate(7470%) hue-rotate(357deg) brightness(106%) contrast(114%)';
                    img.style.padding = '10px';
                    img.style.backgroundColor = '#f9f9f9';
                    previewContainer.classList.remove('hidden');
                }

                // Tampilkan nama file pendek jika terlalu panjang
                const fileName = file.name;
                if (fileName.length > 20) {
                    const shortName = fileName.substring(0, 10) + '...' + fileName.substring(fileName.length - 7);
                    const fileInfo = document.createElement('p');
                    fileInfo.className = 'text-xs text-gray-500 mt-1';
                    fileInfo.textContent = shortName;

                    const existingInfo = previewContainer.querySelector('p');
                    if (existingInfo) {
                        previewContainer.removeChild(existingInfo);
                    }
                    previewContainer.appendChild(fileInfo);
                }
            }
        });
    }

    /**
     * Reset file input dan sembunyikan preview
     */
    window.resetFileInput = function(inputId, previewId) {
        const input = document.getElementById(inputId);
        const previewContainer = document.getElementById(previewId);

        if (input) {
            input.value = '';
        }

        if (previewContainer) {
            previewContainer.classList.add('hidden');
            const img = previewContainer.querySelector('img');
            if (img) {
                img.src = '#';
                img.style = '';
            }

            const fileInfo = previewContainer.querySelector('p');
            if (fileInfo) {
                previewContainer.removeChild(fileInfo);
            }
        }
    };
});