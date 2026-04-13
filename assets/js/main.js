/**
 * Wash PDX — Main JS
 * Mobile nav, sticky header, FAQ accordion, form AJAX, smooth scroll
 */
(function () {
  'use strict';

  // ── DOM Ready ───────────────────────────────────────────────────────────────
  document.addEventListener('DOMContentLoaded', function () {
    initMobileNav();
    initFaqAccordion();
    initQuoteForms();
    initStickyHeader();
    addBodyPaddingForMobileCta();
  });

  // ── Mobile Navigation ────────────────────────────────────────────────────────
  function initMobileNav() {
    var toggle  = document.getElementById('menuToggle');
    var mobileNav = document.getElementById('mobileNav');
    if (!toggle || !mobileNav) return;

    toggle.addEventListener('click', function () {
      var open = mobileNav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
      // Animate hamburger → X
      var bars = toggle.querySelectorAll('.bar');
      bars.forEach(function(b, i) {
        b.style.transform = open
          ? (i === 0 ? 'rotate(45deg) translate(5px, 5px)' : i === 2 ? 'rotate(-45deg) translate(5px, -5px)' : 'scaleX(0)')
          : '';
        b.style.opacity = (!open || i !== 1) ? '' : '0';
      });
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
      if (!toggle.contains(e.target) && !mobileNav.contains(e.target)) {
        mobileNav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
    });

    // Close on Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        mobileNav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
    });
  }

  // ── Sticky Header ────────────────────────────────────────────────────────────
  function initStickyHeader() {
    var header = document.querySelector('.site-header');
    if (!header) return;
    var lastY = window.scrollY;

    window.addEventListener('scroll', function () {
      var currentY = window.scrollY;
      if (currentY > 60) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
      lastY = currentY;
    }, { passive: true });
  }

  // ── FAQ Accordion ────────────────────────────────────────────────────────────
  function initFaqAccordion() {
    var items = document.querySelectorAll('.faq-item');
    items.forEach(function (item) {
      var btn = item.querySelector('.faq-question');
      if (!btn) return;
      btn.addEventListener('click', function () {
        var isOpen = item.classList.contains('open');
        // Close all
        items.forEach(function (i) { i.classList.remove('open'); });
        // Toggle clicked
        if (!isOpen) item.classList.add('open');
      });
    });
  }

  // ── Quote Form AJAX ──────────────────────────────────────────────────────────
  function initQuoteForms() {
    var forms = document.querySelectorAll('.quote-form');
    forms.forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        submitQuoteForm(form);
      });
    });
  }

  function submitQuoteForm(form) {
    var btn     = form.querySelector('[type="submit"]');
    var msgEl   = form.querySelector('.form-message');
    if (!btn || !msgEl) return;

    // Client-side validation
    var name = form.querySelector('[name="name"]');
    if (name && name.value.trim().length < 2) {
      showMessage(msgEl, 'error', 'Please enter your name.');
      name.focus();
      return;
    }

    var phone = form.querySelector('[name="phone"]');
    var email = form.querySelector('[name="email"]');
    if (
      (!phone || !phone.value.trim()) &&
      (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim()))
    ) {
      showMessage(msgEl, 'error', 'Please provide a phone number or valid email.');
      (phone || email).focus();
      return;
    }

    // Loading state
    var originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<svg class="spin" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 11-6.219-8.56"/></svg> Sending…';
    showMessage(msgEl, '', '');

    var data = new FormData(form);
    data.append('action', 'washpdx_quote');
    data.append('nonce', (window.washpdxData || {}).nonce || '');
    data.append('source_url', window.location.href);

    fetch((window.washpdxData || {}).ajaxUrl || '/wp-admin/admin-ajax.php', {
      method: 'POST',
      body: data,
    })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res.success) {
          showMessage(msgEl, 'success', res.data.message || 'Thanks! We\'ll be in touch soon.');
          form.reset();
          // Scroll to message
          msgEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } else {
          showMessage(msgEl, 'error', res.data.message || 'Something went wrong. Please try again.');
        }
      })
      .catch(function () {
        showMessage(msgEl, 'error', 'Network error. Please call us directly or try again.');
      })
      .finally(function () {
        btn.disabled = false;
        btn.innerHTML = originalText;
      });
  }

  function showMessage(el, type, text) {
    el.className = 'form-message';
    el.textContent = text;
    if (type) {
      el.classList.add(type);
      el.style.display = 'block';
    } else {
      el.style.display = 'none';
    }
  }

  // ── Mobile CTA padding ────────────────────────────────────────────────────────
  function addBodyPaddingForMobileCta() {
    var bar = document.querySelector('.mobile-cta-bar');
    if (!bar) return;
    function adjust() {
      document.body.style.paddingBottom = window.innerWidth < 1024 ? bar.offsetHeight + 'px' : '0';
    }
    adjust();
    window.addEventListener('resize', adjust);
  }

  // ── Add spin animation dynamically ────────────────────────────────────────────
  var style = document.createElement('style');
  style.textContent = '@keyframes spin { to { transform: rotate(360deg); } } .spin { animation: spin .8s linear infinite; }';
  document.head.appendChild(style);

})();
