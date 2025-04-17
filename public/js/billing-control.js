// Script untuk halaman billing-control.js
document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi variabel
    const searchInput = document.getElementById('search');
    const filterSelect = document.getElementById('filter');
    const tableRows = document.querySelectorAll('tbody tr');
    const tabs = document.querySelectorAll('.flex-wrap li a');

    // Tambahkan event listener untuk pencarian
    if (searchInput) {
        searchInput.addEventListener('input', filterTable);
    }

    // Tambahkan event listener untuk filter room type
    if (filterSelect) {
        filterSelect.addEventListener('change', filterTable);
    }

    // Tambahkan event listener untuk tab
    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();

            // Reset semua tab ke status tidak aktif
            tabs.forEach(t => {
                t.classList.remove('border-blue-600', 'text-blue-600', 'active');
                t.classList.add('border-transparent', 'hover:text-gray-600', 'hover:border-gray-300');
            });

            // Set tab yang diklik sebagai aktif
            this.classList.remove('border-transparent', 'hover:text-gray-600', 'hover:border-gray-300');
            this.classList.add('border-blue-600', 'text-blue-600', 'active');

            // Filter tabel berdasarkan tab yang dipilih
            filterTable();
        });
    });

    // Fungsi untuk memfilter tabel
    function filterTable() {
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
        const filterValue = filterSelect ? filterSelect.value.toLowerCase() : '';

        // Cari tab aktif
        const activeTab = document.querySelector('.flex-wrap li a.active');
        const activeTabText = activeTab ? activeTab.textContent.trim().toLowerCase() : 'semua penghuni';

        tableRows.forEach(row => {
            // Ambil data yang diperlukan
            const name = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
            const roomNumber = row.querySelector('td:nth-child(2)').textContent.trim();
            const status = row.querySelector('td:nth-child(5) span') ?
                           row.querySelector('td:nth-child(5) span').textContent.toLowerCase() : '';

            // Filter berdasarkan pencarian
            const matchesSearch = name.includes(searchTerm) || roomNumber.includes(searchTerm);

            // Filter berdasarkan tipe kamar
            const roomType = row.querySelector('td:nth-child(2)').getAttribute('data-type') || '';
            const matchesFilter = filterValue === '' || roomType.includes(filterValue);

            // Filter berdasarkan tab
            let matchesTab = true;
            if (activeTabText === 'belum lunas') {
                matchesTab = status === 'belum lunas';
            } else if (activeTabText === 'lunas') {
                matchesTab = status === 'lunas';
            }

            // Tampilkan baris jika cocok dengan semua kriteria
            if (matchesSearch && matchesFilter && matchesTab) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Inisialisasi filter saat halaman dimuat
    filterTable();
});
