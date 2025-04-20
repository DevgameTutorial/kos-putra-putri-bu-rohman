document.addEventListener('DOMContentLoaded', function() {
    // Modal Transaction Detail
    const transactionModal = document.getElementById('transactionModal');
    const closeModal = document.getElementById('closeModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const detailButtons = document.querySelectorAll('.view-detail');

    // Modal Pembayaran
    const paymentModal = document.getElementById('paymentModal');
    const paymentBtn = document.getElementById('paymentBtn');
    const closePaymentModal = document.getElementById('closePaymentModal');
    const cancelPayment = document.getElementById('cancelPayment');

    // File Upload Preview
    const paymentProofInput = document.getElementById('payment_proof');

    // Detail Transaksi Modal
    if (detailButtons.length > 0) {
        detailButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const date = this.dataset.date;
                const amount = this.dataset.amount;
                const status = this.dataset.status;
                const proof = this.dataset.proof;
                const notes = this.dataset.notes;

                // Populate modal with data
                document.getElementById('modalDate').textContent = date;
                document.getElementById('modalAmount').textContent = 'Rp ' + amount;

                // Set status with appropriate styling
                const statusElement = document.getElementById('modalStatus');
                statusElement.textContent = status.charAt(0).toUpperCase() + status.slice(1);

                if (status === 'disetujui') {
                    statusElement.className = 'font-medium text-green-600';
                } else if (status === 'ditolak') {
                    statusElement.className = 'font-medium text-red-600';
                } else {
                    statusElement.className = 'font-medium text-yellow-600';
                }

                document.getElementById('modalNotes').textContent = notes;
                document.getElementById('modalProof').src = proof;

                // Show modal
                transactionModal.classList.remove('hidden');
            });
        });
    }

    // Close Detail Modal
    if (closeModal) {
        closeModal.addEventListener('click', function() {
            transactionModal.classList.add('hidden');
        });
    }

    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', function() {
            transactionModal.classList.add('hidden');
        });
    }

    // Pembayaran Modal Open
    if (paymentBtn) {
        paymentBtn.addEventListener('click', function() {
            paymentModal.classList.remove('hidden');
        });
    }

    // Close Pembayaran Modal
    if (closePaymentModal) {
        closePaymentModal.addEventListener('click', function() {
            paymentModal.classList.add('hidden');
        });
    }

    if (cancelPayment) {
        cancelPayment.addEventListener('click', function() {
            paymentModal.classList.add('hidden');
        });
    }

    // File Upload Preview (if needed)
    if (paymentProofInput) {
        paymentProofInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Validate file type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                if (!validTypes.includes(file.type)) {
                    alert('Hanya file JPG, JPEG, atau PNG yang diperbolehkan');
                    this.value = '';
                    return;
                }

                // Validate file size (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file tidak boleh lebih dari 5MB');
                    this.value = '';
                    return;
                }
            }
        });
    }

    // Close modals when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === transactionModal) {
            transactionModal.classList.add('hidden');
        }
        if (event.target === paymentModal) {
            paymentModal.classList.add('hidden');
        }
    });

    // Form validation
    const paymentForm = document.getElementById('paymentForm');
    if (paymentForm) {
        paymentForm.addEventListener('submit', function(event) {
            const amountInput = document.getElementById('amount');
            if (amountInput && amountInput.value <= 0) {
                event.preventDefault();
                alert('Jumlah pembayaran harus lebih dari 0');
            }
        });
    }
});
