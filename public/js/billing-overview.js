document.addEventListener('DOMContentLoaded', function() {
    // Modal Transaction Detail
    const transactionModal = document.getElementById('transactionModal');
    const closeModal = document.getElementById('closeModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const detailButtons = document.querySelectorAll('.view-detail');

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
                const orderId = this.dataset.orderId;
                const method = this.dataset.method;
                const period = this.dataset.period;

                // Populate modal with data
                document.getElementById('modalDate').textContent = date;
                document.getElementById('modalAmount').textContent = 'Rp ' + amount;
                document.getElementById('modalOrderId').textContent = orderId || '-';
                document.getElementById('modalMethod').textContent = method || 'Manual';
                document.getElementById('modalPeriod').textContent = period;

                // Set status with appropriate styling
                const statusElement = document.getElementById('modalStatus');
                statusElement.textContent = status.charAt(0).toUpperCase() + status.slice(1);

                if (status === 'disetujui') {
                    statusElement.className = 'font-medium text-green-700 bg-green-50 p-1.5 rounded text-xs border border-green-200';
                } else if (status === 'ditolak') {
                    statusElement.className = 'font-medium text-red-700 bg-red-50 p-1.5 rounded text-xs border border-red-200';
                } else {
                    statusElement.className = 'font-medium text-yellow-700 bg-yellow-50 p-1.5 rounded text-xs border border-yellow-200';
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

    // Close modals when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === transactionModal) {
            transactionModal.classList.add('hidden');
        }
    });

    // Format number to rupiah
    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(number);
    }
});
