@extends('layouts.app')

@section('content')
{{-- Pembungkus luar yang mengatur lebar dan padding di tengah (max-w-4xl) --}}
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @php
        // Pastikan variabel $transaksi tersedia dan relasinya sudah di-load
        $subtotalKeseluruhan = $transaksi->detailTransaksi->sum('subtotal');
        $totalSetelahDiskon = $transaksi->total;
        $jumlahDiskon = $subtotalKeseluruhan - $totalSetelahDiskon;
        $jumlahDiskon = max(0, $jumlahDiskon); 
        $persenDiskon = $subtotalKeseluruhan > 0 ? ($jumlahDiskon / $subtotalKeseluruhan) * 100 : 0;
        $membership = $transaksi->pelanggan->membership ?? null;
        
        // Mapping nama membership ke tema warna
        $membershipThemes = [
            'Bronze' => [
                'badge' => 'bg-orange-200 text-orange-900',
                'icon' => 'text-orange-600',
            ],
            'Silver' => [
                'badge' => 'bg-gray-200 text-gray-800',
                'icon' => 'text-gray-600',
            ],
            'Gold' => [
                'badge' => 'bg-yellow-100 text-yellow-800',
                'icon' => 'text-yellow-600',
            ],
            'Platinum' => [
                'badge' => 'bg-indigo-100 text-indigo-800',
                'icon' => 'text-indigo-600',
            ],
        ];
        
        // Default theme untuk membership baru
        $defaultTheme = [
            'badge' => 'bg-blue-100 text-blue-800',
            'icon' => 'text-blue-600',
        ];
        
        // Ambil tema untuk membership ini
        $theme = $membership 
            ? ($membershipThemes[$membership->nama] ?? $defaultTheme)
            : $defaultTheme;
    @endphp

    {{-- CARD CONTAINER DENGAN BORDER, SHADOW, DAN SUDUT MELENGKUNG --}}
    <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
    
        {{-- Card Header: ID dan Waktu --}}
        <div class="px-6 pt-6 pb-4 bg-blue-600 text-white flex justify-between items-start relative"> 
            <div>
                <h1 class="text-xl font-bold">DETAIL TRANSAKSI</h1>
                <p class="text-sm mt-1">
                    ID Transaksi: #{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }} 
                </p>
                <p class="text-xs opacity-90">
                    {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->locale('id')->isoFormat('dddd, D MMMM YYYY') }} | {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->locale('id')->isoFormat('HH:mm:ss') }} WIB
                </p>
            </div>
            
            {{-- AREA TOMBOL: 'Kembali' (X) di kanan atas --}}
            <div class="flex items-center space-x-2">
                {{-- TOMBOL KEMBALI (IKON 'X' SAJA) | Mengarah ke /transaksi     --}}
                <a href="{{ url('/transaksi') }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white text-gray-800 rounded-full text-xs font-medium hover:bg-gray-100 transition-colors shadow-sm">
                    <span>Transaksi</span>
                    <i data-feather="x" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

        {{-- Informasi Pelanggan dan Kasir --}}
        <div class="p-6 border-b border-gray-200 grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
            {{-- Pelanggan --}}
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Pelanggan</p>
                <p class="font-semibold text-gray-900">
                    {{ $transaksi->pelanggan->nama ?? 'N/A (Non-Member)' }}
                </p>
                @if($membership)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold {{ $theme['badge'] }} mt-1">
                        <i data-feather="star" class="w-3 h-3 {{ $theme['icon'] }}"></i>
                        {{ $membership->nama }}
                    </span>
                @endif
                <p class="text-xs text-gray-500 mt-1">{{ $transaksi->pelanggan->email ?? 'N/A' }}</p>
            </div>
            
            {{-- Kasir --}}
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Dilayani Oleh</p>
                <p class="font-medium text-gray-900">{{ $transaksi->user->nama ?? 'N/A' }}</p>
                <p class="text-xs text-gray-500">{{ $transaksi->user->jabatan ?? 'Kasir' }}</p>
            </div>

            {{-- Metode Pembayaran --}}
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Pembayaran</p>
                @if($transaksi->metode_pembayaran == 'tunai')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i data-feather="dollar-sign" class="w-3 h-3 mr-1"></i> Tunai
                    </span>
                @elseif($transaksi->metode_pembayaran == 'transfer')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i data-feather="credit-card" class="w-3 h-3 mr-1"></i> Transfer
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                        <i data-feather="smartphone" class="w-3 h-3 mr-1"></i> E-Wallet
                    </span>
                @endif
            </div>
        </div>

        {{-- Detail Produk --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk ({{ $transaksi->detailTransaksi->count() }})</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($transaksi->detailTransaksi as $detail)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $detail->produk->nama ?? 'Produk Dihapus' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">Rp{{ number_format($detail->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $detail->jumlah }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 text-right">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-gray-500">Tidak ada produk dalam transaksi ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Ringkasan Pembayaran --}}
        <div class="p-6 bg-gray-50 border-t border-gray-200">
            <div class="grid grid-cols-2 gap-4">
                {{-- Kolom Kiri: Catatan Diskon --}}
                <div class="col-span-2 md:col-span-1">
                    {{-- Catatan Diskon --}}
                    <p class="mt-4 text-xs italic text-gray-500">
                        @if($jumlahDiskon > 0)
                            **Diskon ini dicatat berdasarkan status membership pelanggan saat transaksi dilakukan.**
                        @else
                            Pelanggan belum memenuhi syarat atau tidak memiliki diskon membership pada saat transaksi ini dilakukan.
                        @endif
                    </p>
                </div>
                
                {{-- Kolom Kanan: Total dan Tombol Cetak --}}
                <div class="col-span-2 md:col-span-1 space-y-2">
                    
                    {{-- Detail Subtotal dan Diskon --}}
                    <div class="flex justify-between text-sm font-medium text-gray-700">
                        <span>Subtotal:</span>
                        <span>Rp{{ number_format($subtotalKeseluruhan, 0, ',', '.') }}</span>
                    </div>

                    @if($jumlahDiskon > 0)
                    <div class="flex justify-between text-sm font-semibold text-red-600 border-b border-dashed border-red-200 pb-2">
                        <span>Diskon Membership ({{ number_format($persenDiskon, 1) }}%):</span>
                        <span>-Rp{{ number_format($jumlahDiskon, 0, ',', '.') }}</span>
                    </div>
                    @endif

                    {{-- Total Bayar --}}
                    <div class="flex justify-between items-center pt-2 border-t-2 border-blue-600">
                        <span class="text-lg font-bold text-gray-900">Total Bayar:</span>
                        <span class="text-2xl font-extrabold text-green-600">Rp{{ number_format($totalSetelahDiskon, 0, ',', '.') }}</span>
                    </div>
                    
                    {{-- TOMBOL CETAK (Di kanan bawah) --}}
                    <div class="text-right pt-4">
                        <a href="{{ route('transaksi.print', $transaksi->id) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors shadow-lg">
                            <i data-feather="printer" class="w-4 h-4 mr-2"></i>
                            Cetak
                        </a>
                    </div>

                </div>
            </div>
        </div>
        {{-- END CARD CONTAINER --}}
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.29.0/dist/feather.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        feather.replace();
    });
</script>
@endsection