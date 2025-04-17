// Resident Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Animasi card saat halaman dimuat
    const cards = document.querySelectorAll('.card-animate');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });

    // Toggle detail untuk keluhan
    const complaintDetails = document.querySelectorAll('.complaint-detail-toggle');
    complaintDetails.forEach(btn => {
        btn.addEventListener('click', function() {
            const detailSection = this.nextElementSibling;
            if (detailSection.classList.contains('hidden')) {
                detailSection.classList.remove('hidden');
                this.innerHTML = '<i class="fas fa-chevron-up mr-1"></i> Sembunyikan Detail';
            } else {
                detailSection.classList.add('hidden');
                this.innerHTML = '<i class="fas fa-chevron-down mr-1"></i> Lihat Detail';
            }
        });
    });

    // Fungsi tombol Bayar Sekarang
    const payNowBtn = document.querySelector('.pay-now-btn');
    if (payNowBtn) {
        payNowBtn.addEventListener('click', function() {
            alert('Fitur pembayaran akan segera tersedia!');
        });
    }

    // Fungsi tombol Ajukan Keluhan
    const addComplaintBtn = document.querySelector('.add-complaint-btn');
    if (addComplaintBtn) {
        addComplaintBtn.addEventListener('click', function() {
            const complaintModal = document.getElementById('complaint-modal');
            if (complaintModal) {
                complaintModal.classList.remove('hidden');
            } else {
                alert('Form pengajuan keluhan akan segera tersedia!');
            }
        });
    }

    // Tutup modal jika ada
    const closeModalBtn = document.querySelector('.close-modal-btn');
    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                modal.classList.add('hidden');
            }
        });
    }

    // Toggle notifikasi sebagai telah dibaca
    const notifications = document.querySelectorAll('.notification-item');
    notifications.forEach(notification => {
        notification.addEventListener('click', function() {
            this.classList.remove('bg-blue-50');
            this.classList.add('bg-gray-50');
        });
    });
});
