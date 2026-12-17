@extends('layouts.app')

@section('title', 'خدماتنا — ' . $site['short_name'])

@section('content')
<section class="page-hero">
  <img src="{{ asset('images/bnr4.png') }}" alt="خدمات استقدام العمالة المنزلية" class="page-hero-bg">
  <div class="kicker fade-up">حلول تناسب احتياج المنزل</div>
  <h1 class="fade-up-1">خدماتنا</h1>
  <p class="fade-up-2">نساعدك في اختيار حل استقدام يناسب طبيعة الأسرة وروتين المنزل اليومي — بخطوات واضحة ومتابعة مستمرة حتى الوصول.</p>
</section>

<!-- شبكة الخدمات -->
<section class="section container">
  <div class="section-head">
    <div class="kicker">ماذا نقدّم؟</div>
    <h2>حلول استقدام متكاملة</h2>
    <p>خدمات مرنة تغطي احتياج كل منزل — من العمالة المنزلية حتى الرعاية المتخصصة.</p>
  </div>
  <div class="grid-3">
    @foreach($services as $service)
    <div class="card card-lift" style="padding: 32px 28px">
      <div class="card-icon">
        @include('partials.service-icon', ['icon' => $service->icon_key])
      </div>
      <h3>{{ $service->title }}</h3>
      <p>{{ $service->full_description ?: $service->short_description }}</p>
    </div>
    @endforeach
  </div>
</section>

<!-- شريط: كل الخدمات عبر مساند -->
<section class="section-md band">
  <div class="container-md" style="text-align: center">
    <h2 class="section-title" style="font-size: clamp(24px, 5.5vw, 34px); margin-bottom: 14px">كل خدماتنا عبر منصة مساند</h2>
    <p style="color: var(--muted); font-size: 16px; line-height: 1.9; margin: 0 auto 36px; max-width: 620px">
      نُنجز التعاقد والإجراءات الرسمية عبر منصة مساند بوضوح وتنظيم — عقد موثّق يحفظ حقوقك، ومتابعة مستمرة في كل مرحلة حتى وصول العاملة إلى منزلك.
    </p>
    <div class="offer-features">
      <span class="offer-feature"><span class="tick">✓</span> جودة مضمونة</span>
      <span class="offer-feature"><span class="tick">✓</span> سرعة إنجاز</span>
      <span class="offer-feature"><span class="tick">✓</span> أسعار تنافسية</span>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-md" style="text-align: center">
  <h2 class="section-title" style="font-size: clamp(24px, 5.5vw, 34px)">أي خدمة تناسب احتياج منزلك؟</h2>
  <p style="color: var(--muted); font-size: 16px; line-height: 1.9; margin: 0 0 30px">تواصل معنا لاستشارة أولية مجانية نساعدك فيها على اختيار الحل المناسب.</p>
  <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap">
    <a href="{{ route('contact') }}" class="btn-gold">ابدأ طلبك الآن</a>
    <a href="{{ route('countries') }}" class="btn-outline">تصفح الدول والأسعار</a>
  </div>
</section>
@endsection
