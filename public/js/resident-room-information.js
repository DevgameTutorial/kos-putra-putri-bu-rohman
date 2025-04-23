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

// Fungsi untuk membuka modal transaksi
function openTransactionModal(billId) {
    document.getElementById('transactionModal-' + billId).classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

// Fungsi untuk menutup modal transaksi
function closeTransactionModal(billId) {
    document.getElementById('transactionModal-' + billId).classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Fungsi untuk membuka modal bukti pembayaran
function openPaymentProofModal(proofUrl, date) {
    let fullUrl = '';
    if (proofUrl.startsWith('http://') || proofUrl.startsWith('https://')) {
        fullUrl = proofUrl;
    } else if (proofUrl.startsWith('/')) {
        fullUrl = proofUrl;
    } else {
        fullUrl = '/storage/' + proofUrl;
    }

    document.getElementById('paymentProofImage').src = fullUrl;
    document.getElementById('paymentProofTitle').textContent = 'Bukti Pembayaran - ' + date;
    document.getElementById('paymentProofModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

// Fungsi untuk menutup modal bukti pembayaran
function closePaymentProofModal() {
    document.getElementById('paymentProofModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Menutup modal saat mengklik di luar modal
document.getElementById('photoModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

// Menutup modal bukti pembayaran saat mengklik di luar modal
document.getElementById('paymentProofModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closePaymentProofModal();
    }
});

// Menutup semua modal transaksi saat mengklik di luar modal
document.querySelectorAll('[id^="transactionModal-"]').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            const billId = this.id.replace('transactionModal-', '');
            closeTransactionModal(billId);
        }
    });
});

// Menutup modal saat menekan tombol ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        // Cek dan tutup modal foto kamar
        if (!document.getElementById('photoModal').classList.contains('hidden')) {
            closeModal();
        }

        // Cek dan tutup modal bukti pembayaran
        if (!document.getElementById('paymentProofModal').classList.contains('hidden')) {
            closePaymentProofModal();
        }

        // Cek dan tutup modal transaksi
        document.querySelectorAll('[id^="transactionModal-"]').forEach(modal => {
            if (!modal.classList.contains('hidden')) {
                const billId = modal.id.replace('transactionModal-', '');
                closeTransactionModal(billId);
            }
        });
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