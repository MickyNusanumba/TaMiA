{{-- =============================================== --}}
{{-- BAGIAN A: TABEL UNTUK DESKTOP (md:block) --}}
{{-- =============================================== --}}
<div class="hidden md:block overflow-x-auto shadow-lg rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-blue-500">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[150px]">Nama</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[120px]">Nomor HP</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[200px]">Alamat</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-100 uppercase tracking-wider">Membership</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[100px]">Bergabung</th>
                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-100 uppercase tracking-wider">Aksi</th>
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
            @forelse($pelanggan as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    {{-- Nama --}}
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $item->nama }}</div>
                        <div class="text-xs text-gray-500">{{ $item->email ?? '-' }}</div>
                    </td>
                    {{-- Nomor HP --}}
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $item->nomor_hp ?? '-' }}
                    </td>
                    {{-- Alamat --}}
                    <td class="px-6 py-4 text-sm text-gray-500 truncate max-w-xs" title="{{ $item->alamat ?? '-' }}">
                        {{ $item->alamat ?? '-' }}
                    </td>

                    {{-- Membership --}}
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($item->membership)
                            {{-- PERUBAHAN: Kelas warna dinamis dengan ikon bintang --}}
                            <span class="px-2 inline-flex items-center gap-1 text-xs leading-5 font-semibold rounded-full {{ $membershipColors[$item->membership->nama] ?? $defaultMembershipColor }}">
                                <i data-feather="star" class="w-3 h-3"></i>
                                {{ $item->membership->nama }}
                            </span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                -
                            </span>
                        @endif
                    </td>
                    {{-- Bergabung --}}
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $item->created_at->format('d M Y') }}
                    </td>
                    {{-- Aksi --}}
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('pelanggan.show', $item->id) }}"
                                class="p-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition-colors"
                                title="Lihat Detail">
                                <i data-feather="eye" class="w-4 h-4"></i>
                            </a>
                            <button onclick='openEditModal({{ json_encode($item) }})'
                                class="p-2 bg-yellow-400 text-white rounded-full hover:bg-yellow-500 transition-colors"
                                title="Edit">
                                <i data-feather="edit-2" class="w-4 h-4"></i>
                            </button>
                            <button onclick='openDeleteModal({{ json_encode($item) }})'
                                class="p-2 bg-red-600 text-white rounded-full hover:bg-red-700 transition-colors"
                                title="Hapus">
                                <i data-feather="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <i data-feather="users" class="w-12 h-12 text-gray-300 mb-2"></i>
                            <p>Data pelanggan tidak ditemukan.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- =============================================== --}}
{{-- BAGIAN B: TABEL MINIMALIS UNTUK MOBILE (md:hidden) --}}
{{-- =============================================== --}}
<div class="md:hidden overflow-x-auto shadow-md rounded-lg">
    <table class="min-w-full divide-y divide-gray-200 bg-white">
        <thead class="bg-blue-500">
            <tr>
                <th class="p-2 text-left text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[130px]">Nama</th>
                <th class="p-2 text-left text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[70px]">Member</th>
                <th class="p-2 text-right text-xs font-medium text-gray-100 uppercase tracking-wider min-w-[80px]">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-xs">
            @php
                // Palet Profesional & Modern untuk Mobile
                $membershipColors = [
                    'Bronze'   => 'bg-orange-300 text-orange-900',    // Coklat oranye (Bronze)
                    'Silver'   => 'bg-slate-300 text-slate-800',      // Abu-abu kebiruan metalik
                    'Gold'     => 'bg-amber-300 text-amber-900',      // Emas yang lebih pekat
                    'Platinum' => 'bg-violet-300 text-violet-900',    // Ungu sebagai warna premium
                ];
                // Warna default untuk membership baru
                $defaultMembershipColor = 'bg-blue-100 text-blue-800';
            @endphp
            @forelse($pelanggan as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="p-2 whitespace-nowrap font-medium text-gray-900 min-w-[130px]">
                        <p class="truncate">{{ $item->nama }}</p>
                        <p class="text-[10px] text-gray-500 truncate mt-0.5">{{ $item->nomor_hp ?? $item->email ?? '-' }}</p>
                    </td>
                    <td class="p-2 whitespace-nowrap text-gray-700 min-w-[70px]">
                        @if($item->membership)
                            {{-- PERUBAHAN: Kelas warna dinamis dengan ikon bintang --}}
                            <span class="px-1 py-0 inline-flex items-center gap-0.5 text-[10px] leading-4 font-semibold rounded-full {{ $membershipColors[$item->membership->nama] ?? $defaultMembershipColor }}">
                                <i data-feather="star" class="w-2.5 h-2.5"></i>
                                {{ $item->membership->nama }}
                            </span>
                        @else
                            <span class="px-1 py-0 inline-flex text-[10px] leading-4 font-semibold rounded-full bg-gray-100 text-gray-800">
                                -
                            </span>
                        @endif
                    </td>
                    <td class="p-2 whitespace-nowrap text-right font-medium min-w-[80px]">
                        <div class="flex items-center justify-end gap-0.5">
                            <a href="{{ route('pelanggan.show', $item->id) }}"
                                class="p-1 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition-colors"
                                title="Detail">
                                <i data-feather="eye" class="w-3 h-3"></i>
                            </a>
                            <button onclick='openEditModal({{ json_encode($item) }})'
                                class="p-1 bg-yellow-400 text-white rounded-full hover:bg-yellow-500 transition-colors"
                                title="Edit">
                                <i data-feather="edit-2" class="w-3 h-3"></i>
                            </button>
                            <button onclick='openDeleteModal({{ json_encode($item) }})'
                                class="p-1 bg-red-600 text-white rounded-full hover:bg-red-700 transition-colors"
                                title="Hapus">
                                <i data-feather="trash-2" class="w-3 h-3"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="p-6 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <i data-feather="users" class="w-10 h-10 text-gray-300 mb-2"></i>
                            <p class="text-sm">Data pelanggan tidak ditemukan.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination Pelanggan --}}
@if($pelanggan->hasPages())
    <div class="px-4 md:px-6 py-4 bg-white border-t rounded-b-lg shadow-lg">
        {{ $pelanggan->appends(request()->except('page'))->links('vendor.pagination.tailwind') }}
    </div>
@endif