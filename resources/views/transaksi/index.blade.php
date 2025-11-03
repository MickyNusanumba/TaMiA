@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-4 md:py-8">
    
    {{-- JUDUL Halaman --}}
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4 md:mb-6">Manajemen Transaksi</h1>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-200 text-green-800 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search Bar dan Tombol Tambah Transaksi --}}
    <div class="mb-4 md:mb-6 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4">
        {{-- Search Bar --}}
        <div class="relative flex-grow">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                <i data-feather="search" class="w-5 h-5"></i>
            </div>
            <input type="text"
                id="searchInput"
                name="search"
                placeholder="Cari pelanggan atau kasir..."
                value="{{ $search ?? '' }}"
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400"
                autocomplete="off"/>
        </div>

        {{-- Tombol untuk menambah transaksi baru --}}
        <a href="{{ route('transaksi.create') }}" 
           class="flex-shrink-0 px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 transition-colors shadow text-center font-medium flex items-center justify-center gap-2">
            <i data-feather="plus" class="w-4 h-4"></i>
            <span class="hidden sm:inline">Tambah Transaksi</span>
            <span class="sm:hidden">Tambah</span>
        </a>

        {{-- Tombol Filter (Mobile Only) --}}
        <button id="toggleFilterBtn" 
                class="md:hidden flex-shrink-0 px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors shadow flex items-center justify-center gap-2">
            <i data-feather="filter" class="w-4 h-4"></i>
            <span>Filter</span>
        </button>
    </div>
    
    <div class="flex flex-col md:flex-row gap-4 md:gap-6">

        {{-- Kolom Kiri: Tabel --}}
        <div class="flex-grow md:w-3/4 order-2 md:order-1">
            <div class="bg-white shadow-md rounded-lg" id="table-container">
                @include('transaksi.partials.table', ['transaksi' => $transaksi])
            </div>
        </div>

        {{-- Kolom Kanan: Filter dan Reset --}}
        <div class="md:w-1/4 order-1 md:order-2">
            {{-- Overlay untuk mobile --}}
            <div id="filterOverlay" class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-40 hidden"></div>
            
            {{-- Filter Container --}}
            <div id="filterContainer" 
                 class="bg-white p-4 md:p-6 rounded-lg shadow-md 
                        fixed md:relative inset-x-4 top-4 md:inset-auto md:top-auto 
                        z-50 md:z-auto max-h-[90vh] md:max-h-none overflow-y-auto 
                        hidden md:block">
                
                {{-- Header Filter (Mobile Only) --}}
                <div class="flex items-center justify-between mb-4 md:mb-0 md:hidden">
                    <h3 class="text-lg font-semibold text-gray-800">Filter Transaksi</h3>
                    <button id="closeFilterBtn" class="text-gray-500 hover:text-gray-700">
                        <i data-feather="x" class="w-6 h-6"></i>
                    </button>
                </div>

                <h3 class="hidden md:block text-xl font-semibold mb-4 text-gray-800">Filter Transaksi</h3>
                
                <div class="space-y-4">
                    {{-- Filter Metode Pembayaran --}}
                    <div>
                        <label for="paymentMethodFilter" class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                        <select id="paymentMethodFilter" name="metode_pembayaran"
                                class="w-full pl-4 pr-10 py-2 border border-gray-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                            <option value="">Semua Metode</option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method }}" @if(($paymentMethodFilter ?? '') == $method) selected @endif>
                                    {{ ucwords($method) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Tanggal --}}
                    <div class="space-y-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Transaksi</label>
                        <div>
                            <label for="dateFrom" class="block text-xs font-medium text-gray-500 mb-1">Tgl. Mulai</label>
                            <input type="date" 
                                id="dateFrom" 
                                name="date_from" 
                                value="{{ $dateFrom ?? '' }}"
                                class="w-full pl-4 pr-4 py-2 border border-gray-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                        </div>
                        <div>
                            <label for="dateTo" class="block text-xs font-medium text-gray-500 mb-1">Tgl. Selesai</label>
                            <input type="date" 
                                id="dateTo" 
                                name="date_to" 
                                value="{{ $dateTo ?? '' }}"
                                class="w-full pl-4 pr-4 py-2 border border-gray-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                        </div>
                    </div>
                </div>

                {{-- Tombol Reset Filter --}}
                <div class="mt-6 space-y-2">
                    <button id="resetFilterBtn" 
                            class="w-full px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors flex items-center justify-center gap-2">
                        <i data-feather="rotate-ccw" class="w-4 h-4"></i>
                        Reset Filter
                    </button>
                    
                    {{-- Tombol Tutup (Mobile Only) --}}
                    <button id="applyFilterBtn" 
                            class="md:hidden w-full px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 transition-colors flex items-center justify-center gap-2">
                        <i data-feather="check" class="w-4 h-4"></i>
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.29.0/dist/feather.min.js"></script>
<script src="{{ asset('js/transaksi.js') }}"></script>
@endsection