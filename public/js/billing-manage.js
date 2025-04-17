// Script untuk halaman billing-manage.js
document.addEventListener('DOMContentLoaded', function() {
    // Modal edit tagihan
    const editModal = document.getElementById('editModal');
    const editForm = document.getElementById('editForm');
    const editTotalInput = document.getElementById('edit_total_amount');
    const editPaidInput = document.getElementById('edit_paid_amount');

    // Modal konfirmasi hapus
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');

    // Format input tagihan saat diketik
    if (editPaidInput) {
        editPaidInput.addEventListener('input', function() {
            validatePaymentAmount();
        });
    }

    // Fungsi untuk memvalidasi jumlah pembayaran
    function validatePaymentAmount() {
        if (!editPaidInput || !editTotalInput) return;

        const totalAmount = parseInt(editTotalInput.value) || 0;
        const paidAmount = parseInt(editPaidInput.value) || 0;

        // Tidak boleh negatif
        if (paidAmount < 0) {
            editPaidInput.value = 0;
        }

        // Tampilkan peringatan jika melebihi total
        if (paidAmount > totalAmount) {
            editPaidInput.classList.add('border-yellow-500');

            // Tambahkan pesan peringatan jika belum ada
            if (!document.getElementById('payment-warning')) {
                const warningMsg = document.createElement('p');
                warningMsg.id = 'payment-warning';
                warningMsg.className = 'text-yellow-600 text-sm mt-1';
                warningMsg.textContent = 'Pembayaran melebihi total tagihan';
                editPaidInput.parentNode.appendChild(warningMsg);
            }
        } else {
            // Hapus peringatan jika ada
            editPaidInput.classList.remove('border-yellow-500');
            const warningMsg = document.getElementById('payment-warning');
            if (warningMsg) {
                warningMsg.remove();
            }
        }
    }

    // Fungsi untuk membuka modal edit
    window.openEditModal = function(billId, totalAmount, paidAmount) {
        if (!editModal || !editForm) return;

        // Set action form
        editForm.action = '/admin/billing/' + billId + '/update';

        // Set nilai input
        if (editTotalInput) editTotalInput.value = totalAmount;
        if (editPaidInput) editPaidInput.value = paidAmount;

        // Tampilkan modal
        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
    }

    // Fungsi untuk menutup modal edit
    window.closeEditModal = function() {
        if (!editModal) return;

        editModal.classList.remove('flex');
        editModal.classList.add('hidden');
    }

    // Fungsi untuk membuka modal konfirmasi hapus
    window.confirmDelete = function(billId) {
        if (!deleteModal || !deleteForm) return;

        // Set action form
        deleteForm.action = '/admin/billing/' + billId + '/delete';

        // Tampilkan modal
        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
    }

    // Fungsi untuk menutup modal konfirmasi hapus
    window.closeDeleteModal = function() {
        if (!deleteModal) return;

        deleteModal.classList.remove('flex');
        deleteModal.classList.add('hidden');
    }

    // Format input tanggal otomatis ke bulan-tahun
    const billingMonthInput = document.getElementById('billing_month');
    if (billingMonthInput) {
        // Set nilai default ke bulan ini
        const today = new Date();
        const year = today.getFullYear();
        const month = (today.getMonth() + 1).toString().padStart(2, '0');
        billingMonthInput.value = `${year}-${month}`;
    }
});
