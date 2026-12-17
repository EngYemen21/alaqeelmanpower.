@extends('layouts.app')

@section('title', 'السير الذاتية — ' . $site['short_name'])

@section('content')
<section class="page-hero">
  <img src="{{ asset('images/bnr4.png') }}" alt="عاملة منزلية في المنزل" class="page-hero-bg">
  <div class="kicker fade-up">اختر ما يناسبك</div>
  <h1 class="fade-up-1">السير الذاتية المتاحة</h1>
  <p class="fade-up-2">تصفح سيراً ذاتية مرشحة ومدققة — واطلب من يناسب احتياج منزلك مباشرة عبر واتساب.</p>
</section>

<section class="section container" style="padding-top: 56px; padding-bottom: 80px">
  <div class="cv-filters">
    <button class="cv-filter active" data-filter="الكل">الكل</button>
    @foreach($countries as $country)
      <button class="cv-filter" data-filter="{{ $country->name }}">
        <img src="{{ $country->flag_url }}" alt="" class="flag flag-sm">{{ $country->name }}
      </button>
    @endforeach
  </div>
  <div class="grid-3">
    @forelse($cvs as $cv)
    <div class="cv-card" data-nationality="{{ $cv->country?->name }}" data-ref="{{ $cv->ref_code }}" data-role="{{ $cv->role }}">
      <div class="cv-head">
        @if($cv->photo_url)
          <img src="{{ $cv->photo_url }}" alt="{{ $cv->name }}" class="cv-avatar" style="object-fit: cover;">
        @else
          <div class="cv-avatar">{{ $cv->initial }}</div>
        @endif
        <div class="cv-name-wrap">
          <div class="cv-name">{{ $cv->name }}</div>
          <div class="cv-role">
            @if($cv->country)
              <img src="{{ $cv->country->flag_url }}" alt="" class="flag flag-sm">{{ $cv->country->name }} ·
            @endif
            {{ $cv->role }}
          </div>
        </div>
        <span class="cv-ref">{{ $cv->ref_code }}</span>
      </div>
      <div class="cv-details">
        @if($cv->age)<div><span>العمر:</span> <b>{{ $cv->age }} سنة</b></div>@endif
        @if($cv->religion)<div><span>الديانة:</span> <b>{{ $cv->religion }}</b></div>@endif
        @if($cv->marital_status)<div><span>الحالة:</span> <b>{{ $cv->marital_status }}</b></div>@endif
        @if($cv->experience)<div><span>الخبرة:</span> <b>{{ $cv->experience }}</b></div>@endif
        @if($cv->languages)<div class="full"><span>اللغات:</span> <b>{{ $cv->languages }}</b></div>@endif
      </div>
      @if(!empty($cv->skills))
      <div class="cv-skills">
        @foreach($cv->skills as $skill)
          <span class="cv-skill">{{ $skill }}</span>
        @endforeach
      </div>
      @endif
      <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:auto;">
        @if($cv->status === 'reserved')
          <button class="cv-request" style="opacity:0.75" disabled>محجوزة حالياً</button>
        @else
          <button class="cv-request">اطلب هذه السيرة عبر واتساب</button>
        @endif
        @if($cv->pdf_url)
          <a href="{{ $cv->pdf_url }}" target="_blank" rel="noopener" class="btn-outline" style="width:100%; text-align:center; padding:10px 14px; font-size:13.5px;">عرض ملف السيرة (PDF)</a>
        @endif
      </div>
    </div>
    @empty
    <div style="grid-column: 1 / -1; text-align:center; padding: 48px 16px; color: var(--muted);">
      لا توجد سير ذاتية متاحة حالياً — تواصل معنا عبر واتساب للاطلاع على أحدث السير المتوفرة.
    </div>
    @endforelse
  </div>
  <p class="price-note">السير الذاتية أعلاه محدثة باستمرار — تواصل معنا للاطلاع على المزيد من الخيارات المتاحة حالياً.</p>
</section>
@endsection
