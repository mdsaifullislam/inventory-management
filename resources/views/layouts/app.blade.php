<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      x-data="{ 
          sidebarCollapsed: localStorage.getItem('sidebar_collapsed') === 'true',
          mobileSidebarOpen: false,
          darkMode: localStorage.getItem('dark_mode') === 'true'
      }" 
      :class="{ 'dark': darkMode }"
      class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Antigravity IT Asset Manager') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased h-full bg-slate-50 dark:bg-gray-950 text-slate-800 dark:text-gray-100">
        <div class="flex h-full overflow-hidden">
            
            <!-- SIDEBAR CONTAINER -->
            <aside 
                class="fixed inset-y-0 left-0 z-40 flex flex-col flex-shrink-0 bg-slate-900 border-r border-slate-850 transition-all duration-300 md:static"
                :class="{
                    'w-64': !sidebarCollapsed,
                    'w-16': sidebarCollapsed,
                    'translate-x-0': mobileSidebarOpen,
                    '-translate-x-full md:translate-x-0': !mobileSidebarOpen
                }"
                @click.outside="mobileSidebarOpen = false"
            >
                <!-- Sidebar Header -->
                <div class="flex items-center justify-between h-16 px-4 bg-slate-950/40 border-b border-slate-850">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 overflow-hidden">
                        <x-application-logo class="w-8 h-8 text-blue-500 fill-current flex-shrink-0" />
                        <span class="font-bold text-xs text-slate-100 tracking-wide uppercase whitespace-nowrap transition-opacity duration-300"
                              :class="{ 'opacity-100': !sidebarCollapsed, 'opacity-0 w-0': sidebarCollapsed }">
                            Inventory <span class="text-blue-550 font-medium">Management</span>
                        </span>
                    </a>
                    <!-- Close button for mobile -->
                    <button @click="mobileSidebarOpen = false" class="text-slate-400 hover:text-slate-100 md:hidden focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Sidebar Navigation -->
                <nav class="flex-1 overflow-y-auto px-2 py-4 space-y-1.5 scrollbar-thin scrollbar-thumb-slate-800 scrollbar-track-transparent">
                    
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                       :class="{ 'justify-center': sidebarCollapsed }"
                       title="Dashboard">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"/>
                        </svg>
                        <span x-show="!sidebarCollapsed" class="transition-opacity duration-300">Dashboard</span>
                    </a>

                    @if (auth()->user()->isAdmin())
                        <!-- Assets (Products) -->
                        <a href="{{ route('products.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('products.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Assets (Products)">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V4m0 11L4 11m8 4v10l8-4"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Assets</span>
                        </a>

                        <!-- Inventory section header or grouping -->
                        <div class="pt-4 pb-1" x-show="!sidebarCollapsed">
                            <span class="px-3 text-2xs font-semibold tracking-wider text-slate-500 uppercase">Inventory Components</span>
                        </div>

                        <!-- Item Types -->
                        <a href="{{ route('item-types.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('item-types.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Item Types">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Item Types</span>
                        </a>

                        <!-- Categories -->
                        <a href="{{ route('categories.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('categories.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Categories">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Categories</span>
                        </a>

                        <!-- Warehouses / Locations -->
                        <a href="{{ route('warehouses.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('warehouses.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Locations / Warehouses">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Locations</span>
                        </a>

                        <!-- People (Employees) -->
                        <div class="pt-4 pb-1" x-show="!sidebarCollapsed">
                            <span class="px-3 text-2xs font-semibold tracking-wider text-slate-500 uppercase">People</span>
                        </div>
                        <a href="{{ route('employees.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('employees.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Employees">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Employees</span>
                        </a>

                        <!-- Filters / Snipe IT components mapping -->
                        <div class="pt-4 pb-1" x-show="!sidebarCollapsed">
                            <span class="px-3 text-2xs font-semibold tracking-wider text-slate-500 uppercase">Quick Filters</span>
                        </div>

                        <!-- Licenses (Filter) -->
                        <a href="{{ route('products.index') }}?search=License" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group text-slate-400 hover:bg-slate-800/60 hover:text-slate-100"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Licenses">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Licenses</span>
                        </a>

                        <!-- Consumables (Filter) -->
                        <a href="{{ route('products.index') }}?search=Consumable" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group text-slate-400 hover:bg-slate-800/60 hover:text-slate-100"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Consumables">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Consumables</span>
                        </a>

                        <!-- Accessories (Filter) -->
                        <a href="{{ route('products.index') }}?search=Accessory" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group text-slate-400 hover:bg-slate-800/60 hover:text-slate-100"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Accessories">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Accessories</span>
                        </a>

                        <!-- Maintenance -->
                        <a href="{{ route('products.index') }}?status=Maintenance" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group text-slate-400 hover:bg-slate-800/60 hover:text-slate-100"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Maintenance">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Maintenance</span>
                        </a>

                        <!-- Reports & Requests -->
                        <div class="pt-4 pb-1" x-show="!sidebarCollapsed">
                            <span class="px-3 text-2xs font-semibold tracking-wider text-slate-500 uppercase">Analysis</span>
                        </div>
                        <a href="{{ route('reports.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('reports.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Reports">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Reports</span>
                        </a>

                        <a href="{{ route('requests.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('requests.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Asset Requests">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Asset Requests</span>
                        </a>
                    @else
                        <!-- Employee Workspace header -->
                        <div class="pt-4 pb-1" x-show="!sidebarCollapsed">
                            <span class="px-3 text-2xs font-semibold tracking-wider text-slate-500 uppercase">My Workspace</span>
                        </div>

                        <!-- Requestable Items -->
                        <a href="{{ route('products.requestable') }}" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('products.requestable') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Requestable Items">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Requestable Items</span>
                        </a>

                        <!-- My Assigned Items -->
                        <a href="{{ route('products.my-assets') }}" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('products.my-assets') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="Assigned Items">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V4m0 11L4 11m8 4v10l8-4"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">Assigned Items</span>
                        </a>

                        <!-- My Requests -->
                        <a href="{{ route('products.my-requests') }}" 
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('products.my-requests') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                           :class="{ 'justify-center': sidebarCollapsed }"
                           title="My Requests">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed">My Requests</span>
                        </a>
                    @endif

                    <!-- Settings (Profile) -->
                    <div class="pt-4 pb-1" x-show="!sidebarCollapsed">
                        <span class="px-3 text-2xs font-semibold tracking-wider text-slate-500 uppercase">Account</span>
                    </div>
                    <a href="{{ route('profile.edit') }}" 
                       class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all group {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-100' }}"
                       :class="{ 'justify-center': sidebarCollapsed }"
                       title="Settings / Profile">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span x-show="!sidebarCollapsed">Settings</span>
                    </a>
                </nav>
            </aside>

            <!-- MAIN WORKSPACE -->
            <div class="flex flex-col flex-1 min-w-0 overflow-hidden bg-slate-50 dark:bg-gray-900">
                
                <!-- TOP NAVBAR -->
                <header class="flex items-center justify-between h-16 px-4 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center gap-4 flex-1">
                        <!-- Sidebar Toggler (Desktop) -->
                        <button 
                            @click="sidebarCollapsed = !sidebarCollapsed; localStorage.setItem('sidebar_collapsed', sidebarCollapsed)" 
                            class="hidden md:flex items-center justify-center p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700/60 focus:outline-none"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <!-- Sidebar Toggler (Mobile) -->
                        <button 
                            @click="mobileSidebarOpen = !mobileSidebarOpen" 
                            class="md:hidden flex items-center justify-center p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700/60 focus:outline-none"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        <!-- Global Search Form -->
                        <form method="GET" action="{{ route('products.index') }}" class="relative w-full max-w-md hidden sm:block">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </span>
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ request('search') }}" 
                                placeholder="Search Assets, Employees, Warehouses, Categories..." 
                                class="w-full pl-10 pr-4 py-2 border border-gray-250 dark:border-gray-700 rounded-xl text-sm bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:focus:ring-blue-600 transition"
                            >
                        </form>
                    </div>

                    <!-- Right Top Bar Actions -->
                    <div class="flex items-center gap-3">
                        
                        <!-- Dark Mode Toggle -->
                        <button 
                            @click="darkMode = !darkMode; localStorage.setItem('dark_mode', darkMode)" 
                            class="p-2 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700/60 rounded-lg focus:outline-none"
                            title="Toggle Theme"
                        >
                            <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                            <svg x-show="darkMode" class="w-5 h-5 text-amber-450" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 7a5 5 0 100 10 5 5 0 000-10z"/>
                            </svg>
                        </button>

                        <!-- Quick Add Button -->
                        <a href="{{ route('products.create') }}" 
                           class="hidden lg:flex items-center gap-1.5 px-3.5 py-2 bg-blue-600 text-white rounded-xl text-xs font-semibold hover:bg-blue-700 transition shadow-sm"
                           title="Quick Add Asset">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Add Asset</span>
                        </a>

                        <!-- Requested Items Pending Count Badge -->
                        @if (auth()->user()->isAdmin())
                            @php
                                $adminPendingRequests = \App\Models\ProductRequest::where('status', 'Pending')
                                    ->with(['product', 'user'])
                                    ->latest()
                                    ->get();
                            @endphp
                            <div class="relative" x-data="{ open: false }">
                                <button 
                                    @click="open = !open" 
                                    class="relative p-2 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700/60 rounded-lg focus:outline-none transition-colors"
                                    title="Pending Requests"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                    @if ($adminPendingRequests->count() > 0)
                                        <span class="absolute top-1 right-1 flex h-2 w-2">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                                        </span>
                                    @endif
                                </button>
                                
                                <div 
                                    x-show="open" 
                                    @click.outside="open = false"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="transform opacity-0 scale-95"
                                    x-transition:enter-end="transform opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-75"
                                    x-transition:leave-start="transform opacity-100 scale-100"
                                    x-transition:leave-end="transform opacity-0 scale-95"
                                    class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 py-2 z-50"
                                    style="display: none;"
                                >
                                    <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-800/50 rounded-t-xl">
                                        <span class="font-bold text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Pending Requests</span>
                                        <span class="px-2 py-0.5 text-2xs font-bold bg-blue-100 dark:bg-blue-950 text-blue-800 dark:text-blue-300 rounded-full">
                                            {{ $adminPendingRequests->count() }}
                                        </span>
                                    </div>
                                    <div class="max-h-64 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-700">
                                        @forelse ($adminPendingRequests as $req)
                                            <a href="{{ route('requests.index') }}" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-750/30 transition">
                                                <div class="flex justify-between items-start">
                                                    <span class="font-bold text-xs text-gray-900 dark:text-white">{{ $req->user->employee?->name ?: $req->user->name }}</span>
                                                    <span class="text-3xs text-gray-400">{{ $req->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                    Requested: <span class="font-semibold text-gray-750 dark:text-gray-300">{{ $req->product ? $req->product->name : $req->requested_product_name }}</span>
                                                    @if($req->product && $req->product->is_consumable)
                                                        <span class="text-2xs text-blue-600 dark:text-blue-400">({{ $req->requested_quantity }} pcs)</span>
                                                    @elseif(!$req->product)
                                                        <span class="text-2xs text-purple-600 dark:text-purple-450 font-bold">({{ $req->requested_quantity }} pcs - Unlisted)</span>
                                                    @endif
                                                </p>
                                                @if ($req->notes)
                                                    <p class="text-2xs text-gray-400 italic mt-1 line-clamp-1">
                                                        "{{ $req->notes }}"
                                                    </p>
                                                @endif
                                            </a>
                                        @empty
                                            <div class="px-4 py-6 text-center text-xs text-gray-400 dark:text-gray-500">
                                                No pending requests
                                            </div>
                                        @endforelse
                                    </div>
                                    <div class="px-4 py-2 border-t border-gray-100 dark:border-gray-700 text-center bg-gray-50 dark:bg-gray-800/50 rounded-b-xl">
                                        <a href="{{ route('requests.index') }}" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300">
                                            Manage All Requests
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Divider -->
                        <span class="w-px h-6 bg-gray-200 dark:bg-gray-700 hidden sm:block"></span>

                        <!-- User Profile Dropdown -->
                        @auth
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="flex items-center gap-2 p-1 text-sm font-medium text-gray-700 dark:text-gray-250 hover:bg-gray-100 dark:hover:bg-gray-700/60 rounded-xl transition focus:outline-none">
                                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center uppercase shadow-sm">
                                            {{ substr(Auth::user()->name, 0, 1) }}
                                        </div>
                                        <span class="hidden md:block pr-1">{{ Auth::user()->name }}</span>
                                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link :href="route('profile.edit')" class="dark:hover:bg-gray-700">
                                        {{ __('My Profile') }}
                                    </x-dropdown-link>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')"
                                                onclick="event.preventDefault(); this.closest('form').submit();"
                                                class="text-red-600 dark:text-red-400 dark:hover:bg-gray-700">
                                            {{ __('Log Out') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        @endauth
                    </div>
                </header>

                <!-- PAGE BODY -->
                <main class="flex-1 overflow-y-auto p-6 md:p-8">
                    @isset($header)
                        <div class="mb-6 flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                            <div>
                                <h1 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                                    {{ $header }}
                                </h1>
                            </div>
                        </div>
                    @endisset

                    <div class="max-w-8xl mx-auto space-y-6">
                        {{ $slot }}
                    </div>
                </main>

            </div>
        </div>
    </body>
</html>
