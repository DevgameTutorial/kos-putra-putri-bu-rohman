// room-listing.js

document.addEventListener('DOMContentLoaded', function() {
    // Fungsi pencarian realtime pada grid kamar
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            applyFilters();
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

    // Fungsi filter harga kamar
    const filterPrice = document.getElementById('filterPrice');
    if (filterPrice) {
        filterPrice.addEventListener('change', function() {
            applyFilters();
        });
    }
});

// Fungsi untuk menerapkan filter pada grid kamar
function applyFilters() {
    const searchText = document.getElementById('search').value.toLowerCase();
    const statusFilter = document.getElementById('filterStatus').value;
    const typeFilter = document.getElementById('filterType').value;
    const priceFilter = document.getElementById('filterPrice').value;

    const cards = document.querySelectorAll('.room-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const roomInfo = card.textContent.toLowerCase();
        const roomType = card.querySelector('.flex.justify-between h3 + span').textContent.toLowerCase().trim();
        const roomStatus = card.querySelector('.absolute span').textContent.toLowerCase();

        // Mendapatkan harga kamar
        const priceText = card.querySelector('.fas.fa-tag + span').textContent;
        const price = parseInt(priceText.replace(/\D/g, ''));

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

        // Terapkan filter harga
        if (showCard && priceFilter !== 'all') {
            if (priceFilter === 'low' && price >= 500000) {
                showCard = false;
            } else if (priceFilter === 'medium' && (price < 500000 || price > 1000000)) {
                showCard = false;
            } else if (priceFilter === 'high' && price <= 1000000) {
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
