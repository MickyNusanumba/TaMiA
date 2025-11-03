{{-- Container utama dengan padding horizontal dan margin vertikal (atas & bawah) --}}
<div class="px-4 md:px-6 lg:px-8 mt-6 mb-6">

    {{-- Grid Layout untuk Produk (Responsif hingga 6 Kolom) --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
        @forelse($produk as $item)
            @php
                // Tentukan kelas warna berdasarkan stok
                if ($item->stok <= 0) {
                    $stokClass = 'bg-red-600'; // Habis
                } elseif ($item->stok <= 10) { 
                    $stokClass = 'bg-yellow-500'; // Menipis (Batas 10)
                } else {
                    $stokClass = 'bg-green-600'; // Normal
                }
            @endphp
            
            {{-- Kartu Produk --}}
            <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-200 overflow-hidden border border-gray-200 cursor-pointer product-card"
                onclick="openDetailModal('{{ route('produk.show', $item->id) }}')">
                
                {{-- Area Gambar & Aksi (Minimalis) --}}
                <div class="relative group aspect-square">
                    {{-- Loading Placeholder --}}
                    <div class="image-loading absolute inset-0 bg-gray-200 flex items-center justify-center">
                        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-gray-400"></div>
                    </div>
                    
                    <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://via.placeholder.com/200x200' }}"
                        alt="{{ $item->nama }}" 
                        class="product-image w-full h-full object-cover group-hover:scale-105 transition-transform duration-200 opacity-0"
                        onload="handleImageLoad(this)"
                        onerror="handleImageError(this)">
                    
                    {{-- Badge Stok di kanan atas (SUDAH DIUBAH WARNA) --}}
                    <div class="absolute top-2 right-2 z-10">
                        <span class="px-2 py-0.5 {{ $stokClass }} text-white text-xs font-medium rounded-full shadow-md">
                            Stok: {{ number_format($item->stok, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- OVERLAY Aksi Edit & Hapus (Hanya muncul saat hover) --}}
                    <div class="absolute inset-0 bg-black bg-opacity-30 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                        
                        {{-- Tombol Edit --}}
                        <button
                            onclick="event.stopPropagation(); openEditModal({{ json_encode($item) }}, '{{ $item->image ? asset('storage/' . $item->image) : 'https://via.placeholder.com/200x200' }}')"
                            class="p-2 m-1 bg-yellow-400 text-white text-sm rounded-full hover:bg-yellow-500 transition-colors shadow-lg"
                            title="Edit Produk">
                            <i data-feather="edit-3" class="w-4 h-4"></i>
                        </button>
                        
                        {{-- Tombol Hapus --}}
                        <button
                            onclick="event.stopPropagation(); openDeleteModal('{{ route('produk.destroy', $item->id) }}', '{{ $item->nama }}')"
                            class="p-2 m-1 bg-red-500 text-white text-sm rounded-full hover:bg-red-600 transition-colors shadow-lg"
                            title="Hapus Produk">
                            <i data-feather="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
                
                {{-- Konten Card (Minimalis) --}}
                <div class="p-3">
                    
                    {{-- Nama Produk (Tetap) --}}
                    <h3 class="text-base font-semibold text-gray-900 mb-1 truncate" title="{{ $item->nama }}">
                        {{ $item->nama }}
                    </h3>
                    
                    {{-- Kategori (DIPINDAHKAN ke atas Harga) --}}
                    <div class="mb-1 text-xs text-gray-500 truncate" title="Kategori: {{ $item->kategori->nama ?? 'Tidak Ada' }}">
                        {{ $item->kategori->nama ?? 'Non-Kategori' }}
                    </div>

                    {{-- Harga (Lebih besar dan mencolok) --}}
                    <div class="mt-2">
                        <span class="text-xl font-extrabold text-blue-500">
                            Rp{{ number_format($item->harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        @empty
            {{-- Empty State --}}
            <div class="col-span-full flex flex-col items-center justify-center py-12 text-gray-500">
                <div class="bg-gray-100 rounded-full p-6 mb-4">
                    <i data-feather="box" class="w-10 h-10 text-gray-400"></i>
                </div>
                <p class="text-l">Produk tidak ditemukan.</p>
            </div>
        @endforelse
    </div>

</div>

{{-- Bagian Paginasi --}}
@if($produk->hasPages())
    {{-- Menambahkan padding horizontal yang sama seperti container grid, dan margin-bottom (mb-6) --}}
    <div class="mt-6 px-4 py-3 bg-white border border-gray-200 rounded-lg mx-4 md:mx-6 lg:mx-8 mb-6"> 
        {{ $produk->links('vendor.pagination.tailwind') }}
    </div>
@endif


{{-- Script untuk Feather Icons dan Image Handler (Tetap) --}}
<script>
    // Fungsi untuk menangani ketika gambar berhasil dimuat
    function handleImageLoad(img) {
        const loadingDiv = img.parentNode.querySelector('.image-loading');
        if (loadingDiv) {
            loadingDiv.style.opacity = '0';
            setTimeout(() => {
                loadingDiv.style.display = 'none';
            }, 300);
        }
        img.style.opacity = '1';
        img.style.transition = 'opacity 0.3s ease';
    }
    
    // Fungsi untuk menangani ketika gambar gagal dimuat
    function handleImageError(img) {
        const loadingDiv = img.parentNode.querySelector('.image-loading');
        if (loadingDiv) {
            loadingDiv.innerHTML = '<div class="text-gray-400 text-xs text-center">Gambar<br>tidak tersedia</div>';
            loadingDiv.classList.remove('animate-spin');
        }
        img.style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
        
        // Cek gambar yang sudah dimuat sebelum script ini dijalankan
        document.querySelectorAll('.product-image').forEach(img => {
            if (img.complete && img.naturalHeight !== 0) {
                handleImageLoad(img);
            }
        });
    });
</script>

<style>
    /* Memastikan aspect ratio 1:1 untuk container gambar */
    .aspect-square {
        aspect-ratio: 1 / 1;
    }
    
    /* Fallback untuk browser yang tidak mendukung aspect-ratio */
    .aspect-square::before {
        content: '';
        display: block;
        padding-top: 100%;
    }
    
    .aspect-square > * {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
    
    /* Custom hover effects */
    .group:hover .group-hover\:scale-105 {
        transform: scale(1.05);
    }
    
    /* Loading animation */
    .image-loading {
        transition: opacity 0.3s ease;
    }
</style>