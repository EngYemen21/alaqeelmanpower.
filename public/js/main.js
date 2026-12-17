/* حمد العقيل للاستقدام — سلوكيات الموقع المشتركة (متصل بـ Laravel) */
(function () {
  'use strict';

  // ===== بيانات التواصل (تُقرأ ديناميكياً من إعدادات لوحة التحكم) =====
  var PHONE = document.body.getAttribute('data-whatsapp') || '966920015350';
  var ORDER_URL = document.body.getAttribute('data-order-url') || '/orders';
  var CSRF_TOKEN = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  var WA_LINK = 'https://api.whatsapp.com/send?phone=' + PHONE;

  function waLinkWithText(text) {
    return WA_LINK + '&text=' + encodeURIComponent(text);
  }

  // ===== قائمة الجوال =====
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.querySelector('.site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        nav.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });

    document.addEventListener('click', function (e) {
      if (!nav.contains(e.target) && !toggle.contains(e.target)) {
        if (nav.classList.contains('open')) {
          nav.classList.remove('open');
          toggle.setAttribute('aria-expanded', 'false');
        }
      }
    });
  }

  // ===== تحديد الدولة تلقائياً عند النقر على "اطلب من [الدولة]" في الرئيسية =====
  document.querySelectorAll('[data-select-country]').forEach(function (link) {
    link.addEventListener('click', function () {
      var targetCountry = link.getAttribute('data-select-country');
      var countrySelect = document.querySelector('[data-order-form] [name="country"]');
      if (countrySelect && targetCountry) {
        countrySelect.value = targetCountry;
      }
    });
  });

  // ===== نموذج طلب الاستقدام (حفظ في قاعدة البيانات + فتح واتساب تلقائياً) =====
  var form = document.querySelector('[data-order-form]');
  if (form) {
    var errorBox = form.querySelector('.form-error');
    var successBox = form.querySelector('.form-success');
    var submitBtn = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var name = form.querySelector('[name="name"]');
      var phone = form.querySelector('[name="phone"]');
      var service = form.querySelector('[name="service"]');
      var country = form.querySelector('[name="country"]');
      var notes = form.querySelector('[name="notes"]');
      var sourceInput = form.querySelector('[name="source"]');

      var errors = [];
      name.classList.remove('invalid');
      phone.classList.remove('invalid');
      if (successBox) successBox.style.display = 'none';

      if (!name.value.trim()) {
        errors.push('فضلاً أدخل الاسم الكريم.');
        name.classList.add('invalid');
      }
      var phoneDigits = phone.value.replace(/[^0-9]/g, '');
      if (!/^(05\d{8}|9665\d{8})$/.test(phoneDigits)) {
        errors.push('فضلاً أدخل رقم جوال سعودي صحيح (مثال: 05xxxxxxxx).');
        phone.classList.add('invalid');
      }

      if (errors.length) {
        if (errorBox) {
          errorBox.textContent = errors.join(' ');
          errorBox.classList.add('show');
        }
        return;
      }
      if (errorBox) errorBox.classList.remove('show');

      var originalBtnText = submitBtn ? submitBtn.textContent : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'جاري تسجيل طلبك...';
      }

      var payload = {
        name: name.value.trim(),
        phone: phone.value.trim(),
        service: service ? service.value : '',
        country: country ? country.value : '',
        notes: notes ? notes.value.trim() : '',
        source: sourceInput ? sourceInput.value : 'home'
      };

      fetch(form.getAttribute('action') || ORDER_URL, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN
        },
        body: JSON.stringify(payload)
      })
        .then(function (res) {
          return res.json().then(function (data) {
            return { ok: res.ok, data: data };
          });
        })
        .then(function (result) {
          if (!result.ok) {
            var msg = (result.data && result.data.message) || 'تعذّر إرسال الطلب، يرجى المحاولة مرة أخرى.';
            if (result.data && result.data.errors) {
              msg = Object.values(result.data.errors).flat().join(' ');
            }
            if (errorBox) {
              errorBox.textContent = msg;
              errorBox.classList.add('show');
            }
            return;
          }

          if (successBox) {
            successBox.textContent = result.data.message || 'تم استلام طلبك بنجاح!';
            successBox.style.display = 'block';
          }
          form.reset();

          if (result.data.whatsapp_url) {
            window.open(result.data.whatsapp_url, '_blank');
          }
        })
        .catch(function () {
          // في حال تعذر الاتصال بالخادم، افتح واتساب مباشرة كخيار احتياطي
          var lines = [
            'السلام عليكم، أرغب بطلب استقدام:',
            'الاسم: ' + payload.name,
            'الجوال: ' + payload.phone,
            'الخدمة: ' + payload.service,
            'الدولة: ' + payload.country
          ];
          if (payload.notes) lines.push('ملاحظات: ' + payload.notes);
          window.open(waLinkWithText(lines.join('\n')), '_blank');
        })
        .finally(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalBtnText;
          }
        });
    });
  }

  // ===== سلايدر الهيرو =====
  document.querySelectorAll('[data-slider]').forEach(function (slider) {
    var slides = slider.querySelectorAll('.slide');
    if (slides.length < 2) return;
    var dotsWrap = slider.querySelector('.slider-dots');
    var dots = [];
    var current = 0;
    var timer = null;

    slides.forEach(function (_, i) {
      var dot = document.createElement('button');
      dot.className = 'slider-dot' + (i === 0 ? ' active' : '');
      dot.setAttribute('aria-label', 'شريحة ' + (i + 1));
      dot.addEventListener('click', function () { go(i); restart(); });
      dotsWrap.appendChild(dot);
      dots.push(dot);
    });

    function go(i) {
      slides[current].classList.remove('active');
      dots[current].classList.remove('active');
      current = (i + slides.length) % slides.length;
      slides[current].classList.add('active');
      dots[current].classList.add('active');
    }
    function restart() {
      clearInterval(timer);
      timer = setInterval(function () { go(current + 1); }, 5000);
    }

    var next = slider.querySelector('.slider-arrow.next');
    var prev = slider.querySelector('.slider-arrow.prev');
    if (next) next.addEventListener('click', function () { go(current + 1); restart(); });
    if (prev) prev.addEventListener('click', function () { go(current - 1); restart(); });

    var startX = null;
    slider.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    slider.addEventListener('touchend', function (e) {
      if (startX === null) return;
      var dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 40) { go(dx > 0 ? current + 1 : current - 1); restart(); }
      startX = null;
    }, { passive: true });

    restart();
  });

  // ===== أزرار عروض الصيف =====
  document.querySelectorAll('.offer-order').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var country = btn.getAttribute('data-country');
      var price = btn.getAttribute('data-price');
      var msg = 'السلام عليكم، أرغب بالاستفادة من عرض الصيف لاستقدام عاملة من ' +
        country + ' بسعر ' + price + ' ريال (شامل الضريبة).';
      window.open(waLinkWithText(msg), '_blank');
    });
  });

  // ===== فلترة السير الذاتية =====
  var filterButtons = document.querySelectorAll('.cv-filter');
  var cvCards = document.querySelectorAll('.cv-card');
  if (filterButtons.length && cvCards.length) {
    filterButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filterButtons.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var target = btn.getAttribute('data-filter');
        cvCards.forEach(function (card) {
          var match = target === 'الكل' || card.getAttribute('data-nationality') === target;
          card.classList.toggle('hidden', !match);
        });
      });
    });
  }

  // ===== زر «اطلب هذه السيرة» =====
  document.querySelectorAll('.cv-request').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (btn.disabled) return;
      var card = btn.closest('.cv-card');
      var msg = 'السلام عليكم، أرغب بالاستفسار عن السيرة الذاتية رقم ' +
        card.getAttribute('data-ref') + ' (' +
        card.getAttribute('data-role') + ' — ' +
        card.getAttribute('data-nationality') + ')';
      window.open(waLinkWithText(msg), '_blank');
    });
  });

  // ===== تحريك شركاء النجاح =====
  window.addEventListener('load', function () {
    var marquee = document.querySelector('.partners-marquee');
    var track = document.querySelector('.partners-track');
    if (marquee && track) {
      var sets = track.querySelectorAll('.partners-set');
      if (sets.length > 0) {
        var setWidth = sets[0].getBoundingClientRect().width;
        var speed = 0.7;
        var x = 0;
        var paused = false;

        marquee.addEventListener('mouseenter', function () { paused = true; });
        marquee.addEventListener('mouseleave', function () { paused = false; });
        marquee.addEventListener('touchstart', function () { paused = true; }, { passive: true });
        marquee.addEventListener('touchend', function () { paused = false; }, { passive: true });

        function animate() {
          if (!paused) {
            x -= speed;
            if (Math.abs(x) >= setWidth) {
              x = 0;
            }
            track.style.transform = 'translate3d(' + x + 'px, 0, 0)';
          }
          requestAnimationFrame(animate);
        }

        track.style.animation = 'none';
        requestAnimationFrame(animate);
      }
    }
  });
})();
