// Variabel untuk image viewer
let currentImageIndex = 0;
let currentGalleryImages = [];

// Definisikan fungsi dalam scope global
window.fetchApplicationDetails = function(id) {
    console.log('fetchApplicationDetails dipanggil dengan ID:', id);

    $.ajax({
        url: `/admin/resident-applications/${id}`,
        method: 'GET',
        beforeSend: function() {
            // Reset form
            $('#admin_notes').val('');

            // Tampilkan loading spinner
            $('#detailModal').addClass('loading');
        },
        success: function(response) {
            console.log('Response:', response); // Debug log

            if (!response.success) {
                alert('Terjadi kesalahan: ' + (response.message || 'Gagal memuat data'));
                return;
            }

            // Isi informasi penghuni
            $('#detail-name').text(response.user.fullname);
            $('#detail-email').text(response.user.email);
            $('#detail-phone').text(response.user.phone_number || '-');

            // Isi data profil jika tersedia
            if (response.user.profile) {
                $('#detail-gender').text(response.user.profile.gender || '-');
                $('#detail-address').text(response.user.profile.address || '-');
            } else {
                $('#detail-gender').text('-');
                $('#detail-address').text('-');
            }

            // Isi informasi kamar
            $('#detail-room').text(response.application.room_number);
            $('#detail-type').text(response.room ? response.room.room_type : '-');
            $('#detail-price').text(response.room ?
                new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                }).format(response.room.price) : '-');

            // Isi informasi pengajuan
            $('#detail-date').text(new Date(response.application.created_at).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            }));

            // Isi catatan dari additional_info
            $('#detail-notes').text(response.application.additional_info || '-');

            let statusText = '';
            let statusClass = '';

            if (response.application.status === 'menunggu') {
                statusText = 'Menunggu';
                statusClass = 'text-yellow-600';
            } else if (response.application.status === 'disetujui') {
                statusText = 'Disetujui';
                statusClass = 'text-green-600';
            } else if (response.application.status === 'ditolak') {
                statusText = 'Ditolak';
                statusClass = 'text-red-600';
            }

            $('#detail-status').html(`<span class="${statusClass} font-semibold">${statusText}</span>`);
            $('#detail-notes').text(response.application.admin_notes || '-');

            // Tampilkan metode pembayaran
            let paymentMethod = '';
            if (response.application.payment_method === 'deposit') {
                paymentMethod = 'Deposit';
            } else if (response.application.payment_method === 'lunas') {
                paymentMethod = 'Pembayaran Lunas';
            } else {
                paymentMethod = response.application.payment_method || '-';
            }
            $('#detail-payment-method').text(paymentMethod);

            // Tampilkan/sembunyikan tombol proses berdasarkan status
            if (response.application.status === 'menunggu') {
                $('#process-form-container').show();
                // Set application_id untuk proses selanjutnya
                $('#application_id').val(response.application.id);
            } else {
                $('#process-form-container').hide();
            }

            // Tampilkan bukti percakapan
            let conversationProofHtml = '';
            if (response.application.conversation_proof && response.application.conversation_proof.length > 0) {
                response.application.conversation_proof.forEach(function(proof, index) {
                    // Cek jika file adalah gambar (jpg, jpeg, png, gif)
                    const isImage = /\.(jpe?g|png|gif)$/i.test(proof);

                    // Pastikan path diawali dengan / jika tidak ada
                    const fullPath = proof.startsWith('/') ? proof : '/' + proof;

                    if (isImage) {
                        // Tampilkan preview gambar
                        conversationProofHtml += `
                            <div class="proof-item" data-type="conversation" data-index="${index}" data-src="${fullPath}" onclick="openImageViewer(this)">
                                <img src="${fullPath}" alt="Bukti Percakapan ${index + 1}" onerror="this.onerror=null; this.src='/images/placeholder.png'; this.parentNode.classList.add('proof-error')">
                            </div>
                        `;
                    } else {
                        // Untuk file bukan gambar, tampilkan link untuk membuka di tab baru
                        conversationProofHtml += `
                            <a href="${fullPath}" target="_blank" class="block px-3 py-2 bg-blue-50 rounded text-blue-600 hover:bg-blue-100 transition">
                                <svg class="inline-block w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Bukti Percakapan ${index + 1}
                            </a>
                        `;
                    }
                });
            } else {
                conversationProofHtml = '<div class="no-proof-item">Tidak ada bukti percakapan</div>';
            }
            $('#conversation-proof-container').html(conversationProofHtml);

            // Tampilkan bukti pembayaran
            let paymentProofHtml = '';
            if (response.application.payment_proof && response.application.payment_proof.length > 0) {
                response.application.payment_proof.forEach(function(proof, index) {
                    // Cek jika file adalah gambar (jpg, jpeg, png, gif)
                    const isImage = /\.(jpe?g|png|gif)$/i.test(proof);

                    // Pastikan path diawali dengan / jika tidak ada
                    const fullPath = proof.startsWith('/') ? proof : '/' + proof;

                    if (isImage) {
                        // Tampilkan preview gambar
                        paymentProofHtml += `
                            <div class="proof-item" data-type="payment" data-index="${index}" data-src="${fullPath}" onclick="openImageViewer(this)">
                                <img src="${fullPath}" alt="Bukti Pembayaran ${index + 1}" onerror="this.onerror=null; this.src='/images/placeholder.png'; this.parentNode.classList.add('proof-error')">
                            </div>
                        `;
                    } else {
                        // Untuk file bukan gambar, tampilkan link untuk membuka di tab baru
                        paymentProofHtml += `
                            <a href="${fullPath}" target="_blank" class="block px-3 py-2 bg-blue-50 rounded text-blue-600 hover:bg-blue-100 transition">
                                <svg class="inline-block w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Bukti Pembayaran ${index + 1}
                            </a>
                        `;
                    }
                });
            } else {
                paymentProofHtml = '<div class="no-proof-item">Tidak ada bukti pembayaran</div>';
            }
            $('#payment-proof-container').html(paymentProofHtml);

            // Tampilkan modal
            window.showModal();
        },
        error: function(xhr) {
            // Tampilkan pesan error
            console.error('Error:', xhr);
            alert('Terjadi kesalahan saat mengambil data pengajuan.');
        },
        complete: function() {
            // Hapus loading spinner
            $('#detailModal').removeClass('loading');
        }
    });
};

