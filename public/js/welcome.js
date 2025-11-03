function handleImageLoad(img) {
    const loadingDiv = img.parentNode.querySelector('.image-loading');
    if (loadingDiv) {
        loadingDiv.style.opacity = '0';
        setTimeout(() => { loadingDiv.style.display = 'none'; }, 300);
    }
    img.style.opacity = '1';
}

function handleImageError(img) {
    const loadingDiv = img.parentNode.querySelector('.image-loading');
    if (loadingDiv) {
        loadingDiv.innerHTML = `<div class="text-gray-400 text-xs text-center p-2">Gambar tidak tersedia</div>`;
    }
    img.style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    const membershipForm = document.getElementById('membership-form');
    const resultContainer = document.getElementById('membership-result-container');
    const productGridContainer = document.getElementById('product-grid-container');
    const searchInput = document.getElementById('search');
    const kategoriFilterContainer = document.getElementById('kategori-filter-container');
    const registrationForm = document.getElementById('membership-registration-form');
    const registrationMessageContainer = document.getElementById('registration-message-container');
    const toggleButton = document.getElementById('toggle-form-button');
    const formContainer = document.getElementById('registration-form-container');
    const buttonTextSpan = toggleButton.querySelector('span');
    const arrowDown = document.getElementById('arrow-down');
    const arrowUp = document.getElementById('arrow-up');
    let debounceTimer;

    const successModal = document.getElementById('success-modal');
    const modalMessage = document.getElementById('modal-message');
    const modalContent = document.getElementById('modal-content');
    const closeModalButton = document.getElementById('close-modal-button');

    function closeModal() {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { 
            successModal.style.display = 'none';
            successModal.classList.add('hidden');
        }, 300);
    }
    
    closeModalButton.addEventListener('click', closeModal);
    
    toggleButton.addEventListener('click', function() {
        formContainer.classList.toggle('hidden');
        const isHidden = formContainer.classList.contains('hidden');
        if (isHidden) {
            buttonTextSpan.textContent = 'Daftar Sekarang';
            arrowDown.classList.remove('hidden');
            arrowUp.classList.add('hidden');
        } else {
            buttonTextSpan.textContent = 'Sembunyikan Formulir';
            arrowDown.classList.add('hidden');
            arrowUp.classList.remove('hidden');
            setTimeout(() => {
                formContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 100);
        }
    });

    function clearRegistrationErrors() {
        registrationMessageContainer.innerHTML = '';
        document.querySelectorAll('[id^="error-"]').forEach(el => el.innerHTML = '');
    }

    registrationForm.addEventListener('submit', function(e) {
        e.preventDefault();
        clearRegistrationErrors();

        const button = this.querySelector('button[type="submit"]');
        const originalButtonText = button.textContent;
        button.textContent = 'Memproses...';
        button.disabled = true;

        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => {
            return response.json().then(data => {
                if (!response.ok) {
                    throw { status: response.status, data: data };
                }
                return data;
            });
        })
        .then(data => {
            modalMessage.textContent = data.message || 'Akun member Anda telah berhasil didaftarkan.';
            successModal.style.display = 'flex';
            successModal.classList.remove('hidden');
            
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);

            registrationForm.reset();
            window.scrollTo({ top: 0, behavior: 'smooth' });

        })
        .catch(error => {
            let html = '';
            if (error.status === 422) {
                const errors = error.data.errors;
                html = `<div class="p-4 text-sm text-red-700 bg-red-100 rounded-lg"><p class="font-medium">Pendaftaran Gagal. Silakan periksa kolom yang ditandai.</p></div>`;
                for (const field in errors) {
                    const errorElement = document.getElementById(`error-${field}`);
                    if (errorElement) {
                        errorElement.innerHTML = errors[field][0];
                    }
                }
            } else {
                html = `<div class="p-4 text-sm text-red-700 bg-red-100 rounded-lg"><p class="font-medium">Terjadi Kesalahan Server. Kode: ${error.status || 'Jaringan'}</p></div>`;
            }
            registrationMessageContainer.innerHTML = html;
            registrationMessageContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        })
        .finally(() => {
            button.textContent = originalButtonText;
            button.disabled = false;
        });
    });

    function fetchProducts(url) {
        const skeletonCardHTML = `<div class="card animate-pulse"><div class="aspect-square skeleton"></div><div class="p-4"><div class="h-4 skeleton rounded w-3/4 mb-2"></div><div class="h-3 skeleton rounded w-1/2 mb-4"></div><div class="h-5 skeleton rounded w-1/3"></div></div></div>`;
        let skeletonGridHTML = '<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">';
        for (let i = 0; i < 10; i++) { skeletonGridHTML += skeletonCardHTML; }
        skeletonGridHTML += '</div>';

        productGridContainer.innerHTML = skeletonGridHTML;
        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newGridContent = doc.getElementById('product-grid-container').innerHTML;
            productGridContainer.innerHTML = newGridContent;
            document.querySelectorAll('.product-image').forEach(img => {
                if (img.complete) { handleImageLoad(img); }
            });
        })
        .catch(error => {
            console.error('Error fetching products:', error);
            productGridContainer.innerHTML = '<div class="col-span-full text-center text-red-500">Gagal memuat produk. Silakan coba lagi.</div>';
        });
    }

    function applyFilters() {
        const searchValue = searchInput.value;
        const activeKategoriBtn = kategoriFilterContainer.querySelector('.filter-btn-active');
        const kategoriValue = activeKategoriBtn ? activeKategoriBtn.dataset.kategori : 'all';
        const url = new URL('{{ route("produk.filter") }}');
        url.searchParams.set('search', searchValue);
        url.searchParams.set('kategori', kategoriValue);
        window.history.pushState({}, '', url);
        fetchProducts(url.toString());
    }
    
    searchInput.addEventListener('keyup', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(applyFilters, 500);
    });
    
    kategoriFilterContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('filter-btn')) {
            kategoriFilterContainer.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('filter-btn-active');
            });
            e.target.classList.add('filter-btn-active');
            applyFilters();
        }
    });
    
    productGridContainer.addEventListener('click', function(e) {
        let target = e.target;
        while (target != null && target.tagName !== 'A') {
            target = target.parentElement;
        }
        if (target && target.matches('.pagination a')) {
            e.preventDefault();
            const url = target.href;
            fetchProducts(url);
            document.getElementById('menu-section').scrollIntoView({ behavior: 'smooth' });
        }
    });

    membershipForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const button = this.querySelector('button[type="submit"]');
        const originalButtonText = button.textContent;
        button.textContent = 'Mengecek...';
        button.disabled = true;
        resultContainer.innerHTML = `<div class="text-center text-secondary">Memuat...</div>`;
        
        const formData = new FormData(this);
        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            let html = '';
            if (data.success) {
                const pelanggan = data.pelanggan;
                if (data.has_membership && pelanggan.membership) {
                    const membership = pelanggan.membership;
                    const diskon = parseFloat(membership.diskon);
                    html = `
                    <div class="p-4 border border-minimal rounded-md bg-white">
                        <p class="font-semibold mb-2">Member Ditemukan!</p>
                        <p class="text-sm text-secondary mb-1"><strong>Nama:</strong> ${pelanggan.nama}</p>
                        <p class="text-sm text-secondary mb-1"><strong>Email:</strong> ${pelanggan.email}</p>
                        <div class="mt-2 pt-2 border-t border-minimal">
                            <p class="text-sm text-secondary mb-1"><strong>Level Member:</strong> ${membership.nama}</p>
                            <p class="text-sm text-secondary mb-1"><strong>Diskon Anda:</strong> ${Number.isInteger(diskon) ? diskon : diskon.toFixed(2)}%</p>
                            <p class="text-sm text-secondary"><strong>Total Akumulasi Transaksi Anda :</strong> ${data.formattedTotal}</p>
                        </div>
                    </div>`;
                } else {
                    html = `
                    <div class="p-4 border border-minimal rounded-md bg-white">
                        <p class="font-semibold mb-2">Member Ditemukan!</p>
                        <p class="text-sm text-secondary mb-1"><strong>Nama:</strong> ${pelanggan.nama}</p>
                        <p class="text-sm text-secondary mb-1"><strong>Email:</strong> ${pelanggan.email}</p>
                        <div class="mt-2 pt-2 border-t border-minimal">
                            <p class="text-sm text-secondary mb-1"><strong>Level Member:</strong> <span class="text-gray-500">Belum Ada</span></p>
                            <p class="text-sm text-secondary mb-1"><strong>Total Transaksi:</strong> ${data.formattedTotal}</p>
                        </div>
                        <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-md">
                            <p class="text-sm font-medium text-blue-900 mb-1">Target Membership</p>
                            <p class="text-sm text-blue-800">
                                Transaksi lagi <strong>${data.formatted_selisih}</strong> untuk mendapatkan membership <strong>${data.target_membership}</strong> (Diskon ${data.target_diskon}%)
                            </p>
                            <p class="text-xs text-blue-700 mt-1">
                                (Minimal transaksi: ${data.formatted_minimal})
                            </p>
                        </div>
                    </div>`;
                }
            } else {
                html = `
                <div class="p-4 border border-gray-300 rounded-md bg-gray-50">
                    <p class="font-semibold mb-2">Tidak Ditemukan</p>
                    <p class="text-sm text-secondary">${data.message}</p>
                </div>`;
            }
            resultContainer.innerHTML = html;
        })
        .catch(error => {
            console.error('Fetch error:', error);
            resultContainer.innerHTML = `
                <div class="p-4 border border-gray-300 rounded-md bg-gray-50">
                    <p class="font-semibold mb-2">Terjadi Kesalahan</p>
                    <p class="text-sm text-secondary">Gagal terhubung ke server. ${error.message}</p>
                </div>`;
        })
        .finally(() => {
            button.textContent = originalButtonText;
            button.disabled = false;
        });
    });
});