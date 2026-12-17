@extends('layouts.app')

@section('title', 'خطوات الاستقدام — ' . $site['short_name'])

@section('content')
<section class="page-hero">
  <img src="{{ asset('images/travel.jpeg') }}" alt="متابعة منظمة لطلب الاستقدام" class="page-hero-bg">
  <div class="kicker fade-up">سرعة في المتابعة</div>
  <h1 class="fade-up-1">خطوات الاستقدام</h1>
  <p class="fade-up-2">لأن الوقت مهم… التنظيم يصنع الفرق. رحلة طلبك من أول تواصل حتى ما بعد الوصول.</p>
</section>

<!-- الخط الزمني -->
<section class="section container-sm" style="padding-top: 80px; padding-bottom: 80px">
  <div class="timeline-item">
    <div class="timeline-rail">
      <div class="timeline-num filled">1</div>
      <div class="timeline-line"></div>
    </div>
    <div class="timeline-body">
      <h3>التواصل والاستشارة الأولية</h3>
      <p>تواصل معنا اليوم واستفسر عن حلول استقدام العمالة المنزلية المناسبة لاحتياجك — استشارة أولية مجانية نفهم فيها طبيعة الأسرة وروتين المنزل اليومي.</p>
      <span class="pill">المدة: خلال يوم عمل واحد</span>
    </div>
  </div>
  <div class="timeline-item">
    <div class="timeline-rail">
      <div class="timeline-num">2</div>
      <div class="timeline-line"></div>
    </div>
    <div class="timeline-body">
      <h3>تحديد المتطلبات واختيار العاملة</h3>
      <p>نساعدك في اختيار الدولة والمواصفات المناسبة، ونعرض عليك سيراً ذاتية مرشحة تناسب طبيعة الأسرة — لكل منزل احتياجه الخاص.</p>
      <span class="pill">المدة: 1–3 أيام</span>
    </div>
  </div>
  <div class="timeline-item">
    <div class="timeline-rail">
      <div class="timeline-num">3</div>
      <div class="timeline-line"></div>
    </div>
    <div class="timeline-body">
      <h3>التعاقد عبر منصة مساند</h3>
      <p>ننجز التعاقد والإجراءات الرسمية عبر منصة مساند بوضوح وتنظيم — عقد موثق يحفظ حقوقك بإشراف وزارة الموارد البشرية.</p>
      <span class="pill">المدة: 1–2 يوم</span>
    </div>
  </div>
  <div class="timeline-item">
    <div class="timeline-rail">
      <div class="timeline-num">4</div>
      <div class="timeline-line"></div>
    </div>
    <div class="timeline-body">
      <h3>إجراءات السفر والتأشيرة</h3>
      <p>نتابع الفحص الطبي، التأشيرة، وحجز التذاكر في بلد العاملة — مع تحديثات مستمرة عن حالة الطلب في كل مرحلة.</p>
      <span class="pill">المدة: حسب الدولة (30–90 يوماً)</span>
    </div>
  </div>
  <div class="timeline-item">
    <div class="timeline-rail">
      <div class="timeline-num">5</div>
    </div>
    <div class="timeline-body" style="padding-bottom: 0">
      <h3>الوصول والمتابعة المستمرة</h3>
      <p>الدعم لا يتوقف بعد تقديم الطلب — نبقى على تواصل للرد على الاستفسارات وتوضيح الحالة، حتى بعد وصول العاملة إلى منزلك.</p>
      <span class="pill">متابعة دائمة</span>
    </div>
  </div>
</section>

<!-- المتطلبات -->
<section class="section-md band">
  <div class="container-md">
    <h2 class="section-title" style="font-size: clamp(26px, 2.6vw, 34px); text-align: center; margin-bottom: 40px">ماذا نحتاج منك؟</h2>
    <div class="grid-3" style="gap: 20px">
      <div class="card" style="border-radius: 16px; padding: 28px; text-align: center">
        <div style="font-family: var(--font-head); font-weight: 800; font-size: 26px; color: var(--gold); margin-bottom: 10px">1</div>
        <div style="font-weight: 700; font-size: 16px; color: var(--dark); margin-bottom: 8px">حساب في منصة مساند</div>
        <div style="font-size: 13.5px; color: var(--muted); line-height: 1.9">تسجيل بسيط عبر النفاذ الوطني — نساعدك فيه إن لم يكن لديك حساب.</div>
      </div>
      <div class="card" style="border-radius: 16px; padding: 28px; text-align: center">
        <div style="font-family: var(--font-head); font-weight: 800; font-size: 26px; color: var(--gold); margin-bottom: 10px">2</div>
        <div style="font-weight: 700; font-size: 16px; color: var(--dark); margin-bottom: 8px">الأهلية المالية</div>
        <div style="font-size: 13.5px; color: var(--muted); line-height: 1.9">استيفاء اشتراطات مساند لإصدار تأشيرة الاستقدام.</div>
      </div>
      <div class="card" style="border-radius: 16px; padding: 28px; text-align: center">
        <div style="font-family: var(--font-head); font-weight: 800; font-size: 26px; color: var(--gold); margin-bottom: 10px">3</div>
        <div style="font-weight: 700; font-size: 16px; color: var(--dark); margin-bottom: 8px">تحديد احتياجك</div>
        <div style="font-size: 13.5px; color: var(--muted); line-height: 1.9">نوع الخدمة والمواصفات المفضلة — والباقي علينا.</div>
      </div>
    </div>
  </div>
</section>

<section class="section-md" style="text-align: center">
  <h2 class="section-title" style="font-size: clamp(26px, 2.6vw, 34px)">جاهز تبدأ بطريقة أسهل؟</h2>
  <p style="color: var(--muted); font-size: 16px; line-height: 1.9; margin: 0 0 30px">ابدأ بخطوة بسيطة — والباقي نتولاه بتنظيم ووضوح.</p>
  <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap">
    <a href="{{ route('contact') }}" class="btn-gold">ابدأ طلبك الآن</a>
    <a href="{{ route('countries') }}" class="btn-outline">تصفح الدول والأسعار</a>
  </div>
</section>
@endsection
