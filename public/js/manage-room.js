// manage-room.js

document.addEventListener('DOMContentLoaded', function() {
    // Debug log semua form dan elemen penting
    console.log('Document ready, initializing manage-room.js');

    // Debug form dan IDs
    const formElement = document.getElementById('roomForm');
    console.log('Room form found:', formElement !== null);

    if (formElement) {
        console.log('Room form action:', formElement.getAttribute('action'));
        console.log('Room form method:', formElement.getAttribute('method'));
    }

    // Debug elemen-elemen penting
    const requiredIds = ['room_number', 'type', 'status', 'price', 'price_display', 'price_raw'];
    requiredIds.forEach(id => {
        const element = document.getElementById(id);
        console.log(`Element #${id} found:`, element !== null);
    });

    // Inisialisasi area upload (kode lama dibiarkan untuk backward compatibility)
    initDragAndDropUpload();

    // Buat hidden input untuk foto yang akan dihapus
    const form = document.querySelector('form');
    if (form) {
        // Cek apakah input sudah ada
        let deletedPhotosInput = document.getElementById('deleted_photos');
        if (!deletedPhotosInput) {
            deletedPhotosInput = document.createElement('input');
            deletedPhotosInput.type = 'hidden';
            deletedPhotosInput.id = 'deleted_photos';
            deletedPhotosInput.name = 'deleted_photos';
            deletedPhotosInput.value = '[]';
            form.appendChild(deletedPhotosInput);
        }
    }

    // Validator nomor kamar
    const roomNumberInput = document.getElementById('room_number');
    if (roomNumberInput) {
        roomNumberInput.addEventListener('blur', function() {
            if (this.value.trim()) {
                checkRoomNumberAvailability(this.value);
            }
        });
    }

    // Inisialisasi tombol hapus yang sudah ada di template
    initExistingDeleteButtons();

    // Setup preview untuk setiap input file terpisah
    setupSinglePhotoPreview('photo1');
    setupSinglePhotoPreview('photo2');
    setupSinglePhotoPreview('photo3');
    setupSinglePhotoPreview('photo4');
    setupSinglePhotoPreview('photo5');

    // Kembalikan preview foto jika validasi gagal dan halaman di-refresh
    restorePhotoPreviewsAfterValidationFail();

    // Fungsi format harga otomatis
    const priceInput = document.getElementById('price');
    if (priceInput) {
        console.log('Price input found:', priceInput);

        // Buat input hidden untuk nilai asli
        const hiddenPriceInput = document.createElement('input');
        hiddenPriceInput.type = 'hidden';
        hiddenPriceInput.name = 'price';
        hiddenPriceInput.id = 'price_raw';
        priceInput.parentNode.appendChild(hiddenPriceInput);

        // Ubah id dan name asli input agar tidak dikirim ke server
        const displayId = priceInput.id;
        priceInput.id = 'price_display';
        priceInput.name = 'price_display';

        priceInput.addEventListener('input', function() {
            formatCurrency(this, hiddenPriceInput);
        });

        // Set nilai awal jika ada
        if (priceInput.value) {
            // Pastikan nilai awal sudah numerik murni (tanpa pemisah ribuan)
            const rawValue = priceInput.value.replace(/\D/g, '');
            hiddenPriceInput.value = rawValue;

            try {
                priceInput.value = Number(rawValue).toLocaleString('id-ID');
            } catch (e) {
                console.error('Error formatting initial price value:', e);
                // Fallback ke nilai asli jika terjadi error
                priceInput.value = rawValue;
            }
        }
    } else {
        console.error('Price input element not found!');
    }

    // Fungsi format deposit otomatis
    const depositInput = document.getElementById('deposit');
    if (depositInput) {
        // Buat input hidden untuk nilai asli
        const hiddenDepositInput = document.createElement('input');
        hiddenDepositInput.type = 'hidden';
        hiddenDepositInput.name = 'deposit';
        hiddenDepositInput.id = 'deposit_raw';
        depositInput.parentNode.appendChild(hiddenDepositInput);

        // Ubah id dan name asli input agar tidak dikirim ke server
        const displayId = depositInput.id;
        depositInput.id = 'deposit_display';
        depositInput.name = 'deposit_display';

        depositInput.addEventListener('input', function() {
            formatCurrency(this, hiddenDepositInput);
        });

        // Set nilai awal jika ada
        if (depositInput.value) {
            // Pastikan nilai awal sudah numerik murni (tanpa pemisah ribuan)
            const rawValue = depositInput.value.replace(/\D/g, '');
            hiddenDepositInput.value = rawValue;

            try {
                depositInput.value = Number(rawValue).toLocaleString('id-ID');
            } catch (e) {
                console.error('Error formatting initial deposit value:', e);
                // Fallback ke nilai asli jika terjadi error
                depositInput.value = rawValue;
            }
        }
    }

    // Handler untuk tombol submit (bukan submit form)
    const submitButton = document.getElementById('submitButton');
    console.log('Submit button found:', submitButton !== null);

    if (submitButton && formElement) {
        console.log('Attaching click handler to submit button');

        submitButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Submit button clicked');

            // Format deleted_photos untuk memastikan data yang dikirim valid
            let deletedPhotosInput = document.getElementById('deleted_photos');
            if (deletedPhotosInput) {
                try {
                    // Validasi dan format ulang nilai deleted_photos
                    const deletedValue = deletedPhotosInput.value;
                    console.log('deleted_photos sebelum submit:', deletedValue);

                    // Parse dan stringify kembali untuk memastikan format JSON valid
                    let deletedPhotos = JSON.parse(deletedValue || '[]');
                    if (!Array.isArray(deletedPhotos)) {
                        deletedPhotos = [];
                    }

                    // Simpan kembali dengan format yang benar
                    deletedPhotosInput.value = JSON.stringify(deletedPhotos);
                    console.log('deleted_photos setelah diformat ulang:', deletedPhotosInput.value);
                } catch(e) {
                    console.error('Error saat memformat deleted_photos sebelum submit:', e);
                    // Reset nilai jika format tidak valid
                    deletedPhotosInput.value = '[]';
                }
            }

            // Panggil fungsi untuk menyerahkan form
            submitRoomForm(formElement);
            return false;
        });
    }

    // Tangkap juga event submit form untuk mencegah submit native
    if (formElement) {
        formElement.addEventListener('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Form submit event intercepted');
            // Cegah submit default
            return false;
        });

        // Tambahkan event handler terpisah untuk menangani submit melalui fungsi
        formElement.onsubmit = function(e) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        };
    }

    // Fungsi pencarian realtime pada tabel kamar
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

