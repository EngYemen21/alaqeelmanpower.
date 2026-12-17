@extends('layouts.app')

@section('title', 'الدول والأسعار — ' . $site['short_name'])

@section('content')
<section class="page-hero">
  <img src="{{ asset('images/bnr2.png') }}" alt="الدول والأسعار" class="page-hero-bg">
  <div class="kicker fade-up">أسعار واضحة وشاملة</div>
  <h1 class="fade-up-1">الدول والأسعار</h1>
  <p class="fade-up-2">خيارات متنوعة من عدة دول بأسعار واضحة بدون رسوم مخفية — والتعاقد عبر منصة مساند.</p>
</section>

<section class="section container" style="padding-top: 64px; padding-bottom: 80px">
  <div class="grid-3">
    @foreach($countries as $country)
    <div class="country-card">
      <div class="flag-circle-wrap"><img src="{{ $country->flag_url }}" alt="علم {{ $country->name }}" class="flag-circle"></div>
      <div class="country-top"><h3>{{ $country->name }}</h3><span class="pill">{{ $country->badge_text }}</span></div>
      <div class="country-price">
        <span class="amount" style="font-size: 38px">{{ $country->formatted_price }}</span>
        <span class="currency">ريال سعودي</span>
        @if($country->is_tax_inclusive)
          <span class="tax-tag">شامل الضريبة</span>
        @endif
      </div>
      <div class="country-note">{{ $country->short_note }}</div>
      @if(!empty($country->features))
      <div class="country-features">
        @foreach($country->features as $feat)
          <div class="feat"><span class="check">✓</span> {{ $feat }}</div>
        @endforeach
      </div>
      @endif
      <a href="{{ route('contact', ['country' => $country->name]) }}" class="country-cta">اطلب من {{ $country->name }}</a>
    </div>
    @endforeach
  </div>
  <p class="price-note">الأسعار تقريبية وقابلة للتحديث حسب باقات مساند — تواصل معنا لتأكيد السعر النهائي.</p>
</section>
@endsection
