{{-- Container untuk Card Grid (4 kolom, jarak atas 8, padding horizontal 4, dan JARAK BAWAH 8) --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8 px-4 mb-8" id="kategoriCardContainer">
    
    @forelse($kategoris as $item)
        {{-- Setiap Kategori adalah Card (TETAP SAMA) --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">
            <div class="p-4 flex flex-col h-full">
                
                {{-- Header Card (Nama Kategori & ID) --}}
                <div class="flex justify-between items-start border-b pb-3 mb-3">
                    <h3 class="text-lg font-extrabold text-blue-500 leading-snug break-words pr-3">{{ $item->nama }}</h3>
                    <span class="text-xs font-semibold text-blue-600 bg-blue-100 px-3 py-1 rounded-full flex-shrink-0">
                        #{{ $item->id }}
                    </span>
                </div>
                
                {{-- Body Card (Deskripsi & Tanggal) --}}
                <div class="flex-grow space-y-3 mb-4">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Deskripsi</p>
                        <p class="text-sm text-gray-700 line-clamp-2 overflow-hidden">
                            {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}
                        </p>
                    </div>
                    
                    <div class="flex items-center text-xs text-gray-500 pt-1 border-t border-dashed">
                        <i data-feather="calendar" class="w-3 h-3 mr-1.5"></i>
                        Dibuat: <span class="ml-1 font-medium text-gray-600">{{ $item->created_at->format('d M Y') }}</span>
                    </div>
                </div>
                
                {{-- Footer Card (Aksi) --}}
                <div class="flex justify-around gap-2 mt-auto pt-3 border-t">
                    {{-- Tombol Lihat Detail --}}
                    <button
                        onclick="openDetailModal('{{ route('kategori.show', $item->id) }}')"
                        class="p-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-md flex-1"
                        title="Lihat Detail Kategori">
                        <i data-feather="eye" class="w-5 h-5 mx-auto"></i>
                    </button>
                    
                    {{-- Tombol Edit --}}
                    <button
                        onclick="openEditModal({{ json_encode($item) }})"
                        class="p-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors shadow-md flex-1"
                        title="Edit Kategori">
                        <i data-feather="edit" class="w-5 h-5 mx-auto"></i>
                    </button>
                    
                    {{-- Tombol Hapus --}}
                    <button
                        onclick="openDeleteModal('{{ route('kategori.destroy', $item->id) }}', '{{ $item->nama }}')"
                        class="p-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md flex-1"
                        title="Hapus Kategori">
                        <i data-feather="trash-2" class="w-5 h-5 mx-auto"></i>
                    </button>
                </div>
            </div>
        </div>
    @empty
        {{-- Card Kosong / Empty State (Perbaikan: HILANGKAN bg-white dan shadow-lg) --}}
        <div class="col-span-full py-12 text-center text-gray-500 flex flex-col items-center justify-center">
            <i data-feather="tag" class="w-16 h-16 text-gray-300 mb-3"></i>
            <p>Tidak ada kategori yang ditemukan</p>
        </div>
    @endforelse
</div>


{{-- Bagian Paginasi (TETAP SAMA) --}}
@if($kategoris->hasPages())
    <div class="px-4 py-4 bg-white border-t rounded-b-xl mt-6 shadow-lg mb-8">
        {{ $kategoris->links('vendor.pagination.tailwind') }}
    </div>
@endif

<script>
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
</script>