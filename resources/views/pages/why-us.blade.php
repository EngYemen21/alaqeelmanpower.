@extends('layouts.app')

@section('title', 'لماذا نحن — ' . $site['short_name'])

@section('content')
<section class="page-hero">
  <img src="{{ asset('images/bnr.png') }}" alt="استشارة تناسب احتياج المنزل" class="page-hero-bg">
  <div class="kicker fade-up">الثقة تبدأ من التفاصيل</div>
  <h1 class="fade-up-1">لماذا حمد العقيل للاستقدام؟</h1>
  <p class="fade-up-2">تجربة أكثر مهنيةً واطمئناناً — من أول تواصل حتى متابعة الطلب، نحرص على الوضوح والتنظيم في كل خطوة.</p>
</section>

<!-- مقدمة مع صورة -->
<section class="section container split split-11" style="padding-top: 80px; padding-bottom: 80px">
  <div class="framed split-media-last">
    <img src="{{ asset('images/consultation.jpeg') }}" alt="استشارة تناسب احتياج المنزل" style="height: 460px; object-position: 0% 100%">
  </div>
  <div>
    <h2 style="font-family: var(--font-head); font-weight: 800; font-size: clamp(26px, 2.8vw, 36px); margin: 0 0 18px; color: var(--dark)">لكل منزل احتياجه الخاص</h2>
    <p style="color: var(--muted); font-size: 16px; line-height: 2.1; margin: 0 0 18px">لا نتعامل مع الاستقدام كإجراء واحد يناسب الجميع. نساعدك في اختيار حل استقدام يناسب طبيعة الأسرة وروتين المنزل اليومي — من اختيار الدولة والمواصفات، حتى متابعة ما بعد الوصول.</p>
    <p style="color: var(--muted); font-size: 16px; line-height: 2.1; margin: 0 0 30px">من أول تواصل حتى متابعة الطلب، نحرص على الوضوح والتنظيم في كل خطوة — لأن الثقة تبدأ من التفاصيل.</p>
    <a href="{{ route('contact') }}" class="btn-gold" style="padding: 15px 34px; font-size: 15px">اختر ما يناسبك</a>
  </div>
</section>

<!-- شبكة القيم -->
<section class="section band" style="padding-top: 80px; padding-bottom: 80px">
  <div class="container">
    <h2 class="section-title" style="font-size: clamp(26px, 2.6vw, 34px); text-align: center; margin-bottom: 48px">ما الذي يميز تجربتنا؟</h2>
    <div class="grid-3">
      <div class="card card-lift" style="padding: 32px 28px">
        <div class="card-icon" style="margin-bottom: 18px"><span class="icon-diamond"></span></div>
        <h3>خطوات واضحة</h3>
        <p>إجراءات منظمة تعرف فيها ماذا يحدث في كل مرحلة — بدون غموض أو مفاجآت.</p>
      </div>
      <div class="card card-lift" style="padding: 32px 28px">
        <div class="card-icon" style="margin-bottom: 18px"><span class="icon-circle"></span></div>
        <h3>متابعة مستمرة</h3>
        <p>تحديثات دورية عن حالة الطلب — من التعاقد حتى وصول العاملة إلى منزلك.</p>
      </div>
      <div class="card card-lift" style="padding: 32px 28px">
        <div class="card-icon" style="margin-bottom: 18px"><span class="icon-square"></span></div>
        <h3>تواصل مهني</h3>
        <p>ردود واضحة وقنوات تواصل سهلة — نبقى على تواصل للرد على الاستفسارات في كل مرحلة.</p>
      </div>
      <div class="card card-lift" style="padding: 32px 28px">
        <div class="card-icon" style="margin-bottom: 18px"><span class="icon-dots"></span></div>
        <h3>مرونة أكبر</h3>
        <p>خيارات مناسبة تراعي احتياج كل منزل وميزانيته — أكثر من دولة وأكثر من باقة.</p>
      </div>
      <div class="card card-lift" style="padding: 32px 28px">
        <div class="card-icon" style="margin-bottom: 18px"><span class="icon-diamond-r"></span></div>
        <h3>اعتماد رسمي</h3>
        <p>مكتب معتمد لدى منصة مساند وبترخيص وزارة الموارد البشرية والتنمية الاجتماعية.</p>
      </div>
      <div class="card card-lift" style="padding: 32px 28px">
        <div class="card-icon" style="margin-bottom: 18px"><span class="icon-diamond-o"></span></div>
        <h3>أسعار واضحة</h3>
        <p>سعر معروف من البداية يشمل الإجراءات الأساسية — بدون رسوم مخفية.</p>
      </div>
    </div>
  </div>
</section>

<!-- الدعم المستمر -->
<section class="section container split split-11" style="padding-top: 80px; padding-bottom: 80px">
  <div>
    <h2 style="font-family: var(--font-head); font-weight: 800; font-size: clamp(26px, 2.8vw, 36px); margin: 0 0 18px; color: var(--dark)">الدعم لا يتوقف بعد تقديم الطلب</h2>
    <p style="color: var(--muted); font-size: 16px; line-height: 2.1; margin: 0 0 30px">نبقى على تواصل للرد على الاستفسارات وتوضيح الحالة في كل مرحلة من الرحلة — خدمة قريبة منك، بقنوات تواصل سهلة وردود واضحة.</p>
    <div style="display: flex; gap: 16px; flex-wrap: wrap">
      <a href="https://api.whatsapp.com/send?phone={{ $site['whatsapp'] }}" target="_blank" rel="noopener" class="btn-gold" style="padding: 15px 34px; font-size: 15px">راسلنا الآن</a>
      <a href="{{ route('cvs') }}" class="btn-outline" style="padding: 15px 30px; font-size: 15px">تصفح السير الذاتية</a>
    </div>
  </div>
  <div class="framed frame-flip">
    <img src="{{ asset('images/support.jpeg') }}" alt="دعم مستمر" style="height: 440px; object-position: 0% 60%" loading="lazy">
  </div>
</section>
@endsection
