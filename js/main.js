/* ==========================================================================
   WALLET YANGU — main.js
   Vanilla ES6 only. No frameworks, no jQuery.
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {

  /* ---------- Page loader ---------- */
  const loader = document.querySelector('.page-loader');
  window.addEventListener('load', () => {
    setTimeout(() => loader && loader.classList.add('is-hidden'), 300);
  });

  /* ---------- Sticky navbar ---------- */
  const navbar = document.querySelector('.navbar');
  const onScroll = () => {
    if (window.scrollY > 40) navbar.classList.add('is-scrolled');
    else navbar.classList.remove('is-scrolled');
  };
  document.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Mobile menu ---------- */
  const burger = document.querySelector('.burger');
  const mobileMenu = document.querySelector('.mobile-menu');
  if (burger && mobileMenu) {
    burger.addEventListener('click', () => {
      burger.classList.toggle('is-active');
      mobileMenu.classList.toggle('is-open');
      document.body.style.overflow = mobileMenu.classList.contains('is-open') ? 'hidden' : '';
    });
    mobileMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        burger.classList.remove('is-active');
        mobileMenu.classList.remove('is-open');
        document.body.style.overflow = '';
      });
    });
  }

  /* ---------- Scroll reveal (fade-in / slide-up) ---------- */
  const revealEls = document.querySelectorAll('.reveal-up, .feature-card');
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible', 'reveal');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  revealEls.forEach((el, i) => {
    el.style.transitionDelay = `${Math.min(i % 4, 4) * 70}ms`;
    revealObserver.observe(el);
  });

  /* ---------- Animated stat counters ---------- */
  const counters = document.querySelectorAll('.stat .num');
  const animateCounter = (el) => {
    const target = parseFloat(el.dataset.count);
    const decimals = el.dataset.count.includes('.') ? el.dataset.count.split('.')[1].length : 0;
    const duration = 1600;
    const start = performance.now();
    const step = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const value = target * eased;
      el.textContent = value.toLocaleString('en-US', { maximumFractionDigits: decimals, minimumFractionDigits: decimals });
      if (progress < 1) requestAnimationFrame(step);
      else el.textContent = target.toLocaleString('en-US', { maximumFractionDigits: decimals, minimumFractionDigits: decimals });
    };
    requestAnimationFrame(step);
  };
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        counterObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.4 });
  counters.forEach(el => counterObserver.observe(el));

  /* ---------- FAQ accordion ---------- */
  document.querySelectorAll('.faq-item').forEach(item => {
    const q = item.querySelector('.faq-q');
    const a = item.querySelector('.faq-a');
    q.addEventListener('click', () => {
      const isOpen = item.classList.contains('is-open');
      document.querySelectorAll('.faq-item.is-open').forEach(other => {
        if (other !== item) {
          other.classList.remove('is-open');
          other.querySelector('.faq-a').style.maxHeight = null;
          other.querySelector('.faq-q').setAttribute('aria-expanded', 'false');
        }
      });
      item.classList.toggle('is-open', !isOpen);
      q.setAttribute('aria-expanded', String(!isOpen));
      a.style.maxHeight = !isOpen ? `${a.scrollHeight}px` : null;
    });
  });

  /* ---------- Developer tabs + typing animation ---------- */
  const devTabs = document.querySelectorAll('.dev-tab');
  const codePanels = document.querySelectorAll('.code-tab-panel');
  const typeCode = (pre) => {
    const full = pre.dataset.full || pre.textContent;
    if (pre.dataset.typed === 'true') return;
    pre.dataset.full = full;
    pre.dataset.typed = 'true';
    pre.textContent = '';
    let i = 0;
    const speed = 6;
    const tick = () => {
      pre.textContent = full.slice(0, i);
      i += 3;
      if (i <= full.length) setTimeout(tick, speed);
      else pre.innerHTML = full;
    };
    tick();
  };
  devTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      devTabs.forEach(t => t.classList.remove('is-active'));
      tab.classList.add('is-active');
      codePanels.forEach(p => p.classList.remove('is-active'));
      const target = document.getElementById(tab.dataset.target);
      if (target) {
        target.classList.add('is-active');
        const pre = target.querySelector('pre');
        if (pre) typeCode(pre);
      }
    });
  });
  // type the first visible panel on load
  const firstPanel = document.querySelector('.code-tab-panel.is-active pre');
  if (firstPanel) {
    const codeSectionObserver = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) { typeCode(firstPanel); codeSectionObserver.disconnect(); }
      });
    }, { threshold: 0.3 });
    codeSectionObserver.observe(firstPanel);
  }

  /* ---------- Copy buttons ---------- */
  document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
      const pre = btn.closest('.code-window').querySelector('pre');
      const text = pre.dataset.full || pre.textContent;
      try {
        await navigator.clipboard.writeText(text.replace(/<[^>]*>/g, ''));
        const original = btn.textContent;
        btn.textContent = 'Copied';
        setTimeout(() => { btn.textContent = original; }, 1600);
      } catch (e) { /* clipboard unavailable — fail silently */ }
    });
  });

  /* ---------- Testimonial carousel ---------- */
  const slides = document.querySelectorAll('.testimonial-slide');
  const dots = document.querySelectorAll('.testimonial-dots button');
  let activeSlide = 0;
  let carouselTimer;
  const showSlide = (idx) => {
    slides.forEach((s, i) => s.classList.toggle('is-active', i === idx));
    dots.forEach((d, i) => d.classList.toggle('is-active', i === idx));
    activeSlide = idx;
  };
  const nextSlide = () => showSlide((activeSlide + 1) % slides.length);
  const prevSlide = () => showSlide((activeSlide - 1 + slides.length) % slides.length);
  const restartTimer = () => {
    clearInterval(carouselTimer);
    carouselTimer = setInterval(nextSlide, 6000);
  };
  if (slides.length) {
    showSlide(0);
    restartTimer();
    document.querySelector('.testi-arrow.next')?.addEventListener('click', () => { nextSlide(); restartTimer(); });
    document.querySelector('.testi-arrow.prev')?.addEventListener('click', () => { prevSlide(); restartTimer(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { showSlide(i); restartTimer(); }));
  }

  /* ---------- Ledger-thread pulse runner in hero SVG ---------- */
  const runner = document.querySelector('.pulse-runner');
  const path = document.querySelector('.dash-svg .runner-path');
  if (runner && path && path.getTotalLength) {
    const len = path.getTotalLength();
    let t = 0;
    const animatePulse = () => {
      t = (t + 0.0035) % 1;
      const point = path.getPointAtLength(t * len);
      runner.setAttribute('cx', point.x);
      runner.setAttribute('cy', point.y);
      requestAnimationFrame(animatePulse);
    };
    requestAnimationFrame(animatePulse);
  }

  /* ---------- Contact form validation (progressive; PHP re-validates server-side) ---------- */
  const form = document.getElementById('contact-form');
  if (form) {
    const msgBox = form.querySelector('.form-msg');
    const validators = {
      name: v => v.trim().length >= 2 || 'Enter your full name.',
      email: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || 'Enter a valid email address.',
      phone: v => v.trim() === '' || /^[0-9+\s-]{7,15}$/.test(v) || 'Enter a valid phone number.',
      subject: v => v.trim().length >= 3 || 'Tell us the topic of your message.',
      message: v => v.trim().length >= 10 || 'Message should be at least 10 characters.'
    };
    const setFieldError = (field, error) => {
      const wrap = field.closest('.field');
      const errorEl = wrap.querySelector('.error');
      if (error) {
        wrap.classList.add('has-error');
        errorEl.textContent = error;
      } else {
        wrap.classList.remove('has-error');
      }
    };
    const validateField = (field) => {
      const rule = validators[field.name];
      if (!rule) return true;
      const result = rule(field.value);
      setFieldError(field, result === true ? null : result);
      return result === true;
    };
    form.querySelectorAll('input, textarea').forEach(field => {
      field.addEventListener('blur', () => validateField(field));
    });

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      let allValid = true;
      form.querySelectorAll('input, textarea').forEach(field => {
        if (!validateField(field)) allValid = false;
      });
      if (!allValid) {
        msgBox.className = 'form-msg is-error';
        msgBox.textContent = 'Please fix the highlighted fields before sending.';
        return;
      }
      const submitBtn = form.querySelector('button[type="submit"]');
      const originalLabel = submitBtn.textContent;
      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending…';
      try {
        const response = await fetch(form.action, {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: new FormData(form)
        });
        const data = await response.json();
        if (data.success) {
          msgBox.className = 'form-msg is-success';
          msgBox.textContent = data.message || 'Message sent — we will get back to you shortly.';
          form.reset();
        } else {
          msgBox.className = 'form-msg is-error';
          msgBox.textContent = data.message || 'Something went wrong. Please try again.';
        }
      } catch (err) {
        msgBox.className = 'form-msg is-error';
        msgBox.textContent = 'Could not reach the server. Please try again shortly.';
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = originalLabel;
      }
    });
  }

  /* ---------- Newsletter (footer) ---------- */
  const newsletterForm = document.querySelector('.newsletter');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = newsletterForm.querySelector('input');
      const btn = newsletterForm.querySelector('button');
      if (input.value.trim()) {
        btn.textContent = 'Subscribed';
        input.value = '';
        setTimeout(() => { btn.textContent = 'Subscribe'; }, 2200);
      }
    });
  }

  /* ---------- Smooth scroll for in-page anchors ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', (e) => {
      const id = link.getAttribute('href');
      if (id.length > 1) {
        const target = document.querySelector(id);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    });
  });
});