// Fungsi untuk menginisialisasi tombol hapus yang sudah ada di template
function initExistingDeleteButtons() {
    // Cari semua tombol hapus untuk foto yang baru diupload (bukan foto yang sudah ada di database)
    const resetButtons = document.querySelectorAll('button[onclick^="resetFileInput"]');

    resetButtons.forEach(button => {
        // Ambil onclick attribute dan parse untuk mendapatkan parameternya
        const onclickAttr = button.getAttribute('onclick');
        if (!onclickAttr) return;

        // Ekstrak parameter dari resetFileInput('photo1', 'photoPreview1')
        const match = onclickAttr.match(/resetFileInput\(['"]([^'"]+)['"],\s*['"]([^'"]+)['"]\)/);
        if (!match) return;

        const inputId = match[1];
        const previewId = match[2];

        // Hapus onclick attribute
        button.removeAttribute('onclick');

        // Tambahkan event listener yang lebih baik
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            resetFileInput(inputId, previewId);
        });
    });
}

// Fungsi untuk setup preview pada masing-masing input file
function setupSinglePhotoPreview(inputId) {
    const input = document.getElementById(inputId);
    const previewId = inputId.replace('photo', 'photoPreview');
    const previewContainer = document.getElementById(previewId);

    if (!input || !previewContainer) {
        console.error(`Elemen input ${inputId} atau preview ${previewId} tidak ditemukan`);
        return;
    }

    input.addEventListener('change', function() {
        // Validasi apakah nomor kamar sudah diisi sebelum upload foto
        const roomNumberInput = document.getElementById('room_number');
        if (!roomNumberInput.value.trim()) {
            Swal.fire({
                icon: 'error',
                title: 'Nomor Kamar Belum Diisi',
                text: 'Harap isi nomor kamar terlebih dahulu sebelum mengupload foto',
                confirmButtonText: 'Mengerti'
            });
            this.value = '';
            return;
        }

        // Cek ketersediaan nomor kamar (kecuali jika sedang dalam mode edit)
        if (!document.querySelector('input[name="_method"][value="PUT"]')) {
            checkRoomNumberAvailability(roomNumberInput.value).then(isAvailable => {
                if (!isAvailable) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Nomor Kamar Sudah Digunakan',
                        text: 'Nomor kamar ini sudah ada dalam database. Silakan gunakan nomor kamar lain.',
                        confirmButtonText: 'Mengerti'
                    });
                    this.value = '';
                    return;
                } else {
                    // Lanjutkan dengan preview jika nomor kamar valid
                    processPhotoPreview(this, previewContainer, inputId, previewId);
                }
            });
        } else {
            // Langsung proses preview jika dalam mode edit
            processPhotoPreview(this, previewContainer, inputId, previewId);
        }
    });
}

