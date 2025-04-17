document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');

    // Validasi form saat submit
    form.addEventListener('submit', function(event) {
        let isValid = true;
        let errorMessages = [];

        // Validasi email (format email yang valid)
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(emailInput.value.trim())) {
            errorMessages.push('Email tidak valid');
            isValid = false;
        }

        // Validasi password (tidak boleh kosong)
        if (passwordInput.value.length < 1) {
            errorMessages.push('Password tidak boleh kosong');
            isValid = false;
        }

        if (!isValid) {
            event.preventDefault();
            // Tampilkan error dengan SweetAlert
            Swal.fire({
                title: 'Validasi Gagal',
                html: errorMessages.join('<br>'),
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            });
        }
    });

    // Fungsi untuk menampilkan pesan error
    function showError(input, message) {
        const parentDiv = input.parentElement.parentElement;
        let errorDiv = parentDiv.querySelector('.error-message');

        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-message text-red-500 text-sm mt-1';
            parentDiv.appendChild(errorDiv);
        }

        errorDiv.textContent = message;
        input.classList.add('border-red-500');
        input.classList.remove('border-gray-300', 'focus:border-blue-500');
    }

    // Fungsi untuk menghapus pesan error
    function clearError(input) {
        const parentDiv = input.parentElement.parentElement;
        const errorDiv = parentDiv.querySelector('.error-message');

        if (errorDiv) {
            errorDiv.remove();
        }

        input.classList.remove('border-red-500');
        input.classList.add('border-gray-300', 'focus:border-blue-500');
    }
});