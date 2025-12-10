<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Supplier Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</
<body class="bg-gray-100 min-h-screen">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="fixed left-0 top-0 h-screen w-64 bg-white border-r border-gray-200 overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-[#1A73E8] text-xl font-bold">Minimarket Kartini</h2>
                <p class="text-gray-500 mt-1 capitalize text-sm">{{ Auth::user()->role }}</p>
            </div>
            <nav class="flex-1 p-4 space-y-1">
                {{-- Dashboard --}}
                <a href="{{ route('supplier.dashboard') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('supplier.dashboard') ? 'bg-[#1A73E8] text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>

                {{-- Pengajuan Masuk --}}
                <a href="{{ route('supplier.pengajuan.index') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('supplier.pengajuan.*') ? 'bg-[#1A73E8] text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                    <span>Pengajuan Masuk</span>
                </a>

                {{-- Riwayat Pengadaan --}}
                <a href="{{ route('supplier.riwayat.index') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('supplier.riwayat.*') ? 'bg-[#1A73E8] text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Riwayat Pengadaan</span>
                </a>

                {{-- Profil --}}
                <a href="{{ route('supplier.profil') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('supplier.profil') ? 'bg-[#1A73E8] text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Profil</span>
                </a>
            </nav>
    
            <div class="p-4 border-t border-gray-200">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition-all"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>
    
        <div class="flex-1 pl-64">
            <!-- navbar -->
            <header class="bg-white border-b border-gray-200 px-8 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex-1"></div>
                    
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-3 pl-4 border-l border-gray-200">
                            <div class="w-10 h-10 bg-[#1A73E8] rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
    
            <main class="flex-1 p-8 overflow-y-auto">
                <div class="mb-5">
                    <h1 class="text-gray-900 text-2xl font-semibold">{{ $heading }}</h1>
                    <p class="text-gray-500 mt-1">{{ $sub_heading }}</p>
                </div>
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
