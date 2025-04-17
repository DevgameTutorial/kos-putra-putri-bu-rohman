// room-management.js

document.addEventListener('DOMContentLoaded', function() {
    // Fungsi pencarian realtime pada grid kamar
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            filterRooms(searchText);
        });
    }

    // Fungsi filter status kamar
    const filterStatus = document.getElementById('filterStatus');
    if (filterStatus) {
        filterStatus.addEventListener('change', function() {
            applyFilters();
        });
    }

    // Fungsi filter tipe kamar
    const filterType = document.getElementById('filterType');
    if (filterType) {
        filterType.addEventListener('change', function() {
            applyFilters();
        });
    }

    // Fungsi untuk menangani tombol hapus
    const deleteButtons = document.querySelectorAll('.delete-room');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const roomId = this.getAttribute('data-id');
            showDeleteModal(roomId);
        });
    });

    // Tombol batal di modal hapus
    const cancelDelete = document.getElementById('cancelDelete');
    if (cancelDelete) {
        cancelDelete.addEventListener('click', function() {
            hideDeleteModal();
        });
    }

    // Tombol konfirmasi hapus di modal
    const confirmDelete = document.getElementById('confirmDelete');
    if (confirmDelete) {
        confirmDelete.addEventListener('click', function() {
            const roomId = this.getAttribute('data-room-id');
            deleteRoom(roomId);
        });
    }

    // Auto-hide flash messages setelah 5 detik
    const flashSuccess = document.getElementById('flash-success');
    const flashError = document.getElementById('flash-error');

    if (flashSuccess) {
        setTimeout(() => {
            flashSuccess.style.display = 'none';
        }, 5000);
    }

    if (flashError) {
        setTimeout(() => {
            flashError.style.display = 'none';
        }, 5000);
    }
});

// Fungsi untuk menampilkan modal konfirmasi hapus
function showDeleteModal(roomId) {
    const modal = document.getElementById('deleteModal');
    const confirmButton = document.getElementById('confirmDelete');

    if (modal && confirmButton) {
        // Set room ID pada tombol konfirmasi
        confirmButton.setAttribute('data-room-id', roomId);

        // Tampilkan modal
        modal.classList.remove('hidden');
        modal.classList.add('modal-active');

        // Tambahkan event listener untuk menutup modal jika mengklik area luar modal
        setTimeout(() => {
            document.addEventListener('click', closeModalOnOutsideClick);
        }, 100);
    }
}

// Fungsi untuk menyembunyikan modal konfirmasi hapus
function hideDeleteModal() {
    const modal = document.getElementById('deleteModal');

    if (modal) {
        modal.classList.remove('modal-active');
        modal.classList.add('hidden');

        // Hapus event listener
        document.removeEventListener('click', closeModalOnOutsideClick);
    }
}

// Fungsi untuk menutup modal ketika mengklik di luar modal
function closeModalOnOutsideClick(event) {
    const modal = document.getElementById('deleteModal');
    const modalContent = modal.querySelector('.bg-white');

    if (modal && modalContent && !modalContent.contains(event.target) && modal.contains(event.target)) {
        hideDeleteModal();
    }
}

// Fungsi untuk mengirim permintaan hapus ke server
function deleteRoom(roomId) {
    // Menggunakan fetch API untuk mengirim permintaan DELETE
    fetch(`/admin/rooms/${roomId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        if (response.ok) {
            return response.json();
        }
        throw new Error('Gagal menghapus kamar');
    })
    .then(data => {
        // Sembunyikan modal
        hideDeleteModal();

        // Refresh halaman atau hapus card dari grid
        if (data.success) {
            // Hapus card dari grid tanpa refresh halaman
            const card = document.querySelector(`.delete-room[data-id="${roomId}"]`).closest('.room-card');
            if (card) {
                card.classList.add('fade-out');
                setTimeout(() => {
                    card.remove();
                    // Cek apakah semua kamar sudah dihapus
                    checkEmptyGrid();
                }, 300);
            }

            // Tampilkan pesan sukses
            showNotification('Kamar berhasil dihapus', 'success');
        } else {
            showNotification('Gagal menghapus kamar: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        hideDeleteModal();
        showNotification('Terjadi kesalahan saat menghapus kamar', 'error');
    });
}

// Fungsi untuk menampilkan notifikasi
function showNotification(message, type) {
    // Menggunakan SweetAlert2 untuk notifikasi
    Swal.fire({
        icon: type === 'success' ? 'success' : 'error',
        title: type === 'success' ? 'Berhasil!' : 'Error!',
        text: message,
        timer: 3000,
        timerProgressBar: true
    });
}

// Fungsi untuk menerapkan filter pada grid kamar
function applyFilters() {
    const searchText = document.getElementById('search').value.toLowerCase();
    const statusFilter = document.getElementById('filterStatus').value;
    const typeFilter = document.getElementById('filterType').value;

    const cards = document.querySelectorAll('.room-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const roomInfo = card.textContent.toLowerCase();
        const roomType = card.querySelector('.flex.justify-between h3 + span').textContent.toLowerCase().trim();
        const roomStatus = card.querySelector('.absolute span').textContent.toLowerCase();

        let showCard = true;

        // Terapkan filter pencarian
        if (searchText && !roomInfo.includes(searchText)) {
            showCard = false;
        }

        // Terapkan filter status
        if (showCard && statusFilter !== 'all' && !roomStatus.includes(statusFilter.toLowerCase())) {
            showCard = false;
        }

        // Terapkan filter tipe dengan perbandingan yang tepat
        if (showCard && typeFilter !== 'all') {
            if (typeFilter === 'putra' && roomType !== 'putra') {
                showCard = false;
            } else if (typeFilter === 'putri' && roomType !== 'putri') {
                showCard = false;
            } else if (typeFilter === 'putra atau putri' && roomType !== 'putra atau putri') {
                showCard = false;
            }
        }

        // Tampilkan atau sembunyikan card
        if (showCard) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    // Tampilkan pesan "tidak ada data" jika tidak ada kartu yang terlihat
    const noDataMessage = document.getElementById('noDataMessage');
    if (visibleCount === 0) {
        noDataMessage.classList.remove('hidden');
    } else {
        noDataMessage.classList.add('hidden');
    }
}

// Fungsi untuk memfilter kamar berdasarkan teks pencarian
function filterRooms(searchText) {
    const cards = document.querySelectorAll('.room-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const roomInfo = card.textContent.toLowerCase();

        if (roomInfo.includes(searchText)) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    // Tampilkan pesan "tidak ada data" jika tidak ada kartu yang terlihat
    const noDataMessage = document.getElementById('noDataMessage');
    if (visibleCount === 0) {
        noDataMessage.classList.remove('hidden');
    } else {
        noDataMessage.classList.add('hidden');
    }
}

// Fungsi untuk memeriksa apakah grid kosong setelah menghapus kamar
function checkEmptyGrid() {
    const cards = document.querySelectorAll('.room-card');
    const visibleCards = Array.from(cards).filter(card => card.style.display !== 'none');

    if (visibleCards.length === 0) {
        const roomGrid = document.getElementById('roomGrid');
        const emptyMessage = document.createElement('div');
        emptyMessage.className = 'col-span-full text-center py-8 text-gray-500 fade-in';
        emptyMessage.innerHTML = `
            <i class="fas fa-info-circle text-gray-400 text-4xl mb-2"></i>
            <p>Tidak ada data kamar yang tersedia</p>
        `;
        roomGrid.appendChild(emptyMessage);
    }
}
