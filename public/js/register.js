document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const fullnameInput = document.getElementById('fullname');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone_number');
    const passwordInput = document.getElementById('password');
    const passwordConfirmInput = document.getElementById('password_confirmation');

    // Validasi form saat submit
    form.addEventListener('submit', function(event) {
        let isValid = true;
        let errorMessages = [];

        // Validasi nama (tidak boleh kosong dan minimal 3 karakter)
        if (fullnameInput.value.trim().length < 3) {
            errorMessages.push('Nama harus minimal 3 karakter');
            isValid = false;
        }

        // Validasi email (format email yang valid)
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(emailInput.value.trim())) {
            errorMessages.push('Email tidak valid');
            isValid = false;
        }

        // Validasi nomor telepon (hanya angka, minimal 10 karakter)
        const phoneRegex = /^[0-9]{10,15}$/;
        if (!phoneRegex.test(phoneInput.value.trim())) {
            errorMessages.push('Nomor telepon harus berisi 10-15 digit angka');
            isValid = false;
        }

        // Validasi password (minimal 8 karakter)
        if (passwordInput.value.length < 8) {
            errorMessages.push('Password harus minimal 8 karakter');
            isValid = false;
        }

        // Validasi konfirmasi password (harus sama dengan password)
        if (passwordInput.value !== passwordConfirmInput.value) {
            errorMessages.push('Password tidak sama');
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

    // Real-time password strength indicator
    passwordInput.addEventListener('input', function() {
        const strength = calculatePasswordStrength(this.value);
        updatePasswordStrengthIndicator(strength);
    });

    function calculatePasswordStrength(password) {
        let strength = 0;

        if (password.length >= 8) strength += 1;
        if (password.match(/[A-Z]/)) strength += 1;
        if (password.match(/[0-9]/)) strength += 1;
        if (password.match(/[^A-Za-z0-9]/)) strength += 1;

        return strength;
    }

    function updatePasswordStrengthIndicator(strength) {
        const parentDiv = passwordInput.parentElement.parentElement;
        let strengthDiv = parentDiv.querySelector('.password-strength');

        if (!strengthDiv) {
            strengthDiv = document.createElement('div');
            strengthDiv.className = 'password-strength flex mt-1';
            parentDiv.appendChild(strengthDiv);

            for (let i = 0; i < 4; i++) {
                const bar = document.createElement('div');
                bar.className = 'strength-bar h-1 flex-1 mr-1 rounded-full bg-gray-200';
                strengthDiv.appendChild(bar);
            }
        }

        const bars = strengthDiv.querySelectorAll('.strength-bar');
        const strengthLabels = ['Lemah', 'Sedang', 'Kuat', 'Sangat Kuat'];
        const strengthColors = ['bg-red-500', 'bg-yellow-500', 'bg-blue-500', 'bg-green-500'];

        bars.forEach((bar, index) => {
            bar.className = 'strength-bar h-1 flex-1 mr-1 rounded-full';

            if (index < strength) {
                bar.classList.add(strengthColors[strength - 1]);
            } else {
                bar.classList.add('bg-gray-200');
            }
        });

        let strengthLabel = parentDiv.querySelector('.password-strength-label');

        if (!strengthLabel && strength > 0) {
            strengthLabel = document.createElement('div');
            strengthLabel.className = 'password-strength-label text-xs mt-1';
            parentDiv.appendChild(strengthLabel);
        }

        if (strengthLabel && strength > 0) {
            strengthLabel.textContent = 'Kekuatan Password: ' + strengthLabels[strength - 1];
            strengthLabel.className = 'password-strength-label text-xs mt-1 text-' + strengthColors[strength - 1].replace('bg-', '');
        }
    }
});
