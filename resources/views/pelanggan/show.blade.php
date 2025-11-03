@extends('layouts.app')

@section('content')
    {{-- Pembungkus luar yang mengatur lebar dan padding di tengah (max-w-4xl) --}}
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        @php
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
            $theme = isset($pelanggan->membership->nama) 
                ? ($membershipThemes[$pelanggan->membership->nama] ?? $defaultTheme)
                : $defaultTheme;
        @endphp
        
        {{-- CARD UTAMA: Informasi Pelanggan dan Statistik --}}
        {{-- H1 dan tombol X sekarang berada di dalam card ini --}}
        <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
        
            {{-- Card Header: Judul, Tombol Kembali, Nama Pelanggan & Membership --}}
            <div class="px-6 pt-6 pb-4 bg-blue-600 text-white flex justify-between items-start relative"> 
                
                {{-- Kiri: Judul H1 dan Nama Pelanggan --}}
                <div>
                    {{-- H1 dipindahkan ke sini --}}
                    <div class="flex items-center justify-between">
                        <h1 class="text-xl font-bold">DETAIL PELANGGAN</h1>
                    </div>
                    
                    <div class="flex items-center space-x-3 mt-4">
                        <h2 class="text-2xl font-bold">{{ $pelanggan->nama }}</h2>
                    </div>
                    {{-- Logika ID Pelanggan TIDAK DIUBAH --}}
                    <p class="text-sm opacity-90 mt-1">
                        ID Pelanggan: **#{{ str_pad($pelanggan->id, 6, '0', STR_PAD_LEFT) }}**
                    </p>
                </div>
                
                {{-- Kanan: Tombol Kembali (X) diposisikan di sudut kanan atas --}}
                <a href="#" onclick="history.back()"
                   class="inline-flex items-center p-2 bg-white text-gray-800 rounded-full text-xs font-medium hover:bg-gray-100 transition-colors shadow-sm absolute top-4 right-4">
                    <i data-feather="x" class="w-5 h-5"></i>
                </a>
            </div>

            {{-- Body Card: Detail Kontak dan Statistik --}}
            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6 text-sm border-b border-gray-200">
                
                {{-- Detail Kontak (Kolom 1) --}}
                <div class="col-span-1 space-y-4">
                    {{-- Email --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Email</p>
                        <p class="font-medium text-gray-900">{{ $pelanggan->email ?? '-' }}</p>
                    </div>
                    {{-- Nomor HP --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Nomor HP</p>
                        <p class="font-medium text-gray-900">{{ $pelanggan->nomor_hp ?? '-' }}</p>
                    </div>
                </div>

                {{-- Alamat & Membership (Kolom 2) --}}
                <div class="col-span-1 space-y-3">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Alamat</p>
                        <p class="font-medium text-gray-900 leading-relaxed">{{ $pelanggan->alamat ?? '-' }}</p>
                    </div>
                    
                    {{-- Badge Membership di bawah alamat --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Status Membership</p>
                        @if($pelanggan->membership)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold {{ $theme['badge'] }}">
                                <i data-feather="star" class="w-3 h-3 {{ $theme['icon'] }}"></i>
                                {{ $pelanggan->membership->nama }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                <i data-feather="user-x" class="w-3 h-3 text-gray-500"></i>
                                Non-Member
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Statistik Penting (Kolom 3) --}}
                <div class="col-span-1 space-y-4 pt-4 md:pt-0 border-t md:border-t-0 md:border-l border-gray-100 md:pl-6">
                    {{-- Total Transaksi --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase mb-1">Total Transaksi</p>
                        <div class="flex justify-between items-center">
                            <p class="text-xl font-extrabold text-blue-600">{{ $jumlahTransaksi }} <span class="text-xs font-normal text-gray-500">kali</span></p>
                            <div class="p-2 bg-blue-100 rounded-full text-blue-600">
                                <i data-feather="shopping-cart" class="w-5 h-5"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Total Belanja --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase mb-1">Total Akumulasi Belanja</p>
                        <div class="flex justify-between items-center">
                            <p class="text-xl font-extrabold text-green-600">Rp{{ number_format($totalAkumulasiTransaksi ?? 0, 0, ',', '.') }}</p>
                            <div class="p-2 bg-green-100 rounded-full text-green-600">
                                <i data-feather="dollar-sign" class="w-5 h-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="my-8"></div> {{-- Spacer --}}

        {{-- CARD RIWAYAT TRANSAKSI --}}
        <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h2 class="text-xl font-bold text-gray-900">Riwayat Transaksi Terakhir</h2>
                <p class="text-sm text-gray-500">{{ $jumlahTransaksi }} total transaksi tercatat</p>
            </div>
            
            @if($riwayatTransaksi->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID & Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Detail Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pembayaran</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($riwayatTransaksi as $transaksi)
                                <tr class="hover:bg-blue-50/50 cursor-pointer transition-colors" 
                                    onclick="window.location.href = '{{ route('transaksi.show', $transaksi->id) }}'">
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <p class="font-semibold text-blue-600">#{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</p>
                                        <p class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-700">
                                        Rp {{ number_format($transaksi->total, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        @foreach($transaksi->detailTransaksi->take(2) as $detail)
                                            <p class="text-xs text-gray-600 truncate max-w-xs">
                                                {{ $detail->produk->nama ?? 'Produk Dihapus' }} <span class="font-medium">({{ $detail->jumlah }}x)</span>
                                            </p>
                                        @endforeach
                                        
                                        @if($transaksi->detailTransaksi->count() > 2)
                                            <p class="text-xs font-semibold text-gray-500 mt-0.5">
                                                +{{ $transaksi->detailTransaksi->count() - 2 }} item lainnya
                                            </p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @php
                                            $method = strtolower($transaksi->metode_pembayaran);
                                            $class = '';
                                            $icon = '';
                                            if ($method === 'tunai') {
                                                $class = 'bg-green-100 text-green-800';
                                                $icon = 'dollar-sign';
                                            } elseif ($method === 'transfer') {
                                                $class = 'bg-blue-100 text-blue-800';
                                                $icon = 'credit-card';
                                            } else {
                                                $class = 'bg-purple-100 text-purple-800';
                                                $icon = 'smartphone';
                                            }
                                        @endphp
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $class }} items-center gap-1">
                                            <i data-feather="{{ $icon }}" class="w-3 h-3"></i>
                                            {{ ucfirst($transaksi->metode_pembayaran) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <i data-feather="chevron-right" class="w-5 h-5 text-blue-500 inline-block"></i>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12 text-gray-500">
                    <i data-feather="inbox" class="w-12 h-12 mx-auto text-gray-300 mb-4"></i>
                    <p class="text-lg font-medium">Belum ada riwayat transaksi</p>
                    <p class="text-sm">Pelanggan ini belum melakukan pembelian apapun.</p>
                </div>
            @endif
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.29.0/dist/feather.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        feather.replace();
    });
</script>
@endsection