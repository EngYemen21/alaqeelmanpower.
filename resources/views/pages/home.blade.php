@extends('layouts.app')

@section('title', $site['short_name'] . ' — استقدام العمالة المنزلية')

@section('content')
<!-- ===== الهيرو ===== -->
<section id="top" class="section container split split-hero" style="padding-top: 52px; padding-bottom: 84px">
  <div class="fade-up">
    <h1 style="font-family: var(--font-head); font-weight: 800; font-size: clamp(29px, 7vw, 58px); line-height:0.5; margin: 0 0 20px; color: var(--dark)">
      استقدام أسهل…<br>
      <p style="color: var(--gold); ">وراحة أكثر لبيتك</p>
    </h1>
    <p style="font-size: 17px; line-height: 2; color: var(--muted); margin: 0 0 36px; max-width: 520px">
      حلول منظمة لاستقدام العمالة المنزلية بخطوات واضحة، متابعة مستمرة، وتجربة أكثر راحة — من أول تواصل حتى وصول العاملة إلى منزلك.
    </p>
    <div class="hero-cta">
      <a href="#contact" class="btn-gold">ابدأ طلبك اليوم</a>
      <a href="#countries" class="btn-outline">تصفح الدول والأسعار</a>
    </div>
    <div class="hero-stats">
      <div class="hero-stat">
        <div class="hero-stat-num">+{{ max($countries->count(), 5) }}</div>
        <div class="hero-stat-label">دول متاحة للاستقدام</div>
      </div>
      <div class="hero-stat-divider"></div>
      <div class="hero-stat">
        <div class="hero-stat-num">5</div>
        <div class="hero-stat-label">خطوات واضحة ومنظمة</div>
      </div>
      <div class="hero-stat-divider"></div>
      <div class="hero-stat">
        <div class="hero-stat-num">100%</div>
        <div class="hero-stat-label">متابعة حتى الوصول</div>
      </div>
    </div>
  </div>
  <div class="framed" style="animation: fadeUp 0.7s ease 0.15s both">
    <div class="hero-slider" data-slider>
      @foreach($slides as $index => $slide)
        <div class="slide {{ $index === 0 ? 'active' : '' }}">
          <img src="{{ $slide->image_url }}" alt="{{ $slide->alt_text }}" @if($index > 0) loading="lazy" @endif>
        </div>
      @endforeach
      <button class="slider-arrow prev" aria-label="الشريحة السابقة">‹</button>
      <button class="slider-arrow next" aria-label="الشريحة التالية">›</button>
      <div class="slider-dots"></div>
    </div>
  </div>
</section>

@if($showOffers && $offerCountries->isNotEmpty())
<!-- ===== عروض الصيف ===== -->
<section id="offers" class="section offers-section">
  <div class="container">
    <div class="section-head offers-head">
      <div class="kicker">عرض لفترة محدودة</div>
      <h2>
        <svg class="offers-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"></path></svg>
        استمتعي بالصيف
      </h2>
      <p>عاملات منزلية من نخبة الدول بأسعار تنافسية — باقات الصيف الخاصة.</p>
    </div>
    <div class="offers-grid">
      @foreach($offerCountries as $country)
      <div class="offer-card">
        <span class="offer-ribbon">عرض الصيف</span>
        <div class="offer-flag-wrap"><img src="{{ $country->flag_url }}" alt="علم {{ $country->name }}" class="offer-flag"></div>
        <div class="offer-country">{{ $country->name }}</div>
        <div class="offer-price">
          <span class="offer-amount">{{ $country->formatted_offer_price }}</span>
          <span class="offer-cur">ريال</span>
          @if($country->is_tax_inclusive)
            <span class="tax-tag">شامل الضريبة</span>
          @endif
        </div>
        <button class="offer-order" data-country="{{ $country->name }}" data-price="{{ $country->formatted_offer_price }}">اطلب الآن</button>
      </div>
      @endforeach
    </div>
    <div class="offer-features">
      <span class="offer-feature"><span class="tick">✓</span> جودة مضمونة</span>
      <span class="offer-feature"><span class="tick">✓</span> سرعة إنجاز</span>
      <span class="offer-feature"><span class="tick">✓</span> أسعار تنافسية</span>
    </div>
    <p class="offer-note">الأسعار ضمن عرض الصيف لفترة محدودة وقابلة للتحديث حسب باقات مساند — تواصل معنا لتأكيد السعر النهائي.</p>
  </div>