// Fungsi untuk memproses preview foto
function processPhotoPreview(input, previewContainer, inputId, previewId) {
    // Reset preview jika tidak ada file yang dipilih
    if (!input.files || !input.files[0]) {
        previewContainer.classList.add('hidden');
        const img = previewContainer.querySelector('img');
        if (img) img.src = '#';
        return;
    }

    const file = input.files[0];

    // Validasi tipe file
    const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
    if (!validTypes.includes(file.type)) {
        alert('Format file tidak didukung. Gunakan format JPG, JPEG, atau PNG.');
        input.value = ''; // Reset input
        return;
    }

    // Validasi ukuran file (max 5MB)
    if (file.size > 5 * 1024 * 1024) {
        alert('Ukuran file terlalu besar. Maksimal 5MB.');
        input.value = ''; // Reset input
        return;
    }

    // Buat dan tampilkan preview
    const reader = new FileReader();
    reader.onload = function(e) {
        // Pastikan container memiliki class 'relative'
        if (!previewContainer.classList.contains('relative')) {
            previewContainer.classList.add('relative');
        }

        const img = previewContainer.querySelector('img');
        if (img) {
            img.src = e.target.result;

            // Simpan untuk restore jika validasi gagal
            localStorage.setItem(previewId, e.target.result);
            localStorage.setItem(inputId + 'Valid', 'true');
        }

        // Pastikan preview container terlihat
        previewContainer.classList.remove('hidden');

        // Pastikan tombol hapus sudah ada dan dapat digunakan
        const existingButton = previewContainer.querySelector('button');

        // Jika tombol sudah ada, pastikan event listener berfungsi dengan benar
        if (existingButton) {
            console.log(`Tombol hapus ditemukan di ${previewId}, memastikan event listener bekerja`);

            // Hapus event listener yang lama (jika ada)
            const newButton = existingButton.cloneNode(true);
            existingButton.parentNode.replaceChild(newButton, existingButton);

            // Tambahkan event listener baru
            newButton.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                resetFileInput(inputId, previewId);
            });
        } else {
            // Tambahkan tombol hapus baru jika belum ada
            console.log(`Tidak ada tombol hapus di ${previewId}, membuat tombol baru`);

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100';
            deleteButton.style.cssText = 'z-index: 50; padding: 6px; font-size: 0.85rem;';
            deleteButton.innerHTML = '<i class="fas fa-trash-alt"></i>';

            // Tambahkan event listener
            deleteButton.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                resetFileInput(inputId, previewId);
            });

            // Tambahkan tombol ke container
            previewContainer.appendChild(deleteButton);
            console.log(`Tombol hapus baru ditambahkan ke ${previewId}`);
        }
    };

    reader.readAsDataURL(file);
}

// Fungsi untuk menghapus input file
function resetFileInput(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);

    if (input) {
        input.value = '';
    }

    if (preview) {
        preview.classList.add('hidden');
        const img = preview.querySelector('img');
        if (img) {
            img.src = '#';
        }
    }

    // Hapus data dari localStorage
    localStorage.removeItem(previewId);
    localStorage.removeItem(inputId + 'Valid');

    console.log(`Reset input file ${inputId} dan preview ${previewId}`);
}

// Fungsi untuk cek ketersediaan nomor kamar via AJAX
function checkRoomNumberAvailability(roomNumber) {
    return new Promise((resolve, reject) => {
        // Jika sedang dalam mode edit, abaikan pengecekan
        if (document.querySelector('input[name="_method"][value="PUT"]')) {
            resolve(true);
            return;
        }

        fetch('/admin/rooms/check-room-number/' + roomNumber, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (!data.available) {
                Swal.fire({
                    icon: 'error',
                    title: 'Nomor Kamar Sudah Digunakan',
                    text: 'Nomor kamar ini sudah ada dalam database. Silakan gunakan nomor kamar lain.',
                    confirmButtonText: 'Mengerti'
                });

                // Kosongkan input nomor kamar dan tambahkan class error
                document.getElementById('room_number').classList.add('border-red-500');
                resolve(false);
            } else {
                // Hapus class error jika nomor kamar tersedia
                document.getElementById('room_number').classList.remove('border-red-500');
                resolve(true);
            }
        })
        .catch(error => {
            console.error('Error checking room number:', error);
            resolve(true); // Anggap valid jika ada kesalahan untuk menghindari pemblokiran UI
        });
    });
}

// Fungsi untuk inisialisasi drag and drop upload
function initDragAndDropUpload() {
    const uploadContainer = document.getElementById('upload-container');
    if (!uploadContainer) return;

    // Buat area input file yang lebih terbatas
    const constrainInputSize = () => {
        const inputs = document.querySelectorAll('input[type="file"]');
        inputs.forEach(input => {
            // Dapatkan parent container
            const parent = input.closest('.relative');
            if (parent) {
                // Pastikan input file hanya menutupi area parent saja
                input.style.width = parent.offsetWidth + 'px';
                input.style.height = parent.offsetHeight + 'px';
            }
        });
    };

    // Panggil saat halaman dimuat dan saat resize window
    constrainInputSize();
    window.addEventListener('resize', constrainInputSize);

    // Prevent default drag behaviors
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadContainer.addEventListener(eventName, preventDefaults, false);
    });

    // Highlight drop area when item is dragged over it
    ['dragenter', 'dragover'].forEach(eventName => {
        uploadContainer.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        uploadContainer.addEventListener(eventName, unhighlight, false);
    });

    // Handle dropped files
    uploadContainer.addEventListener('drop', handleDrop, false);

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    function highlight() {
        uploadContainer.classList.add('border-blue-500', 'bg-blue-50');
    }

    function unhighlight() {
        uploadContainer.classList.remove('border-blue-500', 'bg-blue-50');
    }

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;

        // Pemeriksaan nomor kamar sebelum upload
        const roomNumberInput = document.getElementById('room_number');
        if (!roomNumberInput.value.trim()) {
            Swal.fire({
                icon: 'error',
                title: 'Nomor Kamar Belum Diisi',
                text: 'Harap isi nomor kamar terlebih dahulu sebelum mengupload foto',
                confirmButtonText: 'Mengerti'
            });
            return;
        }

        // Cek ketersediaan nomor kamar
        checkRoomNumberAvailability(roomNumberInput.value).then(isAvailable => {
            if (!isAvailable && !document.querySelector('input[name="_method"][value="PUT"]')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Nomor Kamar Sudah Digunakan',
                    text: 'Nomor kamar ini sudah ada dalam database. Silakan gunakan nomor kamar lain.',
                    confirmButtonText: 'Mengerti'
                });
                return;
            }

            // Isi input file dengan file yang di-drop
            const photoInput = document.getElementById('photos');
            if (photoInput) {
                photoInput.files = files;
                // Trigger event change secara manual
                const event = new Event('change', { bubbles: true });
                photoInput.dispatchEvent(event);
            }
        });
    }
}

