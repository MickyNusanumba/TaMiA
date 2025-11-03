{{-- =============================================== --}}
{{-- BAGIAN A: TABEL TRANSAKSI UNTUK DESKTOP (md:block) --}}
{{-- Fungsi Klik Pelanggan Sudah Ada di Sini --}}
{{-- =============================================== --}}
<div class="hidden md:block overflow-x-auto shadow-lg rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-blue-500">
            <tr>
                <th class="px-6 py-3 w-[15%] text-left text-xs font-medium text-gray-100 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 w-[30%] text-left text-xs font-medium text-gray-100 uppercase tracking-wider">Pelanggan</th>
                <th class="px-6 py-3 w-[15%] text-left text-xs font-medium text-gray-100 uppercase tracking-wider">Kasir</th>
                <th class="px-6 py-3 w-[15%] text-right text-xs font-medium text-gray-100 uppercase tracking-wider">Total</th>
                <th class="px-6 py-3 w-[15%] text-left text-xs font-medium text-gray-100 uppercase tracking-wider">Metode Pembayaran</th>
                <th class="px-6 py-3 w-[10%] text-right text-xs font-medium text-gray-100 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @php
                // Mapping nama membership ke kelas warna Tailwind CSS
                $membershipColors = [
                    'Bronze'   => 'bg-orange-200 text-orange-900',
                    'Silver'   => 'bg-gray-200 text-gray-800',
                    'Gold'     => 'bg-yellow-100 text-yellow-800',
                    'Platinum' => 'bg-indigo-100 text-indigo-800',
                ];
                // Warna default untuk membership baru
                $defaultMembershipColor = 'bg-blue-100 text-blue-800';
            @endphp
            @forelse($transaksi as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->locale('id')->isoFormat('D MMMM YYYY') }}</td>
                    
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        @if ($item->pelanggan)
                            {{-- FUNGSI KLIK PELANGGAN --}}
                            <a href="{{ route('pelanggan.show', $item->pelanggan->id) }}" class="font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                                {{ $item->pelanggan->nama }}
                            </a>
                            @if($item->pelanggan->membership)
                                <span class="ml-2 px-2 py-0.5 inline-flex items-center gap-1 text-xs leading-4 font-semibold rounded-full {{ $membershipColors[$item->pelanggan->membership->nama] ?? $defaultMembershipColor }}">
                                    <i data-feather="star" class="w-3 h-3"></i>
                                    {{ $item->pelanggan->membership->nama }}
                                </span>
                            @endif
                        @else
                            <span class="font-semibold text-gray-700">Pelanggan Tidak Tersedia</span>
                        @endif
                    </td>
                    
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $item->user->nama ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700 text-right">Rp{{ number_format($item->total, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            {{ strtolower($item->metode_pembayaran) == 'tunai' ? 'bg-green-100 text-green-800' : 
                            (strtolower($item->metode_pembayaran) == 'transfer' ? 'bg-blue-100 text-blue-800' : 
                            (strtolower($item->metode_pembayaran) == 'ewallet' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800')) }}">
                            {{ ucwords($item->metode_pembayaran ?? 'N/A') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('transaksi.show', $item->id) }}"
                                class="p-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition-colors"
                                title="Lihat Detail">
                                <i data-feather="eye" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <i data-feather="shopping-bag" class="w-12 h-12 text-gray-300 mb-2"></i>
                            <p>Data transaksi tidak ditemukan</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- =============================================== --}}
{{-- BAGIAN B: TABEL TRANSAKSI MINIMALIS UNTUK MOBILE (md:hidden) --}}
{{-- Fungsi Klik Pelanggan DIJAGA di Sini --}}
{{-- =============================================== --}}
<div class="md:hidden overflow-x-auto shadow-md rounded-lg">
    <table class="min-w-full divide-y divide-gray-200 bg-white">
        <thead class="bg-blue-500">
            <tr>
                <th class="p-2 text-left text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[120px]">Tanggal & Total</th>
                <th class="p-2 text-left text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[130px]">Pelanggan & Kasir</th>
                <th class="p-2 text-right text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[50px]">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-xs">
            @php
                // Palet Profesional & Modern untuk Mobile
                $membershipColors = [
                    'Bronze'   => 'bg-orange-300 text-orange-900',
                    'Silver'   => 'bg-slate-300 text-slate-800',
                    'Gold'     => 'bg-amber-300 text-amber-900',
                    'Platinum' => 'bg-violet-300 text-violet-900',
                ];
                // Warna default untuk membership baru
                $defaultMembershipColor = 'bg-blue-100 text-blue-800';
            @endphp
            @forelse($transaksi as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="p-2 whitespace-nowrap font-medium text-gray-900 min-w-[120px]">
                        <p>{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->locale('id')->isoFormat('D MMM YY') }}</p> 
                        <p class="font-bold text-gray-800 mt-0.5">Rp{{ number_format($item->total, 0, ',', '.') }}</p>
                        <p class="text-[10px] text-gray-500 truncate mt-0.5">
                            {{ ucwords($item->metode_pembayaran ?? 'N/A') }}
                        </p>
                    </td>
                    <td class="p-2 whitespace-nowrap text-gray-700 min-w-[130px]">
                        @if ($item->pelanggan)
                            {{-- FUNGSI KLIK PELANGGAN DI MOBILE --}}
                            <a href="{{ route('pelanggan.show', $item->pelanggan->id) }}" class="truncate font-semibold text-blue-600 hover:text-blue-800 transition-colors block">
                                {{ $item->pelanggan->nama }}
                            </a>
                            @if($item->pelanggan->membership)
                                <span class="px-1 py-0 inline-flex items-center gap-0.5 text-[10px] leading-4 font-semibold rounded-full {{ $membershipColors[$item->pelanggan->membership->nama] ?? $defaultMembershipColor }}">
                                    <i data-feather="star" class="w-2.5 h-2.5"></i>
                                    {{ $item->pelanggan->membership->nama }}
                                </span>
                            @endif
                        @else
                            <p class="truncate text-gray-800">Non-Member</p>
                        @endif
                        <p class="text-[10px] text-gray-500 truncate mt-0.5" title="Kasir: {{ $item->user->nama ?? 'N/A' }}">
                            Oleh: {{ $item->user->nama ?? 'N/A' }}
                        </p>
                    </td>
                    <td class="p-2 whitespace-nowrap text-right font-medium min-w-[50px]">
                        <a href="{{ route('transaksi.show', $item->id) }}"
                            class="p-1 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition-colors inline-block"
                            title="Detail">
                            <i data-feather="eye" class="w-3 h-3"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="p-6 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <i data-feather="shopping-bag" class="w-10 h-10 text-gray-300 mb-2"></i>
                            <p class="text-sm">Data transaksi tidak ditemukan</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination Transaksi --}}
@if($transaksi->hasPages())
    <div class="px-4 md:px-6 py-4 bg-white border-t rounded-b-lg shadow-lg">
        {{ $transaksi->appends(request()->except('page'))->links('vendor.pagination.tailwind') }}
    </div>
@endif

{{-- Script Feather Icons (Pastikan ini ada satu kali di akhir file Blade) --}}
<script>
    document.querySelectorAll('.pagination a').forEach(link => {
        link.classList.add('pagination-link');
    });

    if (typeof feather !== 'undefined') {
        feather.replace();
    }
</script>