<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Dashboard') - Smart Library</title>
    
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom Tailwind Config -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Smooth transitions */
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }
        
        /* Sidebar active state */
        .nav-item.active {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        /* Card Hover Effect - Modern Design */
        .card-hover {
            @apply bg-white p-5 rounded-2xl shadow hover:shadow-xl transition transform hover:-translate-y-1 duration-300;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans antialiased" x-data="{ sidebarOpen: true, darkMode: false }">

<div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside 
        :class="sidebarOpen ? 'w-64' : 'w-0 md:w-20'"
        class="bg-gradient-to-b from-indigo-600 to-blue-600 text-white flex flex-col transition-all duration-300 ease-in-out shadow-xl z-20"
    >
        <!-- Logo -->
        <div class="p-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-2xl">📚</span>
                <span 
                    x-show="sidebarOpen" 
                    x-transition
                    class="text-xl font-bold tracking-wide"
                >
                    Smart Library
                </span>
            </div>
            <button 
                @click="sidebarOpen = !sidebarOpen"
                class="md:hidden p-1 rounded-lg hover:bg-white/10"
            >
                ✕
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" 
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               title="{{ !sidebarOpen ? 'Dashboard' : '' }}">
                <span class="text-lg">📊</span>
                <span x-show="sidebarOpen" x-transition>Dashboard</span>
            </a>

            <!-- Transaksi -->
            <a href="{{ route('transactions.index') }}" 
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('transactions.*') ? 'active' : '' }}"
               title="{{ !sidebarOpen ? 'Transaksi' : '' }}">
                <span class="text-lg">🔁</span>
                <span x-show="sidebarOpen" x-transition>Transaksi</span>
            </a>

            <!-- Buku -->
            <a href="{{ route('books.index') }}" 
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('books.*') ? 'active' : '' }}"
               title="{{ !sidebarOpen ? 'Buku' : '' }}">
                <span class="text-lg">📚</span>
                <span x-show="sidebarOpen" x-transition>Buku</span>
            </a>

            <!-- Kategori -->
            <a href="{{ route('categories.index') }}" 
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('categories.*') ? 'active' : '' }}"
               title="{{ !sidebarOpen ? 'Kategori' : '' }}">
                <span class="text-lg">🏷️</span>
                <span x-show="sidebarOpen" x-transition>Kategori</span>
            </a>

            <!-- Anggota -->
            <a href="{{ route('members.index') }}" 
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('members.*') ? 'active' : '' }}"
               title="{{ !sidebarOpen ? 'Anggota' : '' }}">
                <span class="text-lg">👥</span>
                <span x-show="sidebarOpen" x-transition>Anggota</span>
            </a>

            <!-- Laporan -->
            <div x-show="sidebarOpen" x-transition class="pt-4 pb-2">
                <p class="px-4 text-xs font-semibold text-white/60 uppercase tracking-wider">Laporan</p>
            </div>
            
            <a href="{{ route('reports.transactions') }}" 
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('reports.*') ? 'active' : '' }}"
               title="{{ !sidebarOpen ? 'Laporan' : '' }}">
                <span class="text-lg">📄</span>
                <span x-show="sidebarOpen" x-transition>Laporan</span>
            </a>

            <!-- Agenda -->
            <a href="{{ route('agendas.index') }}" 
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('agendas.*') ? 'active' : '' }}"
               title="{{ !sidebarOpen ? 'Agenda' : '' }}">
                <span class="text-lg">📅</span>
                <span x-show="sidebarOpen" x-transition>Agenda</span>
            </a>

        </nav>

        <!-- Settings & Logout -->
        <div class="p-3 border-t border-white/10 space-y-1">
            
            <!-- Pengaturan -->
            <a href="{{ route('settings.index') }}" 
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('settings.*') ? 'active' : '' }}"
               title="{{ !sidebarOpen ? 'Pengaturan' : '' }}">
                <span class="text-lg">⚙️</span>
                <span x-show="sidebarOpen" x-transition>Pengaturan</span>
            </a>

            <!-- Dark Mode Toggle -->
            <button 
                @click="darkMode = !darkMode; document.documentElement.classList.toggle('dark')"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors"
                title="{{ !sidebarOpen ? 'Dark Mode' : '' }}">
                <span class="text-lg" x-text="darkMode ? '☀️' : '🌙'"></span>
                <span x-show="sidebarOpen" x-transition x-text="darkMode ? 'Light Mode' : 'Dark Mode'"></span>
            </button>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-500/50 transition-colors"
                        title="{{ !sidebarOpen ? 'Logout' : '' }}">
                    <span class="text-lg">🚪</span>
                    <span x-show="sidebarOpen" x-transition>Logout</span>
                </button>
            </form>

        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <!-- TOPBAR -->
        <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4 flex justify-between items-center z-10">
            
            <!-- Left: Toggle Sidebar & Page Title -->
            <div class="flex items-center gap-4">
                <button 
                    @click="sidebarOpen = !sidebarOpen"
                    class="p-2 rounded-lg hover:bg-gray-100 transition-colors hidden md:block"
                >
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                
                <h1 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
            </div>

            <!-- Right: Search, Notifications, Profile -->
            <div class="flex items-center gap-4" x-data="{ searchQuery: '', showNotifications: false }">
                
                <!-- Search Bar -->
                <div class="relative hidden md:block">
                    <input 
                        type="text" 
                        x-model="searchQuery"
                        placeholder="Cari buku, anggota..."
                        class="border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent w-64"
                    >
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>

                <!-- Notifications -->
                <div class="relative" x-data="{ open: false }">
                    <button 
                        @click="open = !open"
                        class="relative p-2 rounded-lg hover:bg-gray-100 transition-colors"
                    >
                        <span class="text-xl">🔔</span>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                    
                    <!-- Notification Dropdown -->
                    <div 
                        x-show="open" 
                        @click.away="open = false"
                        x-transition
                        class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 py-2 z-50"
                    >
                        <div class="px-4 py-2 border-b border-gray-100">
                            <h3 class="font-semibold text-gray-800">Notifikasi</h3>
                        </div>
                        <div class="max-h-64 overflow-y-auto">
                            <div class="px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100">
                                <p class="text-sm text-gray-800">Buku "Laskar Pelangi" jatuh tempo besok</p>
                                <p class="text-xs text-gray-500 mt-1">2 menit yang lalu</p>
                            </div>
                            <div class="px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100">
                                <p class="text-sm text-gray-800">Anggota baru terdaftar: Ahmad Rizki</p>
                                <p class="text-xs text-gray-500 mt-1">1 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="px-4 py-2 border-t border-gray-100">
                            <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">Lihat semua</a>
                        </div>
                    </div>
                </div>

                <!-- User Profile -->
                <div class="relative" x-data="{ open: false }">
                    <button 
                        @click="open = !open"
                        class="flex items-center gap-3 p-1 rounded-lg hover:bg-gray-100 transition-colors"
                    >
                        <img 
                            src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=4F46E5&color=fff' }}" 
                            alt="{{ auth()->user()->name }}"
                            class="w-9 h-9 rounded-full object-cover border-2 border-indigo-500"
                        >
                        <div class="hidden md:block text-left">
                            <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', auth()->user()->role->name ?? 'user')) }}</p>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <!-- Profile Dropdown -->
                    <div 
                        x-show="open" 
                        @click.away="open = false"
                        x-transition
                        class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 py-2 z-50"
                    >
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            👤 Profil Saya
                        </a>
                        <a href="{{ route('settings.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            ⚙️ Pengaturan
                        </a>
                        <hr class="my-2 border-gray-100">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                🚪 Logout
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </header>

        <!-- PAGE CONTENT -->
        <div class="flex-1 overflow-y-auto bg-gray-50 p-6">
            
            <!-- Flash Messages -->
            @if(session('success'))
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-init="setTimeout(() => show = false, 5000)"
                     x-transition
                     class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">✅</span>
                        <p class="text-green-800 font-medium">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="text-green-600 hover:text-green-800">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-init="setTimeout(() => show = false, 5000)"
                     x-transition
                     class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">❌</span>
                        <p class="text-red-800 font-medium">{{ session('error') }}</p>
                    </div>
                    <button @click="show = false" class="text-red-600 hover:text-red-800">✕</button>
                </div>
            @endif

            @if(session('warning'))
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-init="setTimeout(() => show = false, 5000)"
                     x-transition
                     class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">⚠️</span>
                        <p class="text-yellow-800 font-medium">{{ session('warning') }}</p>
                    </div>
                    <button @click="show = false" class="text-yellow-600 hover:text-yellow-800">✕</button>
                </div>
            @endif

            <!-- Main Content -->
            @yield('content')
            
        </div>

    </main>

</div>

<!-- Toast Notification Container -->
<div id="toast-container" class="fixed bottom-4 right-4 z-50 space-y-2"></div>

@stack('scripts')

<script>
    // Global toast function
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        
        const colors = {
            success: 'bg-green-500',
            error: 'bg-red-500',
            warning: 'bg-yellow-500',
            info: 'bg-blue-500'
        };
        
        const icons = {
            success: '✅',
            error: '❌',
            warning: '⚠️',
            info: 'ℹ️'
        };
        
        toast.className = `${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 transform transition-all duration-300 translate-x-full opacity-0`;
        toast.innerHTML = `<span>${icons[type]}</span><span>${message}</span>`;
        
        container.appendChild(toast);
        
        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
        }, 10);
        
        // Remove after 4 seconds
        setTimeout(() => {
            toast.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }
    
    // Auto-hide flash messages
    document.addEventListener('DOMContentLoaded', function() {
        const flashMessages = document.querySelectorAll('[x-data]');
        flashMessages.forEach(msg => {
            setTimeout(() => {
                msg.style.opacity = '0';
                msg.style.transform = 'translateY(-10px)';
                setTimeout(() => msg.remove(), 300);
            }, 5000);
        });
    });
</script>

</body>
</html>