// Fungsi untuk memformat input harga menjadi format mata uang
function formatCurrency(input, hiddenInput) {
    try {
        if (!input || !hiddenInput) {
            console.error('formatCurrency: input or hiddenInput is null');
            return;
        }

        // Hapus semua karakter non-numerik kecuali angka
        let value = input.value.replace(/\D/g, '');

        // Jika input kosong, set ke string kosong
        if (value === '') {
            input.value = '';
            hiddenInput.value = '';
            return;
        }

        // Simpan nilai asli dalam input hidden
        hiddenInput.value = value;

        // Format dengan pemisah ribuan tanpa menggunakan Number() dulu
        // Gunakan String() dan toLocaleString() yang lebih andal
        input.value = Number(value).toLocaleString('id-ID');
    } catch (e) {
        console.error('Error in formatCurrency:', e);
        // Jika terjadi error, gunakan nilai asli tanpa format
        if (hiddenInput) {
            hiddenInput.value = input ? input.value.replace(/\D/g, '') : '';
        }
    }
}

// Fungsi validasi form
function validateForm() {
    console.log('Validating form...');
    let isValid = true;

    // Validasi fields wajib
    const requiredFields = ['room_number', 'type', 'status', 'price_display'];
    const fieldNames = {
        'room_number': 'Nomor Kamar',
        'type': 'Tipe Kamar',
        'status': 'Status Kamar',
        'price_display': 'Harga per Bulan'
    };

    console.log('Checking required fields:', requiredFields);

    requiredFields.forEach(fieldId => {
        const input = document.getElementById(fieldId);
        if (!input) {
            console.error(`Required field #${fieldId} not found!`);
            return;
        }

        const value = input.value.trim();
        console.log(`Field ${fieldId} value:`, value);

        if (!value) {
            isValid = false;
            input.classList.add('border-red-500');

            // Tambahkan pesan error jika belum ada
            let errorMsg = input.nextElementSibling;
            if (!errorMsg || !errorMsg.classList.contains('text-red-500')) {
                errorMsg = document.createElement('p');
                errorMsg.className = 'text-red-500 text-xs mt-1';
                errorMsg.textContent = `${fieldNames[fieldId] || 'Bidang ini'} wajib diisi`;
                input.parentNode.insertBefore(errorMsg, input.nextSibling);
            }
        } else {
            input.classList.remove('border-red-500');

            // Hapus pesan error jika ada
            const errorMsg = input.nextElementSibling;
            if (errorMsg && errorMsg.classList.contains('text-red-500')) {
                errorMsg.remove();
            }
        }
    });

    // Validasi harga (harus angka positif)
    const priceInput = document.getElementById('price_display');
    if (priceInput && priceInput.value.trim()) {
        // Ambil nilai dari hidden input
        const hiddenPriceInput = document.getElementById('price_raw');
        const price = hiddenPriceInput ? Number(hiddenPriceInput.value) : 0;

        if (isNaN(price) || price <= 0) {
            isValid = false;
            priceInput.classList.add('border-red-500');

            let errorMsg = priceInput.nextElementSibling;
            if (!errorMsg || !errorMsg.classList.contains('text-red-500')) {
                errorMsg = document.createElement('p');
                errorMsg.className = 'text-red-500 text-xs mt-1';
                errorMsg.textContent = 'Harga harus berupa angka positif';
                priceInput.parentNode.insertBefore(errorMsg, priceInput.nextSibling);
            }
        }
    }

    console.log('Form validation result:', isValid);
    return isValid;
}

// Fungsi untuk preview foto yang diupload (untuk metode lama)
function previewPhotos(files) {
    // Target container preview
    const previewContainer = document.getElementById('photoPreview');
    const previewContainerWrapper = document.getElementById('photoPreviewContainer');

    if (!previewContainer || !previewContainerWrapper) return;

    // Tampilkan container preview
    previewContainerWrapper.classList.remove('hidden');

    // Batasi jumlah preview (maksimal 5 foto)
    const maxFiles = 5;
    // Hitung jumlah preview yang sudah ada
    const existingPreviews = previewContainer.querySelectorAll('.photo-preview-item').length;
    const remainingSlots = maxFiles - existingPreviews;

    if (remainingSlots <= 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Batas Maksimum Foto',
            text: `Anda sudah mencapai batas maksimum 5 foto.`,
            confirmButtonText: 'Mengerti'
        });
        return;
    }

    const filesCount = Math.min(files.length, remainingSlots);

    // Tampilkan pesan jika melebihi batas
    if (files.length > remainingSlots) {
        Swal.fire({
            icon: 'info',
            title: 'Maksimal 5 Foto',
            text: `Maksimal ${maxFiles} foto yang diizinkan. Hanya ${remainingSlots} foto yang akan ditambahkan.`,
            confirmButtonText: 'Mengerti'
        });
    } else if (files.length > 1) {
        // Tampilkan pesan jika menambahkan beberapa foto sekaligus
        Swal.fire({
            icon: 'success',
            title: 'Foto Dipilih',
            text: `${files.length} foto telah dipilih dan akan disimpan saat anda klik tombol simpan.`,
            confirmButtonText: 'OK'
        });
    }

    // Loop untuk setiap file dan buat preview
    for (let i = 0; i < filesCount; i++) {
        const file = files[i];

        // Validasi tipe file (hanya gambar)
        if (!file.type.match('image.*')) {
            continue;
        }

        const reader = new FileReader();

        reader.onload = function(e) {
            // Buat elemen untuk preview foto dengan desain baru
            const previewItem = document.createElement('div');
            previewItem.className = 'relative group overflow-hidden rounded-lg shadow-sm border border-gray-200 photo-preview-item';

            // Gunakan jumlah preview yang sudah ada + 1 sebagai indeks
            const currentIndex = previewContainer.querySelectorAll('.photo-preview-item').length + 1;
            previewItem.dataset.index = currentIndex;

            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'h-24 w-full object-cover transition duration-300 group-hover:opacity-75';
            img.alt = `Preview foto ${currentIndex}`;

            // Tambahkan label indeks dengan nomor yang benar
            const indexLabel = document.createElement('span');
            indexLabel.className = 'absolute bottom-0 left-0 bg-blue-500 text-white text-xs px-2 py-1 rounded-tr-lg';
            indexLabel.textContent = `#${currentIndex}`;

            // Tambahkan tombol hapus preview dengan desain baru
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'absolute top-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-0 group-hover:opacity-100';
            removeBtn.innerHTML = '<i class="fas fa-trash-alt"></i>';
            removeBtn.onclick = function() {
                previewItem.remove();
                // Perbaharui indeks label setelah menghapus item
                updatePreviewIndexes();

                // Sembunyikan container preview jika tidak ada item
                if (previewContainer.querySelectorAll('.photo-preview-item').length === 0) {
                    previewContainerWrapper.classList.add('hidden');
                }
            };

            previewItem.appendChild(img);
            previewItem.appendChild(indexLabel);
            previewItem.appendChild(removeBtn);
            previewContainer.appendChild(previewItem);
        };

        reader.readAsDataURL(file);
    }
}

// Fungsi untuk memperbarui indeks pada label preview
function updatePreviewIndexes() {
    const previewContainer = document.getElementById('photoPreview');
    if (previewContainer) {
        const previews = previewContainer.querySelectorAll('.photo-preview-item');
        previews.forEach((preview, index) => {
            const indexLabel = preview.querySelector('span');
            if (indexLabel) {
                indexLabel.textContent = `#${index+1}`;
            }
            preview.dataset.index = index+1;
        });
    }
}

// Fungsi untuk menghapus foto yang sudah ada (dalam mode edit)
function deletePhoto(photoPath) {
    Swal.fire({
        title: 'Hapus Foto?',
        text: 'Apakah Anda yakin ingin menghapus foto ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Cari elemen foto berdasarkan nama file
            const fileName = photoPath.split('/').pop();
            console.log('Mencari foto dengan nama file:', fileName);

            // Decode URL encoded filename untuk memastikan pencocokan yang tepat
            const decodedFileName = decodeURIComponent(fileName);
            console.log('Nama file yang sudah di-decode:', decodedFileName);

            // Pastikan input hidden untuk deleted_photos ada
            let deletedPhotosInput = document.getElementById('deleted_photos');
            if (!deletedPhotosInput) {
                console.log('Membuat input hidden deleted_photos karena tidak ditemukan');
                deletedPhotosInput = document.createElement('input');
                deletedPhotosInput.type = 'hidden';
                deletedPhotosInput.id = 'deleted_photos';
                deletedPhotosInput.name = 'deleted_photos';
                deletedPhotosInput.value = '[]';

                // Tambahkan ke form
                const formElement = document.querySelector('form');
                if (formElement) {
                    formElement.appendChild(deletedPhotosInput);
                    console.log('Input hidden deleted_photos ditambahkan ke form');
                } else {
                    console.error('Form tidak ditemukan');
                    return;
                }
            }

            // Tambahkan path foto ke daftar yang akan dihapus
            try {
                // Pastikan nilai awal valid
                let deletedPhotos;
                try {
                    deletedPhotos = JSON.parse(deletedPhotosInput.value || '[]');
                    if (!Array.isArray(deletedPhotos)) {
                        deletedPhotos = [];
                    }
                } catch(e) {
                    console.error('Error saat parsing deleted_photos:', e);
                    deletedPhotos = [];
                }

                // Tambahkan path foto jika belum ada
                if (!deletedPhotos.includes(photoPath)) {
                    deletedPhotos.push(photoPath);
                    deletedPhotosInput.value = JSON.stringify(deletedPhotos);
                    console.log('Foto ditambahkan ke daftar yang akan dihapus:', photoPath);
                    console.log('Nilai input deleted_photos sekarang:', deletedPhotosInput.value);
                }
            } catch (e) {
                console.error('Error saat memproses JSON pada deleted_photos:', e);
                // Reset nilai jika terjadi error
                deletedPhotosInput.value = JSON.stringify([photoPath]);
            }

            // Mencari indeks foto berdasarkan path
            let index = -1;
            for (let i = 0; i < 5; i++) {
                const previewImg = document.querySelector(`#photoPreview${i+1} img`);
                if (previewImg) {
                    // Dapatkan src dari image
                    const imgSrc = previewImg.src;
                    // Dapatkan nama file dari src
                    const imgFileName = imgSrc.split('/').pop();
                    const decodedImgFileName = decodeURIComponent(imgFileName);

                    console.log(`Membandingkan: ${decodedImgFileName} dengan ${decodedFileName}`);

                    // Cek jika nama file mengandung sama, baik encoded maupun decoded
                    if (imgSrc.includes(fileName) ||
                        imgSrc.includes(decodedFileName) ||
                        decodedImgFileName.includes(decodedFileName) ||
                        decodedImgFileName === decodedFileName) {
                        index = i;
                        console.log(`Foto ditemukan pada photoPreview${i+1}`);
                        break;
                    }
                }
            }

            if (index !== -1) {
                // Reset preview dan sembunyikan
                const previewContainer = document.getElementById(`photoPreview${index+1}`);
                if (previewContainer) {
                    previewContainer.classList.add('hidden');
                    const previewImg = previewContainer.querySelector('img');
                    if (previewImg) {
                        previewImg.src = '#';
                    }
                    console.log(`Preview pada photoPreview${index+1} berhasil disembunyikan`);
                }

                // Reset input file
                const inputFile = document.getElementById(`photo${index+1}`);
                if (inputFile) {
                    inputFile.value = '';
                    console.log(`Input file photo${index+1} berhasil direset`);
                }
            } else {
                console.warn('Elemen foto tidak ditemukan dengan metode indeks, mencoba metode alternatif:', decodedFileName);

                // Coba metode lama jika metode baru gagal
                let photoElement = null;
                const allImages = document.querySelectorAll('img');
                console.log('Jumlah gambar ditemukan:', allImages.length);

                for (const img of allImages) {
                    const imgSrc = img.src;
                    const imgFileName = imgSrc.split('/').pop();
                    const decodedImgFileName = decodeURIComponent(imgFileName);

                    console.log('Memeriksa src image:', imgSrc);
                    console.log('Nama file image:', decodedImgFileName);

                    if (imgSrc.includes(fileName) ||
                        imgSrc.includes(decodedFileName) ||
                        decodedImgFileName.includes(decodedFileName) ||
                        decodedImgFileName === decodedFileName) {
                        photoElement = img.closest('.relative, .group');
                        console.log('Foto ditemukan di elemen dengan class:', photoElement ? photoElement.className : 'tidak ada');
                        break;
                    }
                }

                if (photoElement) {
                    // Reset elemen foto
                    if (photoElement.querySelector('img')) {
                        photoElement.querySelector('img').src = '#';
                    }
                    photoElement.classList.add('hidden');
                    console.log('Elemen foto berhasil disembunyikan');
                } else {
                    // Coba cari elemen dengan id yang memiliki "photoPreview"
                    for (let i = 1; i <= 5; i++) {
                        const container = document.getElementById(`photoPreview${i}`);
                        if (container && !container.classList.contains('hidden')) {
                            // Temukan gambar terdekat dengan path yang mungkin cocok dengan room number
                            const pathParts = photoPath.split('/');
                            const roomFolderName = pathParts[pathParts.length - 2]; // Ambil nomor kamar dari path

                            console.log(`Mencoba menemukan kamar dengan folder: ${roomFolderName}`);

                            // Tandai container ini sebagai yang akan disembunyikan
                            container.classList.add('hidden');
                            const img = container.querySelector('img');
                            if (img) img.src = '#';

                            // Reset input file
                            const inputFile = document.getElementById(`photo${i}`);
                            if (inputFile) inputFile.value = '';

                            console.log(`Menyembunyikan photoPreview${i} karena kemungkinan cocok`);
                            break;
                        }
                    }

                    console.log('Foto akan dihapus dari database meskipun tidak ditemukan di UI');
                }
            }

            // Tampilkan pesan sukses
            Swal.fire({
                icon: 'success',
                title: 'Foto Dihapus!',
                text: 'Foto akan dihapus setelah Anda menyimpan perubahan.',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
}

// Fungsi untuk mengembalikan preview foto jika validasi gagal dan halaman di-refresh
function restorePhotoPreviewsAfterValidationFail() {
    // Cek apakah ada error validasi yang di-flash dari server
    const hasValidationErrors = document.querySelectorAll('.text-red-500.text-xs.mt-1').length > 0;

    // Jika terdapat error validasi file size, tandai sebagai form yang perlu diproses ulang
    const photoErrors = document.querySelectorAll('.text-red-500.text-xs.mt-1');
    let hasPhotoSizeError = false;

    photoErrors.forEach(error => {
        // Cek apakah ada error yang berkaitan dengan ukuran file
        if (error.textContent.toLowerCase().includes('file') &&
            (error.textContent.toLowerCase().includes('size') ||
             error.textContent.toLowerCase().includes('ukuran') ||
             error.textContent.toLowerCase().includes('besar'))) {
            hasPhotoSizeError = true;
        }
    });

    // Cek juga flag dari respons AJAX sebelumnya
    const photoSizeErrorFlag = localStorage.getItem('photoSizeError') === 'true';
    if (photoSizeErrorFlag) {
        hasPhotoSizeError = true;
        // Hapus flag setelah digunakan
        localStorage.removeItem('photoSizeError');
    }

    if (hasValidationErrors || hasPhotoSizeError) {
        // Simpan data file secara lokal jika ada error validasi
        // Hal ini akan membantu user tidak perlu memilih file lagi
        for (let i = 1; i <= 5; i++) {
            const photoInput = document.getElementById('photo' + i);
            const previewContainer = document.getElementById('photoPreview' + i);

            // Jika ada data di localStorage untuk foto ini, kembalikan preview
            const savedPreview = localStorage.getItem('photoPreview' + i);
            const isPhotoValid = localStorage.getItem('photoValid' + i) === 'true';

            if (savedPreview && previewContainer) {
                // Tampilkan preview foto
                previewContainer.classList.remove('hidden');
                const previewImg = previewContainer.querySelector('img');
                if (previewImg) {
                    previewImg.src = savedPreview;
                }

                // Tandai foto ini sebagai perlu diupload ulang jika terjadi error ukuran file
                if (hasPhotoSizeError) {
                    // Hapus pesan error lama jika ada
                    const oldErrorMsg = previewContainer.querySelector('.photo-error-msg');
                    if (oldErrorMsg) {
                        oldErrorMsg.remove();
                    }

                    // Tampilkan pesan di bawah preview bahwa foto perlu diupload ulang
                    if (isPhotoValid) {
                        const msgElem = document.createElement('p');
                        msgElem.className = 'text-xs text-blue-600 photo-error-msg mt-1';
                        msgElem.textContent = 'File ini valid, namun perlu diupload ulang';
                        previewContainer.appendChild(msgElem);
                    }
                }
            }

            // Setup event untuk menyimpan preview ke localStorage saat file dipilih
            if (photoInput) {
                photoInput.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        const file = this.files[0];
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            localStorage.setItem('photoPreview' + i, e.target.result);
                        };
                        reader.readAsDataURL(file);
                    } else {
                        localStorage.removeItem('photoPreview' + i);
                        localStorage.removeItem('photoValid' + i);
                    }
                });
            }
        }

        // Jika ada error ukuran file, tampilkan pesan global menggunakan SweetAlert
        if (hasPhotoSizeError) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                text: 'Beberapa foto melebihi ukuran maksimum yang diperbolehkan (5MB). Silakan pilih ulang foto dengan ukuran yang lebih kecil.',
                confirmButtonText: 'Mengerti'
            });
        }
    } else {
        // Jika tidak ada error validasi, bersihkan localStorage
        for (let i = 1; i <= 5; i++) {
            localStorage.removeItem('photoPreview' + i);
            localStorage.removeItem('photoValid' + i);
        }
    }
}

// Fungsi untuk dijalankan ketika form disubmit
function submitRoomForm(form) {
    // Validasi form dengan try-catch untuk menangkap error
    try {
        console.log('====== SUBMITTING ROOM FORM - START ======');
        console.log('Mulai proses submit form');

        if (!validateForm()) {
            console.log('Form validation failed');
            return false;
        }
    } catch (error) {
        console.error('Error during form validation:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error Validasi',
            text: 'Terjadi kesalahan saat validasi form. Silakan coba lagi.',
            confirmButtonText: 'OK'
        });
        return false;
    }

    console.log('Form validation passed');

    // Nonaktifkan tombol submit untuk mencegah klik berulang
    const submitButton = document.getElementById('submitButton');
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...';
    }

    // Menampilkan loading state
    Swal.fire({
        title: 'Menyimpan Data...',
        html: 'Mohon tunggu, data kamar sedang disimpan',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Dapatkan URL dan metode dari form
    const url = form.getAttribute('action');
    let method = form.getAttribute('method').toUpperCase();
    console.log(`Form action: ${url}, method: ${method}`);

    // Jika ada input _method, gunakan nilainya sebagai metode sebenarnya (untuk PUT)
    const methodInput = form.querySelector('input[name="_method"]');
    if (methodInput) {
        method = methodInput.value.toUpperCase();
        console.log(`Method override detected: ${method}`);
    }

    // Nonaktifkan default form submission
    form.setAttribute('data-submitting', 'true');

    // Mengirimkan form menggunakan FormData
    const formData = new FormData(form);
    console.log('FormData created');

    // Hapus field photos[] lama jika ada
    formData.delete('photos[]');

    // Tambahkan parameter untuk mencegah redirect
    formData.append('ajax_request', 'true');

    // Ambil CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        console.error('CSRF token meta tag not found!');
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'CSRF token tidak ditemukan. Silakan muat ulang halaman.',
            confirmButtonText: 'OK',
            allowOutsideClick: false,
            allowEscapeKey: false
        });

        // Aktifkan kembali tombol submit
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.innerHTML = 'Simpan Kamar';
        }

        return false;
    }

    const token = csrfToken.getAttribute('content');
    console.log('CSRF Token:', token ? 'found' : 'not found');

    // Lakukan fetch request
    console.log('Sending AJAX request to:', url);

    try {
        // Gunakan Promise untuk memastikan proses selesai
        const fetchPromise = fetch(url, {
            method: 'POST', // Selalu gunakan POST karena FormData
            body: formData,
            headers: {
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            credentials: 'same-origin'
        });

        console.log('Fetch request sent');

        fetchPromise
        .then(response => {
            console.log('Response received - status:', response.status);
            console.log('Response headers:', response.headers);

            // Cek content type untuk memastikan respons adalah JSON
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                return response.json().catch(error => {
                    console.error('Error parsing JSON response:', error);
                    throw new Error('Invalid JSON response');
                });
            } else {
                // Jika respons bukan JSON, kemungkinan halaman HTML redirect
                console.warn('Response is not JSON, likely HTML redirect');
                console.log('Content-Type:', contentType);

                // Jika response OK tapi bukan JSON, mungkin ini redirect langsung dari server
                if (response.ok) {
                    // Tampilkan notifikasi sukses
                    Swal.close(); // Tutup loading dialog
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Data kamar berhasil disimpan!',
                        confirmButtonText: 'OK',
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Redirect ke halaman manajemen kamar
                            window.location.href = '/admin/rooms';
                        }
                    });
                    return { success: true, message: 'Data kamar berhasil disimpan!' };
                }

                throw new Error('Response is not JSON');
            }
        })
        .then(data => {
            console.log('Server response:', data);

            // Aktifkan kembali tombol submit
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = 'Simpan Kamar';
            }

            if (data.success) {
                // Hentikan loading state sebelum menampilkan pesan sukses
                Swal.close();

                // Gunakan SweetAlert dengan Promise
                let redirectUrl = data.redirect || '/admin/rooms';
                console.log('Will redirect to:', redirectUrl);

                // Tampilkan pesan sukses dan tunggu sampai pengguna mengkonfirmasi
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message || 'Data kamar berhasil disimpan!',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((result) => {
                    console.log('SweetAlert action:', result);
                    // Tunggu respons user sebelum redirect
                    if (result.isConfirmed) {
                        console.log('User confirmed, redirecting to: ', redirectUrl);
                        // Tambahkan delay kecil untuk memastikan SweetAlert tertutup dengan sempurna
                        setTimeout(() => {
                            window.location.href = redirectUrl;
                        }, 300);
                    }
                });
            } else {
                // Tampilkan pesan error
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: data.message || 'Terjadi kesalahan saat menyimpan data',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                });
            }

            console.log('====== SUBMITTING ROOM FORM - COMPLETE ======');
        })
        .catch(error => {
            console.error('Error:', error);

            // Aktifkan kembali tombol submit
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = 'Simpan Kamar';
            }

            // Tutup loading jika masih terbuka
            Swal.close();

            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Terjadi kesalahan saat mengirim data. Silakan coba lagi.',
                confirmButtonText: 'OK',
                allowOutsideClick: false,
                allowEscapeKey: false
            });

            console.log('====== SUBMITTING ROOM FORM - ERROR ======');
        });
    } catch (error) {
        console.error('Error:', error);

        // Aktifkan kembali tombol submit
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.innerHTML = 'Simpan Kamar';
        }

        // Tutup loading jika masih terbuka
        Swal.close();

        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan saat mengirim data. Silakan coba lagi.',
            confirmButtonText: 'OK',
            allowOutsideClick: false,
            allowEscapeKey: false
        });

        console.log('====== SUBMITTING ROOM FORM - CRITICAL ERROR ======');
    }

    // Untuk memastikan form tidak disubmit secara native
    form.removeAttribute('data-submitting');
    return false;
}
