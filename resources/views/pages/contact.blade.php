@extends('layouts.app')

@section('title', 'تواصل معنا — ' . $site['short_name'])

@section('content')
<section class="page-hero no-overlay" style="min-height: 450px; padding-top: 0; padding-bottom: 0;">
  <img src="{{ asset('images/bnr3.png') }}" alt="دعم وتواصل مستمر" class="page-hero-bg" style="opacity: 1;">
</section>

<!-- بطاقات التواصل -->
<section style="padding: 64px 6% 0">
  <div class="container-md">
    <div class="grid-4">
      <a href="tel:{{ $site['phone'] }}" class="contact-card">
        <div class="icon-wrap"><span class="icon-diamond" style="width: 12px; height: 12px"></span></div>
        <div class="label">اتصال مباشر</div>
        <div class="value ltr">{{ $site['phone'] }}</div>
      </a>
      <a href="https://api.whatsapp.com/send?phone={{ $site['whatsapp'] }}" target="_blank" rel="noopener" class="contact-card">
        <div class="icon-wrap"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px; fill: var(--gold); opacity: 0.85" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg></div>
        <div class="label">واتساب</div>
        <div class="value ltr">+{{ $site['whatsapp'] }}</div>
      </a>
      <a href="mailto:{{ $site['email'] }}" class="contact-card">
        <div class="icon-wrap"><span class="icon-circle" style="width: 12px; height: 12px"></span></div>
        <div class="label">البريد الإلكتروني</div>
        <div class="value ltr" style="font-size: 13px">{{ $site['email'] }}</div>
      </a>
      <div class="contact-card">
        <div class="icon-wrap"><span class="icon-square" style="width: 12px; height: 12px"></span></div>
        <div class="label">العنوان</div>
        <div class="value">{{ $site['address'] }}</div>
      </div>
    </div>
  </div>
</section>

<!-- النموذج -->
<section style="padding: 64px 6% 88px">
  <div class="container-md">
    <div class="form-card" style="max-width: 800px; margin: 0 auto;">
      <div style="text-align: center; margin-bottom: 36px">
        <div class="kicker" style="color: var(--gold); font-weight: 700; font-size: 14px; margin-bottom: 8px">جاهز تبدأ بطريقة أسهل؟</div>
        <h2 style="font-family: var(--font-head); font-weight: 800; font-size: 30px; margin: 0 0 8px; color: var(--dark)">ابدأ طلبك الآن</h2>
        <p style="color: var(--muted); font-size: 14.5px; line-height: 1.9; margin: 0">عبّئ النموذج وسيتم تسجيل طلبك وتحويلك لواتساب مباشرة.</p>
      </div>
      <form class="form-grid" data-order-form data-source="contact" action="{{ route('orders.store') }}" method="POST" novalidate style="max-width: 720px; margin: 0 auto">
        @csrf
        <input type="hidden" name="source" value="contact">
        <div class="form-error" role="alert"></div>
        <div class="form-success" role="status" style="display:none; padding: 12px 16px; border-radius: 12px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 14px; font-weight: 600;"></div>
        <div class="form-row">
          <input class="form-input" name="name" placeholder="الاسم الكريم" autocomplete="name">
          <input class="form-input" name="phone" type="tel" placeholder="رقم الجوال" autocomplete="tel" inputmode="tel">
        </div>
        <div class="form-row">
          <select class="form-input" name="service">
            @foreach($services as $service)
              <option value="{{ $service->title }}">{{ $service->title }}</option>
            @endforeach
          </select>
          <select class="form-input" name="country">
            @foreach($countries as $country)
              <option value="{{ $country->name }}" @selected(request('country') === $country->name)>{{ $country->name }}</option>
            @endforeach
          </select>
        </div>
        <textarea class="form-input" name="notes" placeholder="ملاحظات إضافية (اختياري)" rows="3"></textarea>
        <button type="submit" class="btn-gold" style="width: 100%">اطلب استقدامك الآن</button>
      </form>
      <div style="display: flex; gap: 28px; margin-top: 28px; padding-top: 22px; border-top: 1px solid var(--line-3); font-size: 14px; flex-wrap: wrap; justify-content: center">
        <div style="text-align: center"><div style="color: var(--muted-2); font-size: 12px; margin-bottom: 3px">أوقات العمل</div><span style="color: var(--dark); font-weight: 700">{{ $site['working_hours'] }}</span></div>
        <div style="text-align: center"><div style="color: var(--muted-2); font-size: 12px; margin-bottom: 3px">الرقم الموحد</div><a href="tel:{{ $site['phone'] }}" style="color: var(--dark); font-weight: 700; text-decoration: none; direction: ltr; display: inline-block">{{ $site['phone'] }}</a></div>
        <div style="text-align: center"><div style="color: var(--muted-2); font-size: 12px; margin-bottom: 3px">البريد الإلكتروني</div><a href="mailto:{{ $site['email'] }}" style="color: var(--dark); font-weight: 700; text-decoration: none; direction: ltr; display: inline-block">{{ $site['email'] }}</a></div>
      </div>
    </div>
  </div>
</section>
@endsection
