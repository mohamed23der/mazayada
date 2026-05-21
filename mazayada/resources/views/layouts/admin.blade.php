<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة الإدارة') &mdash; مزايدة</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/mazayada.css">
    @stack('styles')
</head>
<body>

<div class="adm-shell">
    {{-- Admin Sidebar --}}
    <aside class="adm-side">
        {{-- Brand --}}
        <div class="adm-side-brand">
            <a href="/admin" class="hd-brand">
                <span class="hd-logo">
                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                        <rect width="36" height="36" rx="8" fill="url(#admBrandGrad)"/>
                        <path d="M10 26L18 10L22 18H26L18 26H10Z" fill="white" opacity="0.9"/>
                        <path d="M12 24L18 12L21 18" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                        <defs>
                            <linearGradient id="admBrandGrad" x1="0" y1="0" x2="36" y2="36">
                                <stop stop-color="#2D6A4F"/>
                                <stop offset="1" stop-color="#40916C"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </span>
                <span class="hd-brand-txt">مزايدة</span>
            </a>
            <span class="adm-side-label">لوحة الإدارة</span>
        </div>

        {{-- Navigation --}}
        <nav class="adm-side-nav">
            {{-- Dashboard --}}
            <a href="/admin" class="adm-side-link {{ request()->routeIs('admin.dashboard') || (request()->is('admin') && !request()->is('admin/*')) ? 'on' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                <span>لوحة التحكم</span>
            </a>

            {{-- Auctions --}}
            <a href="/admin/auctions" class="adm-side-link {{ request()->routeIs('admin.auctions*') && !request()->routeIs('admin.auctions.create') ? 'on' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                <span>المزايدات</span>
            </a>

            {{-- Users --}}
            <a href="/admin/users" class="adm-side-link {{ request()->routeIs('admin.users*') ? 'on' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>المستخدمون</span>
            </a>

            {{-- KYC --}}
            <a href="/admin/kyc" class="adm-side-link {{ request()->routeIs('admin.kyc*') ? 'on' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>التحقق (KYC)</span>
            </a>

            {{-- Appeals --}}
            <a href="/admin/appeals" class="adm-side-link {{ request()->routeIs('admin.appeals*') ? 'on' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <span>الطعون</span>
            </a>

            {{-- Audit Logs --}}
            <a href="/admin/audit-logs" class="adm-side-link {{ request()->routeIs('admin.audit-logs*') ? 'on' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>سجل المراجعة</span>
            </a>

            <div class="adm-side-divider"></div>

            {{-- Create Auction --}}
            <a href="/admin/auctions/create" class="adm-side-link adm-side-link-create {{ request()->routeIs('admin.auctions.create') ? 'on' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>إنشاء مزايدة</span>
            </a>
        </nav>

        {{-- Sidebar Footer --}}
        <div class="adm-side-footer">
            {{-- Admin User --}}
            <div class="adm-side-user">
                <div class="adm-side-avatar">
                    {{ auth()->check() ? mb_substr(auth()->user()->name, 0, 1) : '؟' }}
                </div>
                <div class="adm-side-user-info">
                    <div class="adm-side-name">{{ auth()->check() ? auth()->user()->name : '' }}</div>
                    <div class="adm-side-role">مدير النظام</div>
                </div>
            </div>

            {{-- Logout --}}
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="adm-side-link adm-side-logout">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>تسجيل الخروج</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Area --}}
    <div class="adm-main">
        {{-- Top Bar --}}
        <header class="adm-topbar">
            <div class="adm-topbar-right">
                <h1 class="adm-page-title">@yield('page-title', 'لوحة التحكم')</h1>
            </div>
            <div class="adm-topbar-left">
                {{-- Notifications --}}
                <button class="hd-notif">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="hd-notif-badge">5</span>
                </button>

                {{-- Settings --}}
                <a href="/admin/settings" class="adm-topbar-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                </a>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="adm-content">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
