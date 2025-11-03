<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="flex bg-gray-100 min-h-screen font-sans">

    {{-- Mobile Menu Button --}}
    <button id="mobileMenuBtn" class="lg:hidden fixed top-4 left-4 z-50 p-2 rounded-lg bg-blue-600 text-white shadow-lg">
        <i data-feather="menu" class="h-6 w-6"></i>
    </button>

    {{-- Overlay --}}
    <div id="overlay" class="lg:hidden fixed inset-0 bg-black/50 z-30 hidden"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" class="w-64 h-screen fixed shadow-2xl bg-white/95 backdrop-blur-xl text-gray-800 flex flex-col z-40 transition-transform duration-300 -translate-x-full lg:translate-x-0 border-r border-white/20"> 
        {{-- Close Button (Mobile Only) --}}
        <button id="closeSidebarBtn" class="lg:hidden absolute top-4 right-4 p-2 rounded-lg hover:bg-white/50 backdrop-blur-sm transition-colors">
            <i data-feather="x" class="h-6 w-6 text-gray-600"></i>
        </button>

        <div class="p-6 flex flex-col items-center border-b bg-blue-600 backdrop-blur-md">
            <div class="w-12 h-12 bg-white/30 backdrop-blur-md rounded-xl flex items-center justify-center mb-3 shadow-lg border border-white/40">
                <svg class="w-7 h-7 text-white drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                    <polyline stroke-linecap="round" stroke-linejoin="round" stroke-width="2" points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
            </div>
            <h1 class="text-xl font-bold text-white drop-shadow-md">SLPSC</h1>
            <p class="text-xs text-white/90 text-center mt-1 drop-shadow">Sistem Loyalitas Pelanggan<br/>Sebelas Coffee</p>
        </div>
        
        {{-- Navigasi Utama --}}
        <nav class="mt-4 flex flex-col gap-1 px-3 overflow-y-auto flex-1"> 
            
            {{-- Menu Utama --}}
            <div class="mb-5">
                <p class="px-3 mb-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Menu Utama</p>
                
                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group relative backdrop-blur-sm border border-transparent shadow-transparent
                            {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-500/20 to-blue-600/20 text-blue-600 font-semibold !shadow-lg !border-blue-200/50 border-l-4 !border-l-blue-600 pl-2' : 'text-gray-600 hover:bg-white/60 hover:!shadow-md hover:!border-gray-200/50 border-l-4' }}">
                    <i data-feather="grid" class="mr-3 h-[18px] w-[18px] {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-500' }} transition-colors flex-shrink-0"></i>
                    <span class="text-sm">Dashboard</span>
                </a>

                {{-- Transaksi --}}
                <a href="{{ route('transaksi.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group relative backdrop-blur-sm border border-transparent shadow-transparent
                            {{ request()->routeIs('transaksi.*') ? 'bg-gradient-to-r from-blue-500/20 to-blue-600/20 text-blue-600 font-semibold !shadow-lg !border-blue-200/50 border-l-4 !border-l-blue-600 pl-2' : 'text-gray-600 hover:bg-white/60 hover:!shadow-md hover:!border-gray-200/50 border-l-4' }}">
                    <i data-feather="shopping-cart" class="mr-3 h-[18px] w-[18px] {{ request()->routeIs('transaksi.*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-emerald-500' }} transition-colors flex-shrink-0"></i>
                    <span class="text-sm">Transaksi</span>
                </a>

                {{-- Laporan --}}
                <a href="{{ route('laporan.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group relative backdrop-blur-sm border border-transparent shadow-transparent
                         {{ request()->routeIs('laporan.*') ? 'bg-gradient-to-r from-blue-500/20 to-blue-600/20 text-blue-600 font-semibold !shadow-lg !border-blue-200/50 border-l-4 !border-l-blue-600 pl-2' : 'text-gray-600 hover:bg-white/60 hover:!shadow-md hover:!border-gray-200/50 border-l-4' }}">
                    <i data-feather="bar-chart-2" class="mr-3 h-[18px] w-[18px] {{ request()->routeIs('laporan.*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-purple-500' }} transition-colors flex-shrink-0"></i>
                    <span class="text-sm">Laporan</span>
                </a>
            </div>

            {{-- Manajemen Produk --}}
            <div class="mb-5">
                <p class="px-3 mb-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Manajemen Produk</p>
                
                {{-- Produk --}}
                <a href="{{ route('produk.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group relative backdrop-blur-sm border border-transparent shadow-transparent
                            {{ request()->routeIs('produk.*') ? 'bg-gradient-to-r from-blue-500/20 to-blue-600/20 text-blue-600 font-semibold !shadow-lg !border-blue-200/50 border-l-4 !border-l-blue-600 pl-2' : 'text-gray-600 hover:bg-white/60 hover:!shadow-md hover:!border-gray-200/50 border-l-4' }}">
                    <i data-feather="box" class="mr-3 h-[18px] w-[18px] {{ request()->routeIs('produk.*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-orange-500' }} transition-colors flex-shrink-0"></i>
                    <span class="text-sm">Produk</span>
                </a>

                {{-- Kategori --}}
                <a href="{{ route('kategori.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group relative backdrop-blur-sm border border-transparent shadow-transparent
                            {{ request()->routeIs('kategori.*') ? 'bg-gradient-to-r from-blue-500/20 to-blue-600/20 text-blue-600 font-semibold !shadow-lg !border-blue-200/50 border-l-4 !border-l-blue-600 pl-2' : 'text-gray-600 hover:bg-white/60 hover:!shadow-md hover:!border-gray-200/50 border-l-4' }}">
                    <i data-feather="tag" class="mr-3 h-[18px] w-[18px] {{ request()->routeIs('kategori.*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-pink-500' }} transition-colors flex-shrink-0"></i>
                    <span class="text-sm">Kategori</span>
                </a>
            </div>

            {{-- Manajemen Pelanggan --}}
            <div class="mb-5">
                <p class="px-3 mb-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Manajemen Pelanggan</p>
                
                {{-- Pelanggan --}}
                <a href="{{ route('pelanggan.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group relative backdrop-blur-sm border border-transparent shadow-transparent
                            {{ request()->routeIs('pelanggan.*') ? 'bg-gradient-to-r from-blue-500/20 to-blue-600/20 text-blue-600 font-semibold !shadow-lg !border-blue-200/50 border-l-4 !border-l-blue-600 pl-2' : 'text-gray-600 hover:bg-white/60 hover:!shadow-md hover:!border-gray-200/50 border-l-4' }}">
                    <i data-feather="users" class="mr-3 h-[18px] w-[18px] {{ request()->routeIs('pelanggan.*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-teal-500' }} transition-colors flex-shrink-0"></i>
                    <span class="text-sm">Pelanggan</span>
                </a>
                
                {{-- Membership --}}
                <a href="{{ route('membership.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group relative backdrop-blur-sm border border-transparent shadow-transparent
                            {{ request()->routeIs('membership.*') ? 'bg-gradient-to-r from-blue-500/20 to-blue-600/20 text-blue-600 font-semibold !shadow-lg !border-blue-200/50 border-l-4 !border-l-blue-600 pl-2' : 'text-gray-600 hover:bg-white/60 hover:!shadow-md hover:!border-gray-200/50 border-l-4' }}">
                    <i data-feather="star" class="mr-3 h-[18px] w-[18px] {{ request()->routeIs('membership.*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-yellow-500' }} transition-colors flex-shrink-0"></i>
                    <span class="text-sm">Membership</span>
                </a>
            </div>

            {{-- Sistem --}}
            @if(Auth::user()->role === 'admin')
            <div class="mb-5">
                <p class="px-3 mb-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sistem</p>
                
                {{-- User - Only visible for admin --}}
                <a href="/users"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group relative backdrop-blur-sm border border-transparent shadow-transparent
                             {{ request()->is('users') ? 'bg-gradient-to-r from-blue-500/20 to-blue-600/20 text-blue-600 font-semibold !shadow-lg !border-blue-200/50 border-l-4 !border-l-blue-600 pl-2' : 'text-gray-600 hover:bg-white/60 hover:!shadow-md hover:!border-gray-200/50 border-l-4' }}">
                    <i data-feather="user" class="mr-3 h-[18px] w-[18px] {{ request()->is('users') ? 'text-blue-600' : 'text-gray-400 group-hover:text-indigo-500' }} transition-colors flex-shrink-0"></i>
                    <span class="text-sm">User</span>
                </a>
            </div>
            @endif
        </nav>
    </aside>

    {{-- Top Navigation Bar --}}
    <header class="fixed top-0 right-0 left-0 bg-white shadow-md z-20 h-16 lg:pl-64 border-b border-gray-200">
        <div class="h-full px-4 sm:px-6 flex items-center justify-end">
            {{-- User Info & Logout --}}
            <div class="flex items-center gap-2 sm:gap-4 relative">
                <button id="userInfoBtn" class="flex items-center hover:bg-gray-50 rounded-lg px-2 sm:px-3 py-2 transition-colors duration-200">
                    <div class="relative w-9 h-9 sm:w-10 sm:h-10 mr-2 sm:mr-3">
                        @if(Auth::user()->image)
                            <img src="{{ asset('storage/' . Auth::user()->image) }}"
                                alt="{{ Auth::user()->nama }}" 
                                class="h-9 w-9 sm:h-10 sm:w-10 object-cover rounded-full border-2 border-blue-200"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="h-9 w-9 sm:h-10 sm:w-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xs sm:text-sm absolute top-0 left-0 border-2 border-blue-200" style="display: none;">
                                {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}{{ strtoupper(substr(strstr(Auth::user()->nama, ' ') ?: Auth::user()->nama, 1, 1)) }}
                            </div>
                        @else
                            <div class="h-9 w-9 sm:h-10 sm:w-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xs sm:text-sm border-2 border-blue-200">
                                {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}{{ strtoupper(substr(strstr(Auth::user()->nama, ' ') ?: Auth::user()->nama, 1, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-sm font-semibold text-gray-700">{{ Auth::user()->nama }}</p>
                        <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                    </div>
                    <i data-feather="chevron-down" class="h-4 w-4 ml-1 sm:ml-2 text-gray-400 transition-transform" id="chevronIcon"></i>
                </button>

                {{-- Dropdown Card --}}
                <div id="userDropdown" class="hidden absolute top-full right-0 mt-2 w-[calc(100vw-2rem)] sm:w-96 bg-white rounded-lg shadow-xl border border-gray-200 overflow-hidden z-30 origin-top transform transition-all duration-300 scale-y-0 opacity-0">
                    <div class="p-4 sm:p-5">
                        <div class="grid grid-cols-3 gap-4 sm:gap-5">
                            
                            {{-- Kolom Kiri: Avatar/Foto --}}
                            <div class="col-span-1 flex justify-center pt-2 sm:pt-3 border-r pr-3 sm:pr-4 border-gray-100">
                                <div class="relative w-full max-w-[5rem] sm:max-w-[6rem]">
                                    @if(Auth::user()->image)
                                        <img src="{{ asset('storage/' . Auth::user()->image) }}"
                                            alt="{{ Auth::user()->nama }}" 
                                            class="w-full h-auto object-cover rounded-full shadow-lg aspect-square border-2 border-gray-200"
                                            onload="this.style.display='block'; this.nextElementSibling.style.display='none';"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="w-full aspect-square bg-gray-100 text-gray-400 rounded-full shadow-lg flex items-center justify-center border-2 border-gray-200" style="display: none;">
                                            <svg class="w-1/2 h-1/2" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="w-full aspect-square bg-gray-100 text-gray-400 rounded-full shadow-lg flex items-center justify-center border-2 border-gray-200">
                                            <svg class="w-1/2 h-1/2" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            {{-- Kolom Kanan: Detail Informasi --}}
                            <div class="col-span-2 space-y-2.5 sm:space-y-3">
                                
                                {{-- Nama & Role --}}
                                <div>
                                    <h3 class="text-sm sm:text-base font-bold text-gray-900 leading-snug">{{ Auth::user()->nama }}</h3>
                                    <div class="mt-1">
                                        <span class="inline-flex items-center px-2 py-0.5 bg-gray-100 text-gray-700 text-[10px] sm:text-xs font-medium rounded capitalize">
                                            <i data-feather="shield" class="w-2.5 h-2.5 sm:w-3 sm:h-3 mr-1"></i>
                                            {{ Auth::user()->role }}
                                        </span>
                                    </div>
                                </div>
                                
                                {{-- Detail Kontak dan Informasi --}}
                                <div class="space-y-1.5 sm:space-y-2 pt-2 border-t border-gray-100">
                                    {{-- Email --}}
                                    <div class="flex items-center text-[10px] sm:text-xs">
                                        <i data-feather="mail" class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-gray-500 mr-1.5 sm:mr-2 flex-shrink-0"></i>
                                        <p class="text-gray-700 truncate">{{ Auth::user()->email }}</p>
                                    </div>
                                    {{-- Jabatan --}}
                                    @if(isset(Auth::user()->jabatan))
                                    <div class="flex items-center text-[10px] sm:text-xs">
                                        <i data-feather="briefcase" class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-gray-500 mr-1.5 sm:mr-2 flex-shrink-0"></i>
                                        <p class="text-gray-700">{{ Auth::user()->jabatan }}</p>
                                    </div>
                                    @endif
                                    {{-- Nomor HP --}}
                                    @if(isset(Auth::user()->nomor_hp))
                                    <div class="flex items-center text-[10px] sm:text-xs">
                                        <i data-feather="phone" class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-gray-500 mr-1.5 sm:mr-2 flex-shrink-0"></i>
                                        <p class="text-gray-700">{{ Auth::user()->nomor_hp }}</p>
                                    </div>
                                    @endif
                                    {{-- Username --}}
                                    @if(isset(Auth::user()->username))
                                    <div class="flex items-center text-[10px] sm:text-xs">
                                        <i data-feather="user" class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-gray-500 mr-1.5 sm:mr-2 flex-shrink-0"></i>
                                        <p class="text-gray-700">{{ Auth::user()->username }}</p>
                                    </div>
                                    @endif
                                </div>
                                
                                {{-- Timestamp --}}
                                <div class="text-[9px] sm:text-xs pt-1.5 sm:pt-2 text-gray-400 border-t border-dashed border-gray-200">
                                    <p>Bergabung: {{ Auth::user()->created_at ? Auth::user()->created_at->format('d M Y') : '-' }}</p>
                                </div>

                            </div>
                        </div>
                    </div>
                    
                    {{-- Footer dengan Logout Button --}}
                    <div class="px-4 sm:px-5 pb-3 sm:pb-4 flex justify-end">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-2.5 sm:px-3 py-1.5 text-[10px] sm:text-xs bg-red-500 text-white font-medium rounded hover:bg-red-600 transition-colors flex items-center gap-1">
                                <i data-feather="log-out" class="w-2.5 h-2.5 sm:w-3 sm:h-3"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button type="submit" 
                            class="p-2 rounded-lg transition-colors duration-200 hover:bg-red-50 text-red-500 hover:text-red-600"
                            title="Logout">
                        <i data-feather="log-out" class="h-5 w-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- User Info Popup --}}
    <div id="userInfoPopup" class="hidden"></div>

    <main class="lg:ml-64 flex-1 p-6 mt-16">
        @yield('content')
    </main>

    <script>
        // Initialize feather icons
        feather.replace();

        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const closeSidebarBtn = document.getElementById('closeSidebarBtn');
            const userInfoBtn = document.getElementById('userInfoBtn');
            const userDropdown = document.getElementById('userDropdown');
            const chevronIcon = document.getElementById('chevronIcon');

            // Open sidebar
            if (mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', () => {
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('hidden');
                });
            }

            // Close sidebar
            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }

            if (closeSidebarBtn) {
                closeSidebarBtn.addEventListener('click', closeSidebar);
            }

            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }

            // Toggle user dropdown
            if (userInfoBtn) {
                userInfoBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const isHidden = userDropdown.classList.contains('hidden');
                    
                    if (isHidden) {
                        // Open dropdown
                        userDropdown.classList.remove('hidden');
                        setTimeout(() => {
                            userDropdown.classList.remove('scale-y-0', 'opacity-0');
                            userDropdown.classList.add('scale-y-100', 'opacity-100');
                        }, 10);
                    } else {
                        // Close dropdown
                        userDropdown.classList.remove('scale-y-100', 'opacity-100');
                        userDropdown.classList.add('scale-y-0', 'opacity-0');
                        setTimeout(() => {
                            userDropdown.classList.add('hidden');
                        }, 300);
                    }
                    
                    if (chevronIcon) {
                        chevronIcon.classList.toggle('rotate-180');
                    }
                    setTimeout(() => feather.replace(), 50);
                });
            }

            // Close dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (userDropdown && !userDropdown.contains(e.target) && !userInfoBtn.contains(e.target)) {
                    if (!userDropdown.classList.contains('hidden')) {
                        userDropdown.classList.remove('scale-y-100', 'opacity-100');
                        userDropdown.classList.add('scale-y-0', 'opacity-0');
                        setTimeout(() => {
                            userDropdown.classList.add('hidden');
                        }, 300);
                    }
                    if (chevronIcon) {
                        chevronIcon.classList.remove('rotate-180');
                    }
                }
            });

            // Close sidebar when clicking on navigation links (mobile only)
            const navLinks = sidebar.querySelectorAll('nav a');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) {
                        closeSidebar();
                    }
                });
            });

            // Re-initialize feather icons
            setTimeout(() => feather.replace(), 100);
        });
    </script>
</body>
</html>