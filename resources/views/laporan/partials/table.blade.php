{{-- Tabel untuk Desktop --}}
<div class="hidden md:block overflow-x-auto shadow-lg rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-blue-500">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-100 uppercase tracking-wider">No.</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-100 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-100 uppercase tracking-wider">Pelanggan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-100 uppercase tracking-wider">Membership</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-100 uppercase tracking-wider">Metode Pembayaran</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-100 uppercase tracking-wider">Total Harga</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($transaksis as $transaksi)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    {{ ($transaksis->currentPage() - 1) * $transaksis->perPage() + $loop->iteration }}
                </td>
                
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    @php
                        \Carbon\Carbon::setLocale('id');
                    @endphp
                    {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('d F Y') }}
                </td>
                
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    {{-- DIJAGA AGAR BISA DIKLIK --}}
                    @if ($transaksi->pelanggan)
                        <a href="{{ route('pelanggan.show', $transaksi->pelanggan->id) }}" class="font-medium text-blue-600 hover:text-blue-800 transition-colors">
                            {{ $transaksi->pelanggan->nama }}
                        </a>
                    @else
                        -
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    {{ $transaksi->pelanggan->membership->nama ?? '-' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                        {{ $transaksi->metode_pembayaran == 'tunai' ? 'bg-green-100 text-green-800' : 
                            ($transaksi->metode_pembayaran == 'transfer' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800') }}">
                        {{ ucfirst($transaksi->metode_pembayaran == 'ewallet' ? 'E-Wallet' : $transaksi->metode_pembayaran) }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-right text-green-600">
                    Rp {{ number_format($transaksi->total, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                    <div class="flex flex-col items-center">
                        <i data-feather="shopping-bag" class="w-12 h-12 text-gray-300 mb-2"></i>
                        <p>Data transaksi tidak ditemukan, sesuaikan lagi filter anda.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>


{{-- Tabel Minimalis untuk Mobile (Nomor di Kiri) --}}
<div class="md:hidden overflow-x-auto shadow-md rounded-lg">
    <table class="min-w-full divide-y divide-gray-200 bg-white">
        <thead class="bg-blue-500">
            <tr>
                {{-- No. di Kolom Pertama (Kiri) --}}
                <th class="p-2 text-left text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[50px]">No.</th> 
                {{-- Tanggal & Total di Kolom Kedua --}}
                <th class="p-2 text-left text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[120px]">Tanggal & Total</th>
                {{-- Pelanggan & Metode di Kolom Ketiga --}}
                <th class="p-2 text-left text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[130px]">Pelanggan & Metode</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-xs">
            @forelse ($transaksis as $transaksi)
                @php
                    \Carbon\Carbon::setLocale('id');
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                    
                    {{-- Kolom 1: Nomor Urut (Dipindahkan ke Kiri) --}}
                    <td class="p-2 whitespace-nowrap text-left font-medium min-w-[50px]">
                        <span class="text-gray-900 font-bold">
                            #{{ ($transaksis->currentPage() - 1) * $transaksis->perPage() + $loop->iteration }}
                        </span>
                    </td>

                    {{-- Kolom 2: Tanggal & Total --}}
                    <td class="p-2 whitespace-nowrap font-medium text-gray-900 min-w-[120px]">
                        <p>{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('d M Y') }}</p> 
                        <p class="font-bold text-green-600 mt-0.5">Rp{{ number_format($transaksi->total, 0, ',', '.') }}</p>
                        <p class="text-[10px] text-gray-500 mt-0.5">
                            {{ $transaksi->pelanggan->membership->nama ?? 'Non-Member' }}
                        </p>
                    </td>

                    {{-- Kolom 3: Pelanggan & Metode Pembayaran --}}
                    <td class="p-2 whitespace-nowrap text-gray-700 min-w-[130px]">
                        @if ($transaksi->pelanggan)
                            {{-- FUNGSI KLIK PELANGGAN DI MOBILE --}}
                            <a href="{{ route('pelanggan.show', $transaksi->pelanggan->id) }}" class="truncate font-semibold text-blue-600 hover:text-blue-800 transition-colors block">
                                {{ $transaksi->pelanggan->nama }}
                            </a>
                        @else
                            <p class="truncate text-gray-800">-</p>
                        @endif
                        <span class="px-1 py-0 inline-flex text-[10px] leading-4 font-semibold rounded-full 
                            {{ $transaksi->metode_pembayaran == 'tunai' ? 'bg-green-100 text-green-800' : 
                            ($transaksi->metode_pembayaran == 'transfer' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800') }} mt-1">
                            {{ ucfirst($transaksi->metode_pembayaran == 'ewallet' ? 'E-Wallet' : $transaksi->metode_pembayaran) }}
                        </span>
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


{{-- Pagination (TANPA JARAK DENGAN DATA TERBAWAH) --}}
@if($transaksis->hasPages())
    <div class="px-4 md:px-6 py-4 bg-white border-t rounded-b-lg shadow-lg">
        {{ $transaksis->appends(request()->except('page'))->links('vendor.pagination.tailwind') }}
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.pagination a').forEach(link => {
            link.classList.add('pagination-link');
        });
        
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    });
</script>