// Script untuk halaman billing-manage.js
document.addEventListener('DOMContentLoaded', function() {
    // Modal detail tagihan
    const detailModal = document.getElementById('detailModal');
    const editForm = document.getElementById('editForm');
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
        if (!editPaidInput) return;

        const paidAmount = parseInt(editPaidInput.value) || 0;

        // Tidak boleh negatif
        if (paidAmount < 0) {
            editPaidInput.value = 0;
        }
    }

    // Fungsi untuk membuka modal detail
    window.openDetailModal = function(billId, totalAmount, paidAmount, status) {
        if (!detailModal || !editForm) return;

        // Set action form
        editForm.action = '/admin/billing/' + billId + '/update';

        // Set nilai untuk tampilan detail
        const detailMonth = document.getElementById('detail_month');
        const detailTotal = document.getElementById('detail_total_amount');
        const detailPaid = document.getElementById('detail_paid_amount');
        const detailRemaining = document.getElementById('detail_remaining');
        const detailStatus = document.getElementById('detail_status');

        // Format tanggal bulan ini sebagai placeholder
        const today = new Date();
        const options = { month: 'long', year: 'numeric' };

        if (detailMonth) detailMonth.textContent = today.toLocaleDateString('id-ID', options);
        if (detailTotal) detailTotal.textContent = formatRupiah(totalAmount);
        if (detailPaid) detailPaid.textContent = formatRupiah(paidAmount);
        if (detailRemaining) detailRemaining.textContent = formatRupiah(Math.max(0, totalAmount - paidAmount));

        const transactionInfo = document.getElementById('transaction_info');
        const paymentForm = document.getElementById('payment_form');

        // Set status dan tampilan berdasarkan status
        if (status === 'lunas') {
            if (detailStatus) {
                detailStatus.innerHTML = '<span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Lunas</span>';
            }

            // Ambil data transaksi jika lunas
            fetch('/admin/billing/' + billId + '/transaction-info')
                .then(response => response.json())
                .then(data => {
                    if (data.transaction) {
                        document.getElementById('detail_order_id').textContent = data.transaction.order_id || '-';
                        document.getElementById('detail_payment_method').textContent = data.transaction.payment_method || '-';
                        document.getElementById('detail_paid_at').textContent = data.transaction.paid_at || '-';
                    }
                })
                .catch(error => {
                    console.error('Error fetching transaction info:', error);
                });

            // Tampilkan info transaksi, sembunyikan form pembayaran
            if (transactionInfo) transactionInfo.style.display = 'block';
            if (paymentForm) paymentForm.style.display = 'none';
        } else {
            if (detailStatus) {
                detailStatus.innerHTML = '<span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">Belum Lunas</span>';
            }

            // Sembunyikan info transaksi, tampilkan form pembayaran
            if (transactionInfo) transactionInfo.style.display = 'none';
            if (paymentForm) paymentForm.style.display = 'block';

            // Set nilai input pembayaran
            if (editPaidInput) editPaidInput.value = paidAmount;
        }

        // Tampilkan modal
        detailModal.classList.remove('hidden');
        detailModal.classList.add('flex');
    }

    // Fungsi untuk menutup modal detail
    window.closeDetailModal = function() {
        if (!detailModal) return;

        detailModal.classList.remove('flex');
        detailModal.classList.add('hidden');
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

    // Fungsi utilitas untuk format Rupiah
    function formatRupiah(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }
});
