<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'مزايدة') &mdash; المنصة الوطنية للمزايدات</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/mazayada.css">
    @stack('styles')
</head>
<body>

{{-- Announcement Bar --}}
<div class="annbar">
    <div class="annbar-inner">
        <span class="annbar-txt">المنصة الوطنية الرقمية للمزايدات والإيجارات العمومية في الجزائر</span>
        <span class="annbar-contact">
            <span class="annbar-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                1234-567-023
            </span>
            <span class="annbar-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                contact@mazayada.dz
            </span>
        </span>
    </div>
</div>

{{-- Header --}}
<header class="hd">
    <div class="hd-inner">
        {{-- Brand --}}
        <a href="/" class="hd-brand">
            <span class="hd-logo">
                <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                    <rect width="36" height="36" rx="8" fill="url(#brandGrad)"/>
                    <path d="M10 26L18 10L22 18H26L18 26H10Z" fill="white" opacity="0.9"/>
                    <path d="M12 24L18 12L21 18" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                    <defs>
                        <linearGradient id="brandGrad" x1="0" y1="0" x2="36" y2="36">
                            <stop stop-color="#1B4D3E"/>
                            <stop offset="1" stop-color="#2D6A4F"/>
                        </linearGradient>
                    </defs>
                </svg>
            </span>
            <span class="hd-brand-txt">مزايدة</span>
        </a>

        {{-- Navigation --}}
        <nav class="hd-nav">
            <a href="/#home" class="hd-link {{ request()->routeIs('home') ? 'on' : '' }}">الرئيسية</a>
            <a href="/auctions" class="hd-link {{ request()->routeIs('auctions.*') ? 'on' : '' }}">تصفح المزايدات</a>
            <a href="/how-it-works" class="hd-link {{ request()->routeIs('how-it-works') ? 'on' : '' }}">كيف يعمل</a>
            <a href="/about" class="hd-link {{ request()->routeIs('about') ? 'on' : '' }}">حول</a>
        </nav>

        {{-- Actions --}}
        <div class="hd-actions">
            {{-- Language Switcher --}}
            <div class="hd-lang">
                <button class="lang-btn on">AR</button>
                <button class="lang-btn">FR</button>
                <button class="lang-btn">EN</button>
            </div>

            @auth
                <a href="/dashboard" class="hd-btn hd-btn-dash">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                    لوحة التحكم
                </a>
                <button class="hd-notif">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="hd-notif-badge">3</span>
                </button>
            @else
                <a href="/login" class="hd-btn hd-btn-login">تسجيل الدخول</a>
                <a href="/register" class="hd-btn hd-btn-register">إنشاء حساب</a>
            @endauth
        </div>
    </div>
</header>

{{-- Main Content --}}
<main>
    @yield('content')
</main>

{{-- Footer --}}
<footer class="foot">
    <div class="foot-inner">
        <div class="foot-top">
            {{-- Brand Column --}}
            <div class="foot-col foot-brand">
                <div class="foot-logo">
                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                        <rect width="36" height="36" rx="8" fill="url(#footBrandGrad)"/>
                        <path d="M10 26L18 10L22 18H26L18 26H10Z" fill="white" opacity="0.9"/>
                        <path d="M12 24L18 12L21 18" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                        <defs>
                            <linearGradient id="footBrandGrad" x1="0" y1="0" x2="36" y2="36">
                                <stop stop-color="#1B4D3E"/>
                                <stop offset="1" stop-color="#2D6A4F"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <span class="foot-brand-txt">مزايدة</span>
                </div>
                <p class="foot-desc">المنصة الوطنية الرقمية للمزايدات والإيجارات العمومية في الجزائر. نوفر بيئة شفافة وآمنة للمزايدات الحكومية.</p>
                <div class="foot-social">
                    <a href="#" class="foot-social-link" aria-label="Facebook">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="#" class="foot-social-link" aria-label="Twitter">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                    </a>
                    <a href="#" class="foot-social-link" aria-label="LinkedIn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="foot-col">
                <h4 class="foot-heading">روابط سريعة</h4>
                <ul class="foot-links">
                    <li><a href="/">الرئيسية</a></li>
                    <li><a href="/auctions">تصفح المزايدات</a></li>
                    <li><a href="/how-it-works">كيف يعمل</a></li>
                    <li><a href="/about">حول المنصة</a></li>
                </ul>
            </div>

            {{-- Services --}}
            <div class="foot-col">
                <h4 class="foot-heading">الخدمات</h4>
                <ul class="foot-links">
                    <li><a href="/auctions">المزايدات العمومية</a></li>
                    <li><a href="/auctions">الإيجارات العمومية</a></li>
                    <li><a href="/dashboard/kyc">التحقق من الهوية</a></li>
                    <li><a href="/dashboard/appeals">الطعون</a></li>
                </ul>
            </div>

            {{-- Legal --}}
            <div class="foot-col">
                <h4 class="foot-heading">قانوني</h4>
                <ul class="foot-links">
                    <li><a href="/terms">شروط الاستخدام</a></li>
                    <li><a href="/privacy">سياسة الخصوصية</a></li>
                    <li><a href="/legal">الإطار القانوني</a></li>
                    <li><a href="/faq">الأسئلة الشائعة</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div class="foot-col">
                <h4 class="foot-heading">تواصل</h4>
                <ul class="foot-links">
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        الجزائر العاصمة، الجزائر
                    </li>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        1234-567-023
                    </li>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        contact@mazayada.dz
                    </li>
                </ul>
            </div>
        </div>

        <div class="foot-bottom">
            <span class="foot-copy">&copy; {{ date('Y') }} مزايدة. جميع الحقوق محفوظة.</span>
            <div class="foot-bottom-links">
                <a href="/terms">شروط الاستخدام</a>
                <a href="/privacy">سياسة الخصوصية</a>
                <a href="/legal">الإطار القانوني</a>
            </div>
        </div>
    </div>
</footer>

@stack('scripts')
</body>
</html>
