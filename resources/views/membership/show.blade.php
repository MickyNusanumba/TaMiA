@extends('layouts.app') {{-- Sesuaikan dengan layout Anda --}}

@section('content')
{{-- Pembungkus luar yang mengatur lebar dan padding di tengah (max-w-4xl) --}}
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- CARD UTAMA: Informasi Detail Membership --}}
    <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden mb-6">
    
        {{-- Card Header: Judul & Tombol Kembali --}}
        <div class="px-6 pt-6 pb-4 bg-blue-600 text-white flex justify-between items-start relative"> 
            
            {{-- Kiri: Judul H1 dan Nama Membership --}}
            <div>
                <h1 class="text-xl font-bold">DETAIL MEMBERSHIP</h1>
                
                <div class="flex items-center space-x-3 mt-4">
                    <i data-feather="award" class="w-7 h-7"></i>
                    <h2 class="text-2xl font-bold">{{ $membership->nama }}</h2>
                </div>
                
                <p class="text-sm opacity-90 mt-1">
                    Informasi lengkap tingkatan membership.
                </p>
            </div>
            
            {{-- Kanan: Tombol Kembali diposisikan di sudut kanan atas --}}
            <a href="{{ route('membership.index') }}" 
               class="inline-flex items-center p-2 bg-white text-gray-800 rounded-full text-xs font-medium hover:bg-gray-100 transition-colors shadow-sm absolute top-4 right-4"
               title="Kembali ke Daftar Membership">
                <i data-feather="x" class="w-5 h-5"></i>
            </a>
        </div>

        {{-- Card Body: Informasi Benefit dan Syarat --}}
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
            
            {{-- Blok 1: Benefit --}}
            <div class="col-span-1 space-y-4">
                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider border-b pb-2 mb-2">Benefit</h3>
                
                {{-- Benefit Diskon --}}
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-700 flex items-center gap-2">
                        <i data-feather="percent" class="w-5 h-5 text-amber-500"></i> **Persentase Diskon**
                    </p>
                    <span class="text-xl font-bold text-green-600">{{ $membership->diskon }}%</span>
                </div>
                
                {{-- Elemen Status yang Dihapus berada di sini sebelumnya --}}

            </div>

            {{-- Blok 2: Syarat & Penjelasan --}}
            <div class="col-span-1 space-y-4 pt-4 md:pt-0 border-t md:border-t-0 md:border-l border-gray-100 md:pl-6">
                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider border-b pb-2 mb-2">Syarat Pencapaian</h3>

                {{-- Minimal Transaksi --}}
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-700 flex items-center gap-2">
                        <i data-feather="trending-up" class="w-5 h-5 text-red-500"></i> Minimal Akumulasi Transaksi
                    </p>
                    <span class="text-lg font-bold text-gray-900">Rp {{ number_format($membership->minimal_transaksi, 0, ',', '.') }}</span>
                </div>
                
                {{-- Penjelasan --}}
                <div class="pt-2">
                    <p class="text-xs text-gray-500 italic leading-relaxed">
                        <i data-feather="info" class="w-3 h-3 inline mr-1 text-gray-400"></i> 
                        Pelanggan harus memiliki akumulasi total belanja sebesar 
                        <span class="font-semibold text-gray-700">Rp {{ number_format($membership->minimal_transaksi, 0, ',', '.') }}</span> 
                        untuk secara otomatis dipromosikan ke tingkat membership 
                        <span class="font-semibold text-blue-600">{{ $membership->nama }}</span>.
                    </p>
                </div>

            </div>
        </div>
    </div>
    
    {{-- CARD DAFTAR PELANGGAN --}}
    <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i data-feather="users" class="w-5 h-5 text-gray-500"></i> Pelanggan ({{ $pelanggan->count() }})
            </h2>
            <p class="text-sm text-gray-500">Daftar pelanggan yang telah mencapai tingkat membership ini.</p>
        </div>

        <div class="p-4">
            @if($pelanggan->isEmpty())
                <div class="text-center py-10 text-gray-500">
                    <i data-feather="inbox" class="w-12 h-12 mx-auto text-gray-300 mb-4"></i>
                    <p class="text-lg font-medium">Tidak ada pelanggan</p>
                    <p class="text-sm">Belum ada pelanggan yang mencapai tingkat membership ini.</p>
                </div>
            @else
                <ul class="divide-y divide-gray-200">
                    @foreach($pelanggan as $p)
                    <li class="py-3 px-2 hover:bg-gray-50 transition-colors flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-500 text-white rounded-full w-10 h-10 flex items-center justify-center text-lg font-bold flex-shrink-0">
                                {{ strtoupper(substr($p->nama, 0, 1)) }}
                            </div>
                            <div>
                                <a href="{{ route('pelanggan.show', $p->id) }}" class="text-gray-900 hover:text-blue-600 font-medium transition-colors">{{ $p->nama }}</a>
                                <p class="text-sm text-gray-500">{{ $p->email ?? $p->nomor_hp ?? 'No contact info' }}</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('pelanggan.show', $p->id) }}" title="Lihat Detail Pelanggan" 
                               class="text-blue-500 hover:text-blue-700 transition-colors p-2 rounded-full hover:bg-blue-50">
                                <i data-feather="arrow-right" class="w-4 h-4 inline-block"></i>
                            </a>
                        </div>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.29.0/dist/feather.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        feather.replace();
    });
</script>
@endsection