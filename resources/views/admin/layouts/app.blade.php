<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Models\Setting::get('app_name', 'SuryapathKundli') }} - Admin</title>
    <link rel="shortcut icon" href="{{ \App\Models\Setting::get('favicon_path', '/favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }

        .admin-content {
            min-width: 0;
            width: 100%;
        }

        .admin-content img,
        .admin-content video,
        .admin-content canvas,
        .admin-content svg {
            max-width: 100%;
            height: auto;
        }

        /* Smooth touch scrolling for all table containers */
        .admin-content div:has(> table),
        .table-responsive {
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Custom subtle scrollbar */
        .admin-content ::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }
        .admin-content ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        .admin-content ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .admin-content ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Desktop Layout (768px and up) */
        @media (min-width: 768px) {
            .admin-sidebar {
                position: fixed !important;
                left: 0 !important;
                top: 70px !important;
                width: 250px !important;
                height: calc(100vh - 70px) !important;
                transform: translateX(0) !important;
                z-index: 40 !important;
            }

            .admin-main {
                margin-left: 250px !important;
                width: calc(100% - 250px) !important;
                min-width: 0 !important;
                flex: 1 1 0% !important;
            }
        }

        @media (max-width: 767px) {
            .admin-header { height: 60px !important; padding-inline: 12px; }
            .admin-brand { min-width: 0; gap: 8px; font-size: 15px; }
            .admin-brand img { width: 32px; height: 32px; flex: none; }
            .admin-main-shell { padding-top: 60px !important; }
            .admin-sidebar { top: 60px !important; height: calc(100vh - 60px) !important; width: min(280px, 86vw) !important; }
            .admin-main { width: 100% !important; min-width: 0 !important; overflow-x: hidden; margin-left: 0 !important; }
            .admin-main-inner { width: 100% !important; min-width: 0 !important; padding: 14px 12px !important; }

            .admin-content { font-size: 13px; }
            .admin-content h1 { font-size: 1.35rem; line-height: 1.25; overflow-wrap: anywhere; }
            .admin-content h2 { font-size: 1.2rem; line-height: 1.3; overflow-wrap: anywhere; }
            .admin-content h3 { font-size: 1.05rem; line-height: 1.35; overflow-wrap: anywhere; }

            .admin-content [class~="gap-10"],
            .admin-content [class~="gap-8"] { gap: 16px; }

            .admin-content [class~="mb-10"],
            .admin-content [class~="mb-8"] { margin-bottom: 16px; }

            .admin-content div:has(> table) {
                width: 100%;
                max-width: calc(100vw - 24px);
            }
        }
    </style>
</head>
<body class="admin-shell-bg font-sans text-text-primary" x-data="{ sidebarOpen: false }">

    <!-- Header -->
    <header class="admin-header admin-brand-bar bg-white shadow-header fixed w-full top-0 left-0 z-50 h-[70px] px-4 md:px-8 flex items-center justify-between">
        <!-- Logo & Mobile Menu -->
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen = !sidebarOpen" class="md:hidden text-gray text-xl">
                <i class="fas fa-bars"></i>
            </button>
            <span class="admin-brand text-xl font-bold bg-linear-to-r from-primary-light to-primary bg-clip-text text-transparent flex items-center gap-2">
                @php $logoPath = \App\Models\Setting::get('logo_path'); @endphp
                <img src="{{ $logoPath ?: asset('images/logo.jpeg') }}"
                     alt="{{ \App\Models\Setting::get('app_name', 'SuryapathKundli') }} Logo"
                     class="admin-brand-mark h-9 w-9 rounded-lg object-contain border border-secondary/50">
                <span>{{ \App\Models\Setting::get('app_name', 'SuryapathKundli') }}</span>
            </span>
        </div>

        <!-- Right Side -->
        <div class="flex items-center gap-4 md:gap-6">
            @php $admin = Auth::guard('admin')->user(); @endphp
            @if($admin)
            <div class="hidden sm:flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-linear-to-br from-primary-light to-primary text-white flex items-center justify-center font-semibold">
                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                </div>
                <div>
                    <div class="text-sm font-semibold text-text-primary">{{ $admin->name }}</div>
                    <div class="text-xs text-text-muted">{{ ucfirst($admin->role) }}</div>
                </div>
            </div>
            @endif
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-danger text-white text-sm font-medium rounded-md hover:bg-danger-dark transition-all duration-300 hover:-translate-y-0.5">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <div class="admin-main-shell flex min-h-screen pt-[70px]">

        <!-- Sidebar Overlay (Mobile) -->
        <div x-show="sidebarOpen"
             x-transition:enter="transition-opacity ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-black/50 z-40 md:hidden">
        </div>

        <!-- Sidebar -->
        <aside class="admin-sidebar fixed left-0 top-[70px] h-[calc(100vh-70px)] w-[250px] bg-white shadow-lg border-r border-secondary/20 z-50 transition-all duration-300 transform md:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full md:translate-x-0'">
            <nav class="py-2 h-full overflow-y-auto">
                <ul class="space-y-1">
                    <!-- Dashboard -->
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-4 px-6 py-3 text-[14px] font-medium transition-all duration-300
                                  {{ request()->routeIs('admin.dashboard')
                                     ? 'bg-sidebar-hover text-primary border-r-[3px] border-primary'
                                     : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <i class="fas fa-chart-line w-5 text-center text-base"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <!-- User Management -->
                    <li x-data="{ open: {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.users-wallet') || request()->routeIs('admin.users-referrals') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.users-wallet') || request()->routeIs('admin.users-referrals')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-users w-5 text-center text-base"></i>
                                <span>User Management</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.users.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.users.index') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> All Users
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.users.wallet') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.users.wallet') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> User Wallet
                                </a>
                            </li>
                            <?php /*<li>
                                <a href="{{ route('admin.users.referrals') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.users.referrals') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Referral Tracking
                                </a> */?>
                            </li>
                        </ul>
                    </li>

                    <!-- Astrologer Management -->
                    <li x-data="{ open: {{ request()->routeIs('admin.astrologers.*') || request()->routeIs('admin.price-increase-levels.*') || request()->routeIs('admin.price-increase-requests.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.astrologers.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-user-tie w-5 text-center text-base"></i>
                                <span>Astrologers</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.astrologers.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologers.index') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> All Astrologers
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.astrologers.performance') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologers.performance') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Performance
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.astrologers.reviews') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologers.reviews') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Ratings & Reviews
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.astrologers.community') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologers.community') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Community
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.astrologers.reported') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologers.reported') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Report Astrologer
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.astrologers.live') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologers.live') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Live Now
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.astrologers.gallery.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologers.gallery.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Gallery
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.astrologers.live-sessions.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologers.live-sessions.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Live Sessions
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.astrologers.pricing') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologers.pricing') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Default Pricing
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.price-increase-levels.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.price-increase-levels.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Price Increase Levels
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.price-increase-requests.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.price-increase-requests.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Price Increase Requests
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Offers & Splits -->
                    <li>
                        <a href="{{ route('admin.offers.index') }}"
                           class="flex items-center gap-4 px-6 py-3 text-[14px] font-medium transition-all duration-300
                                  {{ request()->routeIs('admin.offers.*')
                                     ? 'bg-sidebar-hover text-primary border-r-[3px] border-primary'
                                     : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <i class="fas fa-percentage w-5 text-center text-base"></i>
                            <span>Offers & Splits</span>
                        </a>
                    </li>

                    <!-- Prepaid Packages -->
                    <li>
                        <a href="{{ route('admin.packages.index') }}"
                           class="flex items-center gap-4 px-6 py-3 text-[14px] font-medium transition-all duration-300
                                  {{ request()->routeIs('admin.packages.*')
                                     ? 'bg-sidebar-hover text-primary border-r-[3px] border-primary'
                                     : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <i class="fas fa-box w-5 text-center text-base"></i>
                            <span>Prepaid Packages</span>
                        </a>
                    </li>

                    <!-- Order Management -->
                    <li x-data="{ open: {{ request()->routeIs('admin.orders.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.orders.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-shopping-cart w-5 text-center text-base"></i>
                                <span>Orders</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.orders.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.orders.index') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> All Orders
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.orders.by-astrologer') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.orders.by-astrologer') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> By Astrologer
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Languages -->
                    <li x-data="{ open: {{ request()->routeIs('admin.languages.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.languages.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-language w-5 text-center text-base"></i>
                                <span>Languages</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.languages.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.languages.index') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> All Languages
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.languages.create') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.languages.create') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Add Language
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Blogs -->
                    <li x-data="{ open: {{ request()->routeIs('admin.blogs.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.blogs.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-blog w-5 text-center text-base"></i>
                                <span>Blogs</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.blogs.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.blogs.index') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> All Blogs
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.blogs.create') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.blogs.create') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Create Blog
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Matrimony -->
                    <li x-data="{ open: {{ request()->routeIs('admin.matrimonies.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.matrimonies.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-heart w-5 text-center text-base"></i>
                                <span>Matrimony</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.matrimonies.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.matrimonies.index') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> All Profiles
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.matrimonies.create') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.matrimonies.create') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Create Profile
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Remedies -->
                    <li x-data="{ open: {{ request()->routeIs('admin.remedies.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.remedies.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-prescription-bottle-alt w-5 text-center text-base"></i>
                                <span>Remedies</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.remedies.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.remedies.index') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> All Remedies
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.remedies.create') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.remedies.create') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Add Remedy
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Plans -->
                    <li x-data="{ open: {{ request()->routeIs('admin.plans.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.plans.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-gem w-5 text-center text-base"></i>
                                <span>Plan Management</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.plans.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.plans.index') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> All Plans
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.plans.create') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.plans.create') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Create Plan
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.plans.subscriptions') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.plans.subscriptions') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Subscriptions
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Static Pages -->
                    <li x-data="{ open: {{ request()->routeIs('admin.static_pages.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.static_pages.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-file-alt w-5 text-center text-base"></i>
                                <span>Static Pages</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.static_pages.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.static_pages.index') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> All Pages
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Training Videos -->
                    <li>
                        <a href="{{ route('admin.training_videos.index') }}" 
                           class="flex items-center gap-4 px-6 py-3 text-[14px] font-medium transition-all duration-300
                                  {{ request()->routeIs('admin.training_videos.*') ? 'bg-sidebar-hover text-primary' : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <i class="fas fa-video w-5 text-center text-base"></i>
                            <span>Training Videos</span>
                        </a>
                    </li>

                    <!-- Manage Gifts -->
                    <li x-data="{ open: {{ request()->routeIs('admin.gifts.*') || request()->routeIs('admin.gift_transactions.*') ? 'true' : 'false' }} }">
                        <button type="button" @click="open = !open" class="w-full flex items-center justify-between gap-4 px-6 py-3 text-[14px] font-medium transition-all duration-300 {{ request()->routeIs('admin.gifts.*') || request()->routeIs('admin.gift_transactions.*') ? 'bg-sidebar-hover text-primary' : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <span class="flex items-center gap-4">
                                <i class="fas fa-gift w-5 text-center text-base"></i>
                                <span>Manage Gifts</span>
                            </span>
                            <i :class="open ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="text-xs"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.gifts.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.gifts.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Gifts
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.gift_transactions.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.gift_transactions.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Gift Transactions
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Feedback -->
                    <li>
                        <a href="{{ route('admin.feedbacks.index') }}" 
                           class="flex items-center gap-4 px-6 py-3 text-[14px] font-medium transition-all duration-300
                                  {{ request()->routeIs('admin.feedbacks.*')
                                     ? 'bg-sidebar-hover text-primary border-r-[3px] border-primary'
                                     : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <i class="fas fa-comments w-5 text-center text-base"></i>
                            <span>Feedback</span>
                        </a>
                    </li>

                    <!-- Founder Words -->
                    <li>
                        <a href="{{ route('admin.founder_words.index') }}" 
                           class="flex items-center gap-4 px-6 py-3 text-[14px] font-medium transition-all duration-300
                                  {{ request()->routeIs('admin.founder_words.*')
                                     ? 'bg-sidebar-hover text-primary border-r-[3px] border-primary'
                                     : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <i class="fas fa-quote-left w-5 text-center text-base"></i>
                            <span>Founder Words</span>
                        </a>
                    </li>

                    <!-- Financial Management -->
                    <li x-data="{ open: {{ request()->routeIs('admin.wallet-transactions.*') || request()->routeIs('admin.astrologer-bank-accounts.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.wallet-transactions.*') || request()->routeIs('admin.astrologer-bank-accounts.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-credit-card w-5 text-center text-base"></i>
                                <span>Financial</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.astrologer-payouts.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologer-payouts.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Astrologer Payouts & TDS
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.wallet-transactions.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.wallet-transactions.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Wallet Transactions
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.astrologer-bank-accounts.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologer-bank-accounts.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Bank Accounts
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Verification & KYC -->
                    <li x-data="{ open: {{ request()->routeIs('admin.astrologer-phone-numbers.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.astrologer-phone-numbers.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-shield-alt w-5 text-center text-base"></i>
                                <span>Verification</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.astrologer-phone-numbers.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.astrologer-phone-numbers.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Phone Numbers
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Communication Management -->
                    <li x-data="{ open: {{ request()->routeIs('admin.notices.*') || request()->routeIs('admin.app-notifications.*') || request()->routeIs('admin.push-notifications.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.notices.*') || request()->routeIs('admin.app-notifications.*') || request()->routeIs('admin.push-notifications.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-bell w-5 text-center text-base"></i>
                                <span>Communication</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.notices.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.notices.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Notices
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.app-notifications.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.app-notifications.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> In-App Notifications
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.push-notifications.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.push-notifications.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Push Broadcasts
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Data Management -->
                    <li x-data="{ open: {{ request()->routeIs('admin.kundlis.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.kundlis.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-book w-5 text-center text-base"></i>
                                <span>Kundli Management</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.kundlis.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.kundlis.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> All Kundlis
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.kundlis.create') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold text-gray hover:text-primary">
                                    <i class="fas fa-circle text-[6px]"></i> Create Kundli
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Reports -->
                    <li>
                        <a href="{{ route('admin.reports.index') }}" 
                           class="flex items-center gap-4 px-6 py-3 text-[14px] font-medium transition-all duration-300
                                  {{ request()->routeIs('admin.reports.index')
                                     ? 'bg-sidebar-hover text-primary border-r-[3px] border-primary'
                                     : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <i class="fas fa-file-invoice-dollar w-5 text-center text-base"></i>
                            <span>Reports & Analytics</span>
                        </a>
                    </li>

                    <!-- SEO & Dynamic CMS Engine -->
                    <li x-data="{ open: {{ request()->routeIs('admin.seo.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open"
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.seo.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-globe w-5 text-center text-base"></i>
                                <span>SEO & CMS Engine</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.seo.pages.index') }}"
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.seo.pages.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> SEO Pages & Slugs
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.seo.menus.index') }}"
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.seo.menus.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Navigation Menus
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.seo.redirects.index') }}"
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.seo.redirects.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> 301 Redirects
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.seo.settings.index') }}"
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.seo.settings.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> SEO Settings & Cities
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.seo.tarot.index') }}"
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.seo.tarot.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Tarot Cards
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.seo.zodiac.index') }}"
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.seo.zodiac.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Zodiac &amp; Lucky Config
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.seo.blocks.index') }}"
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.seo.blocks.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> FAQs &amp; Numerology
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Settings -->
                    <li x-data="{ open: {{ request()->routeIs('admin.settings.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-6 py-3 text-[14px] font-medium transition-all duration-300
                                       {{ request()->routeIs('admin.settings.*')
                                          ? 'bg-sidebar-hover text-primary'
                                          : 'text-text-secondary hover:bg-sidebar-hover hover:text-primary' }}">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-cog w-5 text-center text-base"></i>
                                <span>Settings</span>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                        </button>
                        <ul x-show="open" x-collapse class="bg-light/30 border-l-[3px] border-primary/20 ml-6">
                            <li>
                                <a href="{{ route('admin.settings.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.settings.index') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> General Settings
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.settings.rate-limits') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.settings.rate-limits') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Rate Limits
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.settings.firebase.index') }}" 
                                   class="flex items-center gap-3 px-6 py-2.5 text-xs font-semibold {{ request()->routeIs('admin.settings.firebase.*') ? 'text-primary' : 'text-gray hover:text-primary' }}">
                                    <i class="fas fa-circle text-[6px]"></i> Firebase (FCM)
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main flex-1 md:ml-[250px] transition-all duration-300">
            <div class="admin-main-inner p-4 md:p-8 max-w-[1600px] mx-auto min-h-screen">

                <!-- Success Alert -->
                @if(session('success'))
                <div x-data="{ show: true }"
                     x-show="show"
                     x-init="setTimeout(() => show = false, 5000)"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="mb-5 p-4 bg-success/10 text-success-dark border-l-4 border-success rounded-lg flex items-center justify-between">
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                    <button @click="show = false" class="text-lg opacity-70 hover:opacity-100">&times;</button>
                </div>
                @endif

                <!-- Error Alert -->
                @if(session('error'))
                <div x-data="{ show: true }"
                     x-show="show"
                     x-init="setTimeout(() => show = false, 5000)"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="mb-5 p-4 bg-danger/10 text-danger-dark border-l-4 border-danger rounded-lg flex items-center justify-between">
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                    <button @click="show = false" class="text-lg opacity-70 hover:opacity-100">&times;</button>
                </div>
                @endif

                <div class="admin-content">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    @yield('scripts')
</body>
</html>