// Fungsi untuk menampilkan modal
window.showModal = function() {
    $('#detailModal').removeClass('hidden');
    $('body').addClass('overflow-hidden'); // Mencegah scroll pada body
};

// Fungsi untuk menutup modal
window.closeModal = function() {
    $('#detailModal').addClass('hidden');
    $('body').removeClass('overflow-hidden'); // Mengaktifkan kembali scroll pada body
};

// Fungsi untuk membuka image viewer
window.openImageViewer = function(element) {
    const imageType = $(element).data('type');
    const imageIndex = $(element).data('index');
    const imageSrc = $(element).data('src');

    // Dapatkan semua gambar dari gallery yang sama
    if (imageType === 'conversation') {
        currentGalleryImages = [];
        $('#conversation-proof-container .proof-item').each(function() {
            currentGalleryImages.push($(this).data('src'));
        });
    } else if (imageType === 'payment') {
        currentGalleryImages = [];
        $('#payment-proof-container .proof-item').each(function() {
            currentGalleryImages.push($(this).data('src'));
        });
    }

    // Set current image index
    currentImageIndex = imageIndex;

    // Set image source
    $('#imageViewer').attr('src', imageSrc);

    // Show modal
    $('#imageViewerModal').addClass('active');

    // Preload gambar sebelum dan sesudah
    if (currentGalleryImages.length > 1) {
        // Preload gambar berikutnya
        const nextIndex = (currentImageIndex + 1) % currentGalleryImages.length;
        const prevIndex = (currentImageIndex - 1 + currentGalleryImages.length) % currentGalleryImages.length;

        // Buat elemen preload yang tersembunyi
        $('<img>').attr('src', currentGalleryImages[nextIndex]).css('display', 'none');
        $('<img>').attr('src', currentGalleryImages[prevIndex]).css('display', 'none');
    }

    // Jika hanya 1 gambar, sembunyikan tombol navigasi
    if (currentGalleryImages.length <= 1) {
        $('.image-viewer-prev, .image-viewer-next').hide();
    } else {
        $('.image-viewer-prev, .image-viewer-next').show();
    }
};

// Fungsi untuk menutup image viewer
window.closeImageViewer = function() {
    $('#imageViewerModal').removeClass('active');
};

// Fungsi untuk navigasi gambar
window.changeImage = function(step) {
    if (currentGalleryImages.length <= 1) return;

    currentImageIndex += step;

    // Handle wraparound
    if (currentImageIndex >= currentGalleryImages.length) {
        currentImageIndex = 0;
    } else if (currentImageIndex < 0) {
        currentImageIndex = currentGalleryImages.length - 1;
    }

    // Update image source
    $('#imageViewer').attr('src', currentGalleryImages[currentImageIndex]);
};

// Fungsi untuk memproses pengajuan
function processApplication(action) {
    const applicationId = $('#application_id').val();
    const adminNotes = $('#admin_notes').val();

    if (!applicationId) {
        alert('ID pengajuan tidak valid');
        return;
    }

    // Pesan konfirmasi sesuai dengan aksi
    let message = action === 'approve' ?
        'Anda yakin akan menyetujui pengajuan ini?' :
        'Anda yakin akan menolak pengajuan ini?';

    if (action === 'approve') {
        message += '\n\nApabila disetujui, kamar akan diubah menjadi "terisi" dan pengguna akan mendapatkan akses sebagai "penghuni kos".';
    }

    // Konfirmasi terlebih dahulu dengan SweetAlert jika tersedia, atau confirm biasa
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: action === 'approve' ? 'Setujui Pengajuan?' : 'Tolak Pengajuan?',
            text: message,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: action === 'approve' ? '#4CAF50' : '#F44336',
            cancelButtonColor: '#6c757d',
            confirmButtonText: action === 'approve' ? 'Ya, Setujui' : 'Ya, Tolak',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                sendProcessRequest(applicationId, action, adminNotes);
            }
        });
    } else {
        // Fallback ke confirm biasa
        if (confirm(message)) {
            sendProcessRequest(applicationId, action, adminNotes);
        }
    }
}

// Fungsi untuk mengirim request ke server
function sendProcessRequest(applicationId, action, adminNotes) {
    // Dapatkan CSRF token dari meta tag
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || '';

    // Jika tidak ada CSRF token, coba dapatkan dari input hidden
    if (!csrfToken) {
        const csrfInput = $('input[name="_token"]').val();
        if (!csrfInput) {
            console.error('CSRF token tidak ditemukan');
            alert('Terjadi kesalahan: CSRF token tidak ditemukan');
            return;
        }
    }

    // Tampilkan loading spinner
    $('#confirm-approve-btn, #confirm-reject-btn').prop('disabled', true).addClass('opacity-50');
    const loadingText = '<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...';

    if (action === 'approve') {
        $('#confirm-approve-btn').html(loadingText);
    } else {
        $('#confirm-reject-btn').html(loadingText);
    }

    // Siapkan data untuk dikirim
    const formData = new FormData();
    formData.append('_token', csrfToken);
    formData.append('application_id', applicationId);
    formData.append('action', action);
    formData.append('admin_notes', adminNotes || '');

    // Gunakan AJAX untuk mengirim request
    $.ajax({
        url: '/admin/resident-applications/process',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                // Tampilkan pesan sukses dengan SweetAlert jika tersedia
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: response.message,
                        icon: 'success',
                        confirmButtonColor: '#4CAF50',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Tutup modal dan reload halaman
                        closeModal();
                        window.location.reload();
                    });
                } else {
                    // Fallback ke alert biasa
                    alert(response.message);
                    closeModal();
                    window.location.reload();
                }
            } else {
                // Tampilkan pesan error
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Gagal!',
                        text: response.message || 'Terjadi kesalahan saat memproses pengajuan.',
                        icon: 'error',
                        confirmButtonColor: '#F44336',
                        confirmButtonText: 'OK'
                    });
                } else {
                    alert(response.message || 'Terjadi kesalahan saat memproses pengajuan.');
                }

                // Reset tombol
                resetProcessButtons();
            }
        },
        error: function(xhr) {
            console.error('Error:', xhr);

            let errorMessage = 'Terjadi kesalahan saat memproses pengajuan.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }

            // Tampilkan pesan error dengan SweetAlert jika tersedia
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Gagal!',
                    text: errorMessage,
                    icon: 'error',
                    confirmButtonColor: '#F44336',
                    confirmButtonText: 'OK'
                });
            } else {
                // Fallback ke alert biasa
                alert(errorMessage);
            }

            // Reset tombol
            resetProcessButtons();
        }
    });
}

// Fungsi untuk reset tombol proses
function resetProcessButtons() {
    $('#confirm-approve-btn').html(`
        <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
        </svg>
        Setujui
    `).prop('disabled', false).removeClass('opacity-50');

    $('#confirm-reject-btn').html(`
        <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
        Tolak
    `).prop('disabled', false).removeClass('opacity-50');
}

// Handle tombol keyboard untuk image viewer
$(document).keydown(function(e) {
    if ($('#imageViewerModal').hasClass('active')) {
        if (e.key === 'Escape' || e.keyCode === 27) {
            closeImageViewer();
        } else if (e.key === 'ArrowLeft' || e.keyCode === 37) {
            changeImage(-1);
        } else if (e.key === 'ArrowRight' || e.keyCode === 39) {
            changeImage(1);
        }
    }
});

$(document).ready(function() {
    console.log('Resident Approval JS loaded'); // Debug log

    // ---------- Event Handlers ----------

    // Lihat detail pengajuan
    $(document).on('click', '.view-details-btn', function(e) {
        e.preventDefault();
        console.log('Detail button clicked'); // Debug log
        const id = $(this).data('id');
        console.log('Application ID:', id); // Debug log
        window.fetchApplicationDetails(id);
    });

    // Konfirmasi setujui
    $(document).on('click', '#confirm-approve-btn', function() {
        processApplication('approve');
    });

    // Konfirmasi tolak
    $(document).on('click', '#confirm-reject-btn', function() {
        processApplication('reject');
    });

    // Filter form events
    $('#filter-form').on('submit', function() {
        // Hapus parameter kosong sebelum submit
        $(this).find('input, select').each(function() {
            if ($(this).val() === '' || $(this).val() === null) {
                $(this).prop('disabled', true);
            }
        });
    });

    // Fungsi untuk penyesuaian responsif
    function handleResponsiveLayout() {
        // Deteksi lebar viewport
        const windowWidth = $(window).width();

        // Penyesuaian untuk layar kecil (dibawah 640px)
        if (windowWidth < 640) {
            // Tambahkan class untuk mengoptimalkan tampilan tabel
            $('.overflow-x-auto table').addClass('small-screen-table');
        } else {
            // Hapus class pada layar yang lebih besar
            $('.overflow-x-auto table').removeClass('small-screen-table');
        }
    }

    // Panggil fungsi responsif saat load dan resize
    handleResponsiveLayout();
    $(window).on('resize', handleResponsiveLayout);
});

// Debugging script
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM fully loaded');

    // Debug: tampilkan semua tombol detail yang ada
    const detailButtons = document.querySelectorAll('.view-details-btn');
    console.log('Jumlah tombol detail ditemukan:', detailButtons.length);

    // Tambahkan event listener langsung di blade
    detailButtons.forEach(function(button) {
        console.log('Tombol:', button, 'ID:', button.getAttribute('data-id'));

        button.addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah default behavior jika ada
            const id = this.getAttribute('data-id');
            console.log('Button clicked in blade, ID:', id);

            // Panggil fungsi fetchApplicationDetails langsung jika perlu
            if (typeof window.fetchApplicationDetails === 'function') {
                window.fetchApplicationDetails(id);
            } else {
                // Alternatif: Open modal secara langsung jika fungsi tidak ditemukan
                document.getElementById('detailModal').classList.remove('hidden');
                document.body.classList.add('overflow-hidden');

                // Muat data melalui fetch API sebagai fallback
                fetch(`/admin/resident-applications/${id}`)
                    .then(response => response.json())
                    .then(data => {
                        console.log('Data loaded via fetch API:', data);
                        // Implementasi pengisian data jika diperlukan
                    })
                    .catch(error => {
                        console.error('Error loading data:', error);
                        alert('Terjadi kesalahan saat memuat data');
                    });
            }
        });
    });

    // Definisikan closeModal jika belum didefinisikan oleh JS eksternal
    if (typeof window.closeModal !== 'function') {
        window.closeModal = function() {
            console.log('Menutup modal (via blade)');
            document.getElementById('detailModal').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        };
    }
});