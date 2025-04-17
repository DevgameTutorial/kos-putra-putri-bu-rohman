// Admin Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi komponen dashboard
    initDashboard();

    // Setup event listener untuk refresh data
    setupRefreshButtons();

    // Setup dropdown dan menu lainnya
    setupMenus();
});

/**
 * Inisialisasi komponen dashboard
 */
function initDashboard() {
    // Tambahkan animasi pada cards saat dimuat
    const statCards = document.querySelectorAll('.grid > .bg-white');
    statCards.forEach((card, index) => {
        // Tunda animasi untuk efek cascade
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Setup tooltip jika ada
    setupTooltips();
}

/**
 * Setup tombol refresh pada widget
 */
function setupRefreshButtons() {
    // Tombol refresh untuk setiap widget (jika ada)
    const refreshButtons = document.querySelectorAll('.refresh-widget');

    refreshButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            // Dapatkan widget parent
            const widget = this.closest('.bg-white');

            // Tambahkan kelas loading
            widget.classList.add('loading');

            // Dapatkan tipe widget untuk refresh data yang spesifik
            const widgetType = this.dataset.widgetType;

            // Di sini kita bisa memanggil fungsi yang sesuai untuk merefresh data
            // berdasarkan tipe widget
            refreshWidgetData(widgetType, widget);
        });
    });
}

/**
 * Refresh data widget berdasarkan tipe
 * @param {string} type - Tipe widget
 * @param {HTMLElement} widgetElement - Element widget
 */
function refreshWidgetData(type, widgetElement) {
    // Contoh sederhana, dalam implementasi nyata ini akan menggunakan fetch API
    // untuk mendapatkan data baru dari server

    // Simulasi delay untuk menampilkan loading
    setTimeout(() => {
        // Hapus kelas loading
        widgetElement.classList.remove('loading');

        // Tambahkan kelas updated sebentar
        widgetElement.classList.add('updated');
        setTimeout(() => {
            widgetElement.classList.remove('updated');
        }, 1000);

        // Log refresh untuk tujuan debugging
        console.log(`Widget ${type} direfresh`);
    }, 1000);
}

/**
 * Setup tooltip
 */
function setupTooltips() {
    // Implementasi tooltip jika diperlukan
    // Contoh menggunakan vanilla JS sederhana
    const tooltips = document.querySelectorAll('[data-tooltip]');

    tooltips.forEach(tooltip => {
        tooltip.addEventListener('mouseenter', function() {
            const tooltipText = this.dataset.tooltip;

            // Buat element tooltip
            const tooltipElement = document.createElement('div');
            tooltipElement.className = 'tooltip';
            tooltipElement.textContent = tooltipText;

            // Tambahkan ke body
            document.body.appendChild(tooltipElement);

            // Posisikan tooltip
            const rect = this.getBoundingClientRect();
            tooltipElement.style.top = `${rect.top - 30}px`;
            tooltipElement.style.left = `${rect.left + rect.width / 2 - tooltipElement.offsetWidth / 2}px`;

            // Tampilkan tooltip dengan animasi
            setTimeout(() => {
                tooltipElement.style.opacity = '1';
            }, 10);

            // Simpan referensi ke tooltip untuk penghapusan nanti
            this._tooltipElement = tooltipElement;
        });

        tooltip.addEventListener('mouseleave', function() {
            if (this._tooltipElement) {
                this._tooltipElement.style.opacity = '0';

                setTimeout(() => {
                    document.body.removeChild(this._tooltipElement);
                    this._tooltipElement = null;
                }, 200);
            }
        });
    });
}

/**
 * Setup menu dropdown dan interaksi lainnya
 */
function setupMenus() {
    // Dropdown menus (jika ada)
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();

            // Toggle dropdown
            const dropdown = this.nextElementSibling;
            dropdown.classList.toggle('hidden');
        });
    });

    // Tutup dropdown ketika klik di luar
    document.addEventListener('click', function(e) {
        dropdownToggles.forEach(toggle => {
            const dropdown = toggle.nextElementSibling;

            if (!dropdown.classList.contains('hidden') &&
                !toggle.contains(e.target) &&
                !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    });
}

/**
 * Filter tabel data
 * @param {string} tableId - ID tabel yang akan difilter
 * @param {string} query - Query pencarian
 */
function filterTable(tableId, query) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const rows = table.querySelectorAll('tbody tr');
    const lowerQuery = query.toLowerCase();

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();

        if (text.includes(lowerQuery)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