</section>
@endif

<!-- ===== خدماتنا ===== -->
<section id="services" class="section band">
  <div class="container">
    <div class="section-head">
      <div class="kicker">خدماتنا</div>
      <h2>حلول تناسب احتياج المنزل</h2>
      <p>نساعدك في اختيار حل استقدام يناسب طبيعة الأسرة وروتين المنزل اليومي.</p>
    </div>
    <div class="grid-4" style="gap: 24px">
      @foreach($services as $service)
      <div class="card card-lift">
        <div class="card-icon">
          @include('partials.service-icon', ['icon' => $service->icon_key])
        </div>
        <h3>{{ $service->title }}</h3>
        <p>{{ $service->short_description }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ===== الدول والأسعار ===== -->
<section id="countries" class="section container">
  <div class="section-head">
    <div class="kicker">الدول والأسعار</div>
    <h2>استقدم عاملتك الآن من</h2>
    <p>أسعار واضحة وشاملة — بدون رسوم مخفية.</p>
  </div>
  <div class="grid-3">
    @foreach($countries as $country)
    <div class="country-card">
      <div class="flag-circle-wrap"><img src="{{ $country->flag_url }}" alt="علم {{ $country->name }}" class="flag-circle"></div>
      <div class="country-top"><h3>{{ $country->name }}</h3><span class="pill">{{ $country->badge_text }}</span></div>
      <div class="country-price">
        <span class="amount">{{ $country->formatted_price }}</span>
        <span class="currency">ريال سعودي</span>
        @if($country->is_tax_inclusive)
          <span class="tax-tag">شامل الضريبة</span>
        @endif
      </div>
      <div class="country-note" style="border-top: 1px dashed var(--line-dash); padding-top: 12px; font-size: 13.5px">{{ $country->short_note }}</div>
      <a href="#contact" class="country-cta" data-select-country="{{ $country->name }}">اطلب من {{ $country->name }}</a>
    </div>
    @endforeach
  </div>
  <p class="price-note">الأسعار تقريبية وقابلة للتحديث حسب باقات مساند — تواصل معنا لتأكيد السعر النهائي.</p>
</section>

<!-- ===== خطوات الاستقدام ===== -->
<section id="steps" class="section" style="background: var(--dark)">
  <div class="container split split-1-12">
    <div class="framed frame-flip split-media-last hide-on-mobile" style="--frame-color: rgba(194,161,77,0.4)">
      <img src="{{ asset('images/hero-living-room.jpeg') }}" alt="متابعة منظمة للطلب" style="height: 440px; object-fit: cover;" loading="lazy">
    </div>
    <div>
      <div class="kicker" style="color: var(--gold-light); font-weight: 700; font-size: 14px; margin-bottom: 12px">خطوات الاستقدام</div>
      <h2 style="font-family: var(--font-head); font-weight: 800; font-size:22px; line-height:2; margin: 0 0 16px; color: var(--cream)">لأن الوقت مهم… التنظيم يصنع الفرق</h2>
      <p style="color: var(--dark-text); font-size: 16px; line-height: 2; margin: 0 0 40px">متابعة مستمرة وتنسيق منظم يساعدانك على إنجاز الطلب بسلاسة ووضوح.</p>
      <div style="display: grid; gap: 22px">
        <div style="display: flex; gap: 18px; align-items: flex-start">
          <div style="min-width: 46px; height: 46px; border-radius: 50%; border: 1.5px solid var(--gold-light); color: var(--gold-light); display: flex; align-items: center; justify-content: center; font-family: var(--font-head); font-weight: 700; font-size: 18px">1</div>
          <div><div style="font-weight: 700; font-size: 17px; color: var(--cream); margin-bottom: 4px">تأكيد الطلب والاستشارة</div><div style="font-size: 14px; color: var(--dark-text); line-height: 1.9">تواصل معنا واستفسر عن حلول الاستقدام المناسبة لاحتياجك.</div></div>
        </div>
        <div style="display: flex; gap: 18px; align-items: flex-start">
          <div style="min-width: 46px; height: 46px; border-radius: 50%; border: 1.5px solid var(--gold-light); color: var(--gold-light); display: flex; align-items: center; justify-content: center; font-family: var(--font-head); font-weight: 700; font-size: 18px">2</div>
          <div><div style="font-weight: 700; font-size: 17px; color: var(--cream); margin-bottom: 4px">تحديد المتطلبات واختيار العاملة</div><div style="font-size: 14px; color: var(--dark-text); line-height: 1.9">نساعدك في اختيار الدولة والمواصفات المناسبة لطبيعة الأسرة.</div></div>
        </div>
        <div style="display: flex; gap: 18px; align-items: flex-start">
          <div style="min-width: 46px; height: 46px; border-radius: 50%; border: 1.5px solid var(--gold-light); color: var(--gold-light); display: flex; align-items: center; justify-content: center; font-family: var(--font-head); font-weight: 700; font-size: 18px">3</div>
          <div><div style="font-weight: 700; font-size: 17px; color: var(--cream); margin-bottom: 4px">ترتيب إجراءات الاستقدام</div><div style="font-size: 14px; color: var(--dark-text); line-height: 1.9">ننجز التعاقد والإجراءات عبر منصة مساند بوضوح وتنظيم في كل خطوة.</div></div>
        </div>
        <div style="display: flex; gap: 18px; align-items: flex-start">
          <div style="min-width: 46px; height: 46px; border-radius: 50%; border: 1.5px solid var(--gold-light); color: var(--gold-light); display: flex; align-items: center; justify-content: center; font-family: var(--font-head); font-weight: 700; font-size: 18px">4</div>
          <div><div style="font-weight: 700; font-size: 17px; color: var(--cream); margin-bottom: 4px">متابعة ما بعد الوصول</div><div style="font-size: 14px; color: var(--dark-text); line-height: 1.9">الدعم لا يتوقف بعد تقديم الطلب — نبقى على تواصل للرد على الاستفسارات وتوضيح الحالة في كل مرحلة.</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== لماذا نحن ===== -->
<section id="why" class="section container split split-11">
  <div>
    <div class="kicker" style="color: var(--gold); font-weight: 700; font-size: 14px; margin-bottom: 12px">لماذا نحن</div>
    <h2 style="font-family: var(--font-head); font-weight: 800; font-size:20px; margin: 0 0 16px; color: var(--dark)">تجربة أكثر مهنيةً واطمئناناً</h2>
    <p style="color: var(--muted); font-size: 16px; line-height: 2; margin: 0 0 36px">من أول تواصل حتى متابعة الطلب، نحرص على الوضوح والتنظيم في كل خطوة.</p>
    <div class="grid-2" style="gap: 18px">
      <div class="card card-light" style="border-radius: 16px; padding: 22px">
        <div style="font-weight: 700; font-size: 16px; color: var(--dark); margin-bottom: 6px; display: flex; align-items: center; gap: 8px"><span class="diamond" style="width: 8px; height: 8px; background: var(--gold)"></span> خطوات واضحة</div>
        <div style="font-size: 13.5px; color: var(--muted); line-height: 1.8">إجراءات منظمة تعرف فيها ماذا يحدث في كل مرحلة.</div>
      </div>
      <div class="card card-light" style="border-radius: 16px; padding: 22px">
        <div style="font-weight: 700; font-size: 16px; color: var(--dark); margin-bottom: 6px; display: flex; align-items: center; gap: 8px"><span class="diamond" style="width: 8px; height: 8px; background: var(--gold)"></span> متابعة مستمرة</div>
        <div style="font-size: 13.5px; color: var(--muted); line-height: 1.8">تحديثات دورية عن حالة الطلب حتى الوصول.</div>
      </div>
      <div class="card card-light" style="border-radius: 16px; padding: 22px">
        <div style="font-weight: 700; font-size: 16px; color: var(--dark); margin-bottom: 6px; display: flex; align-items: center; gap: 8px"><span class="diamond" style="width: 8px; height: 8px; background: var(--gold)"></span> تواصل مهني</div>
        <div style="font-size: 13.5px; color: var(--muted); line-height: 1.8">ردود واضحة وقنوات تواصل سهلة طوال الرحلة.</div>
      </div>
      <div class="card card-light" style="border-radius: 16px; padding: 22px">
        <div style="font-weight: 700; font-size: 16px; color: var(--dark); margin-bottom: 6px; display: flex; align-items: center; gap: 8px"><span class="diamond" style="width: 8px; height: 8px; background: var(--gold)"></span> مرونة أكبر</div>
        <div style="font-size: 13.5px; color: var(--muted); line-height: 1.8">خيارات مناسبة تراعي احتياج كل منزل وميزانيته.</div>
      </div>
    </div>
  </div>
  <div class="framed">
    <img src="{{ asset('images/travel.jpeg') }}" alt="استشارة تناسب احتياج المنزل" style="height: 460px; object-position: 0% 100%" loading="lazy">
  </div>
</section>

@if($testimonials->isNotEmpty())
<!-- ===== آراء العملاء ===== -->
<section class="section band testimonials-section">
  <div class="container">
    <div class="section-head">
      <div class="kicker">آراء العملاء</div>
      <h2 style="margin: 0">الثقة تبدأ من التفاصيل</h2>
    </div>
  </div>
  <div class="testimonials-marquee">
    <div class="testimonials-track">
      @for($copy = 0; $copy < 2; $copy++)
      <div class="testimonials-set" @if($copy > 0) aria-hidden="true" @endif>
        @foreach($testimonials as $item)
        <div class="testimonial">
          <div class="testimonial-stars">{{ $item->stars }}</div>
          <p class="testimonial-text">{{ $item->content }}</p>
          <div class="testimonial-person">
            <div class="testimonial-avatar">{{ $item->initial }}</div>
            <div>
              <div class="testimonial-name">{{ $item->client_name }}</div>
              <div class="testimonial-city">{{ $item->city }}</div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
      @endfor
    </div>
  </div>
  <div class="testimonials-slider" data-slider>
    @foreach($testimonials as $index => $item)
    <div class="slide {{ $index === 0 ? 'active' : '' }}">
      <div class="testimonial">
        <div class="testimonial-stars">{{ $item->stars }}</div>
        <p class="testimonial-text">{{ $item->content }}</p>
        <div class="testimonial-person">
          <div class="testimonial-avatar">{{ $item->initial }}</div>
          <div>
            <div class="testimonial-name">{{ $item->client_name }}</div>
            <div class="testimonial-city">{{ $item->city }}</div>
          </div>
        </div>
      </div>
    </div>
    @endforeach
    <button class="slider-arrow prev" aria-label="السابق">‹</button>
    <button class="slider-arrow next" aria-label="التالي">›</button>
    <div class="slider-dots"></div>
  </div>
</section>
@endif

@if($partners->isNotEmpty())
<!-- ===== شركاؤنا ===== -->
<section id="partners" class="section partners-section">
  <div class="container">
    <div class="section-head">
      <div class="kicker">شركاء النجاح</div>
      <h2>جهات رسمية نعتمد لديها</h2>
      <p>نعمل ضمن منظومة رسمية موثوقة تحفظ حقوقك في كل خطوة من رحلة الاستقدام.</p>
    </div>
    <div class="partners-marquee">
      <div class="partners-track">
        @for($copy = 0; $copy < 4; $copy++)
        <div class="partners-set" @if($copy > 0) aria-hidden="true" @endif>
          @foreach($partners as $partner)
          <div class="partner">
            <img src="{{ $partner->logo_url }}" alt="{{ $copy === 0 ? $partner->name : '' }}" class="partner-logo">
          </div>
          @endforeach
        </div>
        @endfor
      </div>
    </div>
  </div>
</section>
@endif

<!-- ===== تواصل / اطلب ===== -->
<section id="contact" class="section container split split-1-11" style="align-items: stretch">
  <div style="position: relative; border-radius: 24px; overflow: hidden; min-height: 480px">
    <img src="{{ asset('images/support-1.png') }}" alt="الدعم لا يتوقف بعد تقديم الطلب" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; object-position: 0% 20%" loading="lazy">
    <div style="position: absolute; inset: 0; background: linear-gradient(15deg, rgba(52,55,59,0.85) 0%, rgba(52,55,59,0.15) 60%)"></div>
    <div style="position: absolute; bottom: 0; right: 0; left: 0; padding: 36px">
      <h3 style="font-family: var(--font-head); font-weight: 800; font-size: 26px; color: var(--cream); margin: 0 0 10px">الدعم لا يتوقف بعد تقديم الطلب</h3>
      <p style="color: #D8DADC; font-size: 14.5px; line-height: 1.9; margin: 0">نبقى على تواصل للرد على الاستفسارات وتوضيح الحالة في كل مرحلة من الرحلة.</p>
    </div>
  </div>
  <div class="form-card">
    <div class="kicker" style="color: var(--gold); font-weight: 700; font-size: 14px; margin-bottom: 10px">جاهز تبدأ بطريقة أسهل؟</div>
    <h2 style="font-family: var(--font-head); font-weight: 800; font-size: 30px; margin: 0 0 8px; color: var(--dark)">ابدأ طلبك الآن</h2>
    <form class="form-grid" data-order-form data-source="home" action="{{ route('orders.store') }}" method="POST" novalidate>
      @csrf
      <input type="hidden" name="source" value="home">
      <div class="form-error" role="alert"></div>
      <div class="form-success" role="status" style="display:none; padding: 12px 16px; border-radius: 12px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 14px; font-weight: 600;"></div>
      <div class="form-row">
        <input class="form-input" name="name" placeholder="الاسم الكريم" autocomplete="name">
        <input class="form-input" name="phone" type="tel" placeholder="رقم الجوال" autocomplete="tel" inputmode="tel">
      </div>
      <div class="form-row">
        <select class="form-input" name="service">
          @foreach($allServices as $service)
            <option value="{{ $service->title }}">{{ $service->title }}</option>
          @endforeach
        </select>
        <select class="form-input" name="country">
          @foreach($countries as $country)
            <option value="{{ $country->name }}">{{ $country->name }}</option>
          @endforeach
        </select>
      </div>
      <textarea class="form-input" name="notes" placeholder="ملاحظات إضافية (اختياري)" rows="3"></textarea>
      <button type="submit" class="btn-gold" style="width: 100%">اطلب استقدامك الآن</button>
    </form>
    <div style="display: flex; gap: 28px; margin-top: 28px; padding-top: 22px; border-top: 1px solid var(--line-3); font-size: 14px; flex-wrap: wrap">
      <div><div style="color: var(--muted-2); font-size: 12px; margin-bottom: 3px">اتصال مباشر</div><a href="tel:{{ $site['phone'] }}" style="color: var(--dark); font-weight: 700; text-decoration: none; direction: ltr; display: inline-block">{{ $site['phone'] }}</a></div>
      <div><div style="color: var(--muted-2); font-size: 12px; margin-bottom: 3px">واتساب</div><a href="https://api.whatsapp.com/send?phone={{ $site['whatsapp'] }}" target="_blank" rel="noopener" style="color: var(--dark); font-weight: 700; text-decoration: none; direction: ltr; display: inline-block">+{{ $site['whatsapp'] }}</a></div>
      <div><div style="color: var(--muted-2); font-size: 12px; margin-bottom: 3px">العنوان</div><span style="color: var(--dark); font-weight: 700">{{ $site['address'] }}</span></div>
    </div>
  </div>
</section>
@endsection
