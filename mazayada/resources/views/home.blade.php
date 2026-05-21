@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
{{-- ===== Hero ===== --}}
<div class="hero">
    <div class="container">
        <div class="hero-grid">
            {{-- Left --}}
            <div>
                <span class="hero-eyebrow">
                    <span class="pulse"></span>
                    مزايدة مباشرة الآن
                </span>
                <h1>المنصة <span class="hl">الوطنية الرقمية</span> للمزايدات العمومية</h1>
                <p class="lede">منصة مزايدة تتيح لك المشاركة في المزادات العلنية التي تنظمها مختلف الهيئات الحكومية الجزائرية بكل شفافية وأمان.</p>

                <form action="{{ route('auctions.index') }}" method="GET" class="hero-search">
                    <div class="seg-fld">
                        <span class="lbl">الكلمة المفتاحية</span>
                        <input type="text" name="q" class="val" placeholder="ابحث عن مزايدة...">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        بحث
                    </button>
                </form>

                <div class="hero-stats">
                    <div class="st">
                        <div class="v num">58</div>
                        <div class="l">ولاية</div>
                    </div>
                    <div class="st">
                        <div class="v num">5</div>
                        <div class="l">جهات</div>
                    </div>
                    <div class="st">
                        <div class="v num">+2400</div>
                        <div class="l">مزايدة</div>
                    </div>
                </div>
            </div>

            {{-- Right: decorative cards --}}
            <div class="hero-vis">
                <div class="hero-blob g"></div>
                <div class="hero-blob y"></div>

                {{-- Main auction card mockup --}}
                <div class="hero-card main">
                    <div class="hero-card thumb">
                        <svg xmlns="http://www.w3.org/2000/svg" width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                    </div>
                    <div class="body">
                        <div class="ttl">سيارات إدارية - ولاية الجزائر</div>
                        <div class="meta">
                            <span>الجزائر العاصمة</span>
                            <span>&bull;</span>
                            <span class="num">12 عرض</span>
                        </div>
                    </div>
                </div>

                {{-- Live banner --}}
                <div class="hero-card live-banner" style="inset-block-start:0;inset-inline-start:0;width:280px">
                    <span class="dot"></span>
                    <span class="t">مزايدة مباشرة</span>
                    <span class="price num">850 000 دج</span>
                </div>

                {{-- Bid card --}}
                <div class="hero-card bid">
                    <div class="av">م</div>
                    <div>
                        <div class="nm">محمد بن أحمد</div>
                        <div style="font-size:11px;color:var(--muted)">عرض جديد</div>
                    </div>
                    <div class="am num">920 000 دج</div>
                </div>

                {{-- KPI card --}}
                <div class="hero-card kpi">
                    <div class="v num">+2400</div>
                    <div class="l">مزايدة ناجحة</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== Entities Strip ===== --}}
<div class="entities-strip">
    <div class="container">
        <div class="entities-grid">
            <div class="ent-cell">
                <div class="ent-logo" style="background:linear-gradient(135deg,#1B4D3E,#2D6A4F)">DGD</div>
                <div class="ent-name">مديرية أملاك الدولة</div>
                <div class="ent-count num">+320 مزايدة</div>
            </div>
            <div class="ent-cell">
                <div class="ent-logo" style="background:linear-gradient(135deg,#2E5E92,#3A86C7)">DGDPE</div>
                <div class="ent-name">المؤسسات العمومية</div>
                <div class="ent-count num">+180 مزايدة</div>
            </div>
            <div class="ent-cell">
                <div class="ent-logo" style="background:linear-gradient(135deg,#D4A843,#B8852E)">APC</div>
                <div class="ent-name">البلديات</div>
                <div class="ent-count num">+540 مزايدة</div>
            </div>
            <div class="ent-cell">
                <div class="ent-logo" style="background:linear-gradient(135deg,#6B45B7,#4A2B91)">HUI</div>
                <div class="ent-name">الحجز والتحصيل</div>
                <div class="ent-count num">+95 مزايدة</div>
            </div>
            <div class="ent-cell">
                <div class="ent-logo" style="background:linear-gradient(135deg,#B14641,#D9544E)">DGI</div>
                <div class="ent-name">الضرائب</div>
                <div class="ent-count num">+210 مزايدة</div>
            </div>
        </div>
    </div>
</div>

{{-- ===== Features ===== --}}
<section>
    <div class="container">
        <div class="sect-head">
            <div class="sect-eyebrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
                لماذا مزايدة؟
            </div>
            <h2>منصة <span class="hl">موثوقة</span> بمعايير عالمية</h2>
            <p>نوفر لك بيئة رقمية آمنة وشفافة للمشاركة في المزايدات العمومية بكل يسر.</p>
        </div>

        <div class="fgrid">
            <div class="fcard">
                <div class="num-large">01</div>
                <div class="ic ic-mint">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
                </div>
                <h3>شفافية كاملة</h3>
                <p>جميع العمليات مسجلة ومراقبة لضمان نزاهة المزايدات وحماية حقوق المشاركين.</p>
            </div>
            <div class="fcard">
                <div class="num-large">02</div>
                <div class="ic ic-rose">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 22h14"/><path d="M5 2h14"/><path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22"/><path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2"/></svg>
                </div>
                <h3>مزايدة حية</h3>
                <p>شارك في المزايدات مباشرة عبر الإنترنت مع تحديث فوري للأسعار والعروض.</p>
            </div>
            <div class="fcard">
                <div class="num-large">03</div>
                <div class="ic ic-blue">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/></svg>
                </div>
                <h3>إطار قانوني</h3>
                <p>المنصة تعمل وفق القوانين الجزائرية المنظمة للمزايدات العمومية والصفقات.</p>
            </div>
            <div class="fcard">
                <div class="num-large">04</div>
                <div class="ic ic-gold">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m8 12 4 4 4-4"/><path d="M12 8v8"/></svg>
                </div>
                <h3>ثلاثي اللغات</h3>
                <p>واجهة متوفرة بالعربية والفرنسية والأمازيغية لخدمة جميع المواطنين.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== Live Auctions ===== --}}
<section style="background:#fff;border-block:1px solid var(--line)">
    <div class="container">
        <div class="sect-head">
            <div class="sect-eyebrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                مزايدات نشطة
            </div>
            <h2>أحدث <span class="hl">المزايدات</span> المتاحة</h2>
            <p>تصفّح المزايدات الجارية وشارك فيها مباشرة من منزلك.</p>
        </div>

        <div class="auc-grid">
            @forelse ($auctions ?? [] as $auction)
            <a href="{{ route('auctions.show', $auction) }}" class="auc-card">
                <div class="auc-img">
                    <svg xmlns="http://www.w3.org/2000/svg" width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                    @if($auction->status === 'LIVE')
                    <span class="auc-tag live"><span class="dot"></span> مباشر</span>
                    @else
                    <span class="auc-tag">{{ $auction->category->name_ar ?? 'عام' }}</span>
                    @endif
                    <span class="auc-fav">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                    </span>
                </div>
                <div class="auc-body">
                    <div class="auc-cat">{{ $auction->category->name_ar ?? 'عام' }}</div>
                    <div class="auc-ttl">{{ $auction->title_ar }}</div>
                    <div class="auc-loc">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        {{ $auction->wilaya->name_ar ?? '' }}
                    </div>
                </div>
                <div class="auc-foot">
                    <div class="pr">
                        <div class="lbl">السعر الحالي</div>
                        <div class="pv num">{{ dzd($auction->current_price ?? $auction->starting_price) }}</div>
                    </div>
                    <div class="bids">
                        <div class="n num">{{ $auction->bids_count ?? 0 }}</div>
                        عرض
                    </div>
                </div>
            </a>
            @empty
            {{-- Placeholder cards when no auctions --}}
            @for($i = 0; $i < 4; $i++)
            <div class="auc-card">
                <div class="auc-img">
                    <svg xmlns="http://www.w3.org/2000/svg" width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                    <span class="auc-tag">قريبا</span>
                </div>
                <div class="auc-body">
                    <div class="auc-cat">عام</div>
                    <div class="auc-ttl">مزايدة قادمة قريبا</div>
                    <div class="auc-loc">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        الجزائر
                    </div>
                </div>
                <div class="auc-foot">
                    <div class="pr">
                        <div class="lbl">السعر الابتدائي</div>
                        <div class="pv num">--- دج</div>
                    </div>
                    <div class="bids">
                        <div class="n num">0</div>
                        عرض
                    </div>
                </div>
            </div>
            @endfor
            @endforelse
        </div>

        <div style="text-align:center;margin-top:32px">
            <a href="{{ route('auctions.index') }}" class="btn btn-outline btn-lg">
                عرض الكل
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ===== Categories ===== --}}
<section>
    <div class="container">
        <div class="sect-head">
            <div class="sect-eyebrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                الفئات
            </div>
            <h2>تصفّح حسب <span class="hl">الفئة</span></h2>
            <p>اختر الفئة التي تهمك للوصول بسرعة إلى المزايدات المناسبة.</p>
        </div>

        <div class="cats">
            @forelse ($categories ?? [] as $category)
            <a href="{{ route('auctions.index', ['category' => $category->id]) }}" class="cat-tile">
                <div class="ic ic-mint">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                </div>
                <h4>{{ $category->name_ar }}</h4>
                <div class="ct num">{{ $category->auctions_count ?? 0 }} مزايدة</div>
            </a>
            @empty
            @php
                $defaultCats = [
                    ['name' => 'عقارات', 'icon' => 'building', 'count' => 340, 'color' => 'ic-mint'],
                    ['name' => 'سيارات', 'icon' => 'car', 'count' => 215, 'color' => 'ic-blue'],
                    ['name' => 'أثاث مكتبي', 'icon' => 'armchair', 'count' => 128, 'color' => 'ic-gold'],
                    ['name' => 'معدات صناعية', 'icon' => 'cog', 'count' => 96, 'color' => 'ic-rose'],
                    ['name' => 'أراضي فلاحية', 'icon' => 'trees', 'count' => 180, 'color' => 'ic-mint'],
                    ['name' => 'محلات تجارية', 'icon' => 'store', 'count' => 145, 'color' => 'ic-violet'],
                    ['name' => 'تجهيزات طبية', 'icon' => 'heart-pulse', 'count' => 62, 'color' => 'ic-rose'],
                    ['name' => 'مواد بناء', 'icon' => 'bricks', 'count' => 88, 'color' => 'ic-sky'],
                ];
            @endphp
            @foreach($defaultCats as $cat)
            <div class="cat-tile">
                <div class="ic {{ $cat['color'] }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                </div>
                <h4>{{ $cat['name'] }}</h4>
                <div class="ct num">{{ $cat['count'] }} مزايدة</div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

{{-- ===== Steps Timeline ===== --}}
<section style="background:#fff;border-block:1px solid var(--line)">
    <div class="container">
        <div class="sect-head">
            <div class="sect-eyebrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                كيف تعمل المنصة؟
            </div>
            <h2>أربع خطوات <span class="hl">بسيطة</span></h2>
            <p>اتبع هذه الخطوات للمشاركة في المزايدات العمومية عبر المنصة.</p>
        </div>

        <div class="steps">
            <div class="step">
                <div class="n">1</div>
                <h4>سجّل حسابك</h4>
                <p>أنشئ حسابك برقم التعريف الوطني وأكمل عملية التحقق من الهوية.</p>
            </div>
            <div class="step alt">
                <div class="n">2</div>
                <h4>تصفّح المزايدات</h4>
                <p>استعرض المزايدات المتاحة حسب الفئة والولاية واختر ما يناسبك.</p>
            </div>
            <div class="step">
                <div class="n">3</div>
                <h4>قدّم عرضك</h4>
                <p>سجّل في المزايدة وقدّم عرضك مباشرة مع متابعة فورية للأسعار.</p>
            </div>
            <div class="step alt">
                <div class="n">4</div>
                <h4>ادفع واستلم</h4>
                <p>في حال الفوز، أتمم عملية الدفع واستلم الوثائق الرسمية.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== Big CTA ===== --}}
<section>
    <div class="container">
        <div class="bigcta">
            <div class="bigcta-grid">
                <div>
                    <h2>انضم إلى آلاف المواطنين على منصة مزايدة</h2>
                    <p>سجّل الآن واستفد من الفرص المتاحة في المزايدات العمومية عبر كامل التراب الوطني.</p>
                    <a href="{{ route('register') }}" class="btn btn-accent btn-lg">
                        أنشئ حسابك مجانا
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </a>
                </div>
                <div class="cta-bullets">
                    <div class="b">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
                        <div>
                            <strong>آمان تام</strong>
                            <span class="s">تشفير كامل وحماية بيانات متقدمة</span>
                        </div>
                    </div>
                    <div class="b">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <div>
                            <strong>مزايدة في الوقت الحقيقي</strong>
                            <span class="s">تحديثات فورية لجميع العروض</span>
                        </div>
                    </div>
                    <div class="b">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/></svg>
                        <div>
                            <strong>إطار قانوني</strong>
                            <span class="s">وفق التشريعات الجزائرية المعمول بها</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
