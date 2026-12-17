<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', $site['short_name'] . ' — استقدام العمالة المنزلية')</title>
<meta name="description" content="@yield('meta_description', $site['footer_about'])">
<meta property="og:title" content="@yield('og_title', $site['short_name'])">
<meta property="og:description" content="@yield('og_description', $site['footer_about'])">
<meta property="og:image" content="{{ $site['logo_url'] }}">
<meta property="og:type" content="website">
<link rel="icon" type="image/png" href="{{ $site['logo_url'] }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body data-whatsapp="{{ $site['whatsapp'] }}" data-order-url="{{ route('orders.store') }}">

<!-- ===== الشريط العلوي ===== -->
<div class="topbar">
  <div class="topbar-badges">
    <span class="topbar-badge"><span class="diamond"></span> {{ $site['topbar_badge'] }}</span>
  </div>
  <a href="tel:{{ $site['phone'] }}" class="topbar-phone">{{ $site['phone'] }}</a>
</div>

<!-- ===== الهيدر ===== -->
<header class="site-header">
  <a href="{{ route('home') }}" class="brand">
    <img src="{{ $site['logo_url'] }}" alt="{{ $site['short_name'] }}" class="brand-logo">
  </a>
  <button class="nav-toggle" aria-label="فتح القائمة" aria-expanded="false">☰</button>
  <nav class="site-nav">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a>
    <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">خدماتنا</a>
    <a href="{{ route('countries') }}" class="{{ request()->routeIs('countries') ? 'active' : '' }}">الدول والأسعار</a>
    <a href="{{ route('steps') }}" class="{{ request()->routeIs('steps') ? 'active' : '' }}">خطوات الاستقدام</a>
    <a href="{{ route('why-us') }}" class="{{ request()->routeIs('why-us') ? 'active' : '' }}">لماذا نحن</a>
    <a href="{{ route('cvs') }}" class="{{ request()->routeIs('cvs') ? 'active' : '' }}">السير الذاتية</a>
    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">تواصل معنا</a>
  </nav>
  <a href="{{ request()->routeIs('home') ? '#contact' : route('contact') }}" class="header-cta">اطلب استقدامك الآن</a>
</header>

@yield('content')

<!-- ===== الفوتر ===== -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="footer-brand-row">
          <img src="{{ $site['logo_url'] }}" alt="{{ $site['short_name'] }}" class="footer-logo">
        </div>
        <p>{{ $site['footer_about'] }}</p>
      </div>
      <div>
        <div class="footer-col-title">روابط سريعة</div>
        <div class="footer-links">
          @unless(request()->routeIs('home'))
            <a href="{{ route('home') }}">الرئيسية</a>
          @endunless
          <a href="{{ route('countries') }}">الدول والأسعار</a>
          <a href="{{ route('steps') }}">خطوات الاستقدام</a>
          <a href="{{ route('why-us') }}">لماذا نحن</a>
          <a href="{{ route('cvs') }}">السير الذاتية</a>
          <a href="{{ route('contact') }}">تواصل معنا</a>
        </div>
      </div>
      <div>
        <div class="footer-col-title">تواصل معنا</div>
        <div class="footer-links">
          <a href="tel:{{ $site['phone'] }}" class="ltr">{{ $site['phone'] }}</a>
          <a href="https://api.whatsapp.com/send?phone={{ $site['whatsapp'] }}" target="_blank" rel="noopener" class="ltr">واتساب: +{{ $site['whatsapp'] }}</a>
          <a href="mailto:{{ $site['email'] }}" class="ltr">{{ $site['email'] }}</a>
          <span>{{ $site['address'] }}</span>
        </div>
      </div>
      <div class="footer-badges">
        <img src="{{ asset('images/partners/m.svg') }}" alt="مساند" style="height: 60px; margin-bottom: 8px;">
        <div class="footer-badge">معتمدون لدى منصة <b>مساند</b></div>
      </div>
    </div>
    <div class="footer-copy">© {{ date('Y') }} {{ $site['name'] }} — جميع الحقوق محفوظة</div>
  </div>
</footer>

<!-- ===== شريط وسائل التواصل الجانبي ===== -->
<div class="side-social-bar" aria-label="وسائل التواصل الاجتماعي">
  @if($site['social_x'])
  <a href="{{ $site['social_x'] }}" target="_blank" rel="noopener" class="side-social-btn x-btn" aria-label="منصة إكس">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
  </a>
  @endif
  @if($site['social_instagram'])
  <a href="{{ $site['social_instagram'] }}" target="_blank" rel="noopener" class="side-social-btn ig-btn" aria-label="إنستغرام">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
  </a>
  @endif
  @if($site['social_snapchat'])
  <a href="{{ $site['social_snapchat'] }}" target="_blank" rel="noopener" class="side-social-btn snap-btn" aria-label="سناب شات">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.206.772c-4.664 0-7.317 3.447-7.317 6.474 0 1.542.61 3.011 1.054 3.948.243.513.344.912.106 1.341-.282.507-.946.864-1.696 1.077-.525.15-1.071.309-1.328.67-.184.257-.183.619-.045.932.326.741 1.493 1.139 2.503 1.353.111.023.218.046.319.071.36.088.583.336.578.694-.006.407-.29.83-.846 1.258-.871.669-1.708 1.624-1.642 2.748.058.986.764 1.637 1.724 1.839 1.58.332 3.109-.434 4.195-.975.766-.381 1.411-.703 2.395-.703.988 0 1.632.324 2.4.707 1.085.541 2.612 1.303 4.193.971.961-.202 1.666-.853 1.724-1.839.066-1.124-.771-2.079-1.642-2.748-.556-.428-.84-.851-.846-1.258-.005-.358.218-.606.578-.694.101-.025.208-.048.319-.071 1.01-.214 2.177-.612 2.503-1.353.138-.313.139-.675-.045-.932-.257-.361-.803-.52-1.328-.67-.75-.213-1.414-.57-1.696-1.077-.238-.429-.137-.828.106-1.341.444-.937 1.054-2.406 1.054-3.948 0-3.027-2.653-6.474-7.317-6.474z"/></svg>
  </a>
  @endif
  @if($site['social_tiktok'])
  <a href="{{ $site['social_tiktok'] }}" target="_blank" rel="noopener" class="side-social-btn tt-btn" aria-label="تيك توك">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.04-.1z"/></svg>
  </a>
  @endif
</div>

<!-- ===== أزرار التواصل السريع (واتساب واتصال) ===== -->
<div class="floating-actions">
  <a href="https://api.whatsapp.com/send?phone={{ $site['whatsapp'] }}" target="_blank" rel="noopener" aria-label="تواصل عبر واتساب" class="action-btn wa-float">
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
    <span class="btn-text">واتساب</span>
  </a>
  <a href="tel:{{ $site['phone'] }}" class="action-btn call-float" aria-label="اتصال مباشر">
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1C10.07 21 3 13.93 3 5c0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
    </svg>
    <span class="btn-text">اتصال مباشر</span>
  </a>
</div>
<script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
