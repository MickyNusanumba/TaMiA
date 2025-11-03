{{-- Container utama --}}
<div class="px-4 md:px-6 lg:px-8 mt-6 mb-6">

    {{-- Grid Layout Membership --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @php
            // Mapping nama membership ke tema warna
            $membershipThemes = [
                'Bronze' => [
                    'border' => 'border-orange-500',
                    'badge' => 'bg-orange-200 text-orange-900',
                    'icon' => 'text-orange-600',
                    'button' => 'bg-orange-600 hover:bg-orange-700 shadow-orange-200',
                ],
                'Silver' => [
                    'border' => 'border-slate-400',
                    'badge' => 'bg-slate-300 text-slate-800',
                    'icon' => 'text-slate-600',
                    'button' => 'bg-slate-600 hover:bg-slate-700 shadow-slate-200',
                ],
                'Gold' => [
                    'border' => 'border-yellow-500',
                    'badge' => 'bg-yellow-100 text-yellow-800',
                    'icon' => 'text-yellow-600',
                    'button' => 'bg-yellow-600 hover:bg-yellow-700 shadow-yellow-200',
                ],
                'Platinum' => [
                    'border' => 'border-indigo-500',
                    'badge' => 'bg-indigo-100 text-indigo-800',
                    'icon' => 'text-indigo-600',
                    'button' => 'bg-indigo-600 hover:bg-indigo-700 shadow-indigo-200',
                ],
            ];
            
            // Default theme untuk membership baru
            $defaultTheme = [
                'border' => 'border-blue-600',
                'badge' => 'bg-blue-100 text-blue-800',
                'icon' => 'text-blue-600',
                'button' => 'bg-blue-600 hover:bg-blue-700 shadow-blue-200',
            ];
        @endphp

        @forelse($memberships as $item)
            @php
                // Ambil tema untuk membership ini
                $theme = $membershipThemes[$item->nama] ?? $defaultTheme;
            @endphp

            {{-- Card Membership dengan outline yang lebih elegan --}}
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-200">
                
                {{-- Header Card (Nama Membership) dengan warna dinamis --}}
                <div class="border-t-4 {{ $theme['border'] }} px-5 pt-4 pb-2">
                    <div class="flex items-center gap-2">
                        <i data-feather="star" class="w-5 h-5 {{ $theme['icon'] }}"></i>
                        <h3 class="text-lg font-bold text-gray-800 truncate" title="{{ $item->nama }}">
                            {{ $item->nama }}
                        </h3>
                    </div>
                </div>
                
                {{-- Konten Card --}}
                <div class="p-5 pt-3">
                    
                    {{-- Diskon & Minimal Transaksi (Grouping Info Utama) --}}
                    <div class="flex flex-col space-y-2 mb-4">
                        {{-- Diskon dengan warna tema --}}
                        <div class="flex items-center justify-between border-b pb-2">
                            <span class="text-sm font-medium text-gray-600">Diskon</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-sm font-semibold {{ $theme['badge'] }}">
                                {{ $item->diskon }}%
                            </span>
                        </div>

                        {{-- Minimal Transaksi --}}
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-600">Minimal Transaksi</span>
                            <span class="text-base font-bold {{ $theme['icon'] }}">
                                Rp {{ number_format($item->minimal_transaksi, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    
                    <hr class="my-3 -mx-5 border-gray-100" /> {{-- Garis pemisah --}}

                    {{-- Detail Tanggal (Bagian Body Card Sesuai Referensi) --}}
                    <div class="text-xs text-gray-400 mt-3 flex justify-between">
                        {{-- Asumsi ada field created_at dan updated_at --}}
                        <div>Dibuat: {{ optional($item->created_at)->format('d M Y') ?? '-' }}</div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex items-stretch gap-2 mt-4 pt-4 border-t border-gray-100 -mx-5 px-5">
                        {{-- Detail (Dibuat full-width) --}}
                        <a href="{{ route('membership.show', $item->id) }}"
                            class="flex-1 px-3 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center shadow-md shadow-blue-200">
                            <i data-feather="eye" class="w-4 h-4 mr-2"></i>
                            Lihat Detail
                        </a>

                        {{-- Edit & Hapus (Dibuat lebih kecil) --}}
                        <button onclick='openEditModal(@json($item))'
                            class="p-2.5 bg-yellow-400 text-white text-xs rounded-lg hover:bg-yellow-500 transition-colors flex items-center justify-center"
                            title="Edit">
                            <i data-feather="edit" class="w-4 h-4"></i>
                        </button>

                        <button onclick='openDeleteModal(@json($item))'
                            class="p-2.5 bg-red-500 text-white text-xs rounded-lg hover:bg-red-600 transition-colors flex items-center justify-center"
                            title="Hapus">
                            <i data-feather="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            {{-- Empty State DENGAN PERBAIKAN: Hilangkan properti kartu (bg-white, shadow-lg, border) dan gabungkan kelas --}}
            <div class="col-span-full flex flex-col items-center justify-center py-12 text-gray-500">
                <div class="bg-gray-100 rounded-full p-4 mb-3">
                    <i data-feather="star" class="w-8 h-8 text-gray-400"></i>
                </div>
                <p>Data membership tidak ditemukan.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- Bagian Paginasi --}}
@if($memberships->hasPages())
    <div class="mt-6 px-4 py-3 bg-white border border-gray-200 rounded-lg mx-4 md:mx-6 lg:mx-8 shadow-sm">
        {{ $memberships->links('vendor.pagination.tailwind') }}
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    });
</script>