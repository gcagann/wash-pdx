/**
 * Wash PDX — Reviews Carousel
 * Vanilla JS, no dependencies. Auto-advances, touch/swipe support.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var slider  = document.getElementById('reviewsSlider');
    var track   = document.getElementById('reviewsTrack');
    var prevBtn = document.getElementById('reviewsPrev');
    var nextBtn = document.getElementById('reviewsNext');
    var dotsEl  = document.getElementById('reviewsDots');

    if (!slider || !track) return;

    var cards        = track.querySelectorAll('.review-card');
    var total        = cards.length;
    var current      = 0;
    var perPage      = getPerPage();
    var pageCount    = Math.ceil(total / perPage);
    var autoInterval = null;

    if (total === 0) return;

    // ── Build dots ─────────────────────────────────────────────────────────────
    function buildDots() {
      if (!dotsEl) return;
      dotsEl.innerHTML = '';
      pageCount = Math.ceil(total / perPage);
      for (var i = 0; i < pageCount; i++) {
        var dot = document.createElement('button');
        dot.className = 'slider-dot' + (i === Math.floor(current / perPage) ? ' active' : '');
        dot.setAttribute('aria-label', 'Go to page ' + (i + 1));
        dot.dataset.index = i;
        dot.addEventListener('click', function () {
          goToPage(parseInt(this.dataset.index));
        });
        dotsEl.appendChild(dot);
      }
    }

    function updateDots() {
      if (!dotsEl) return;
      var activePage = Math.floor(current / perPage);
      dotsEl.querySelectorAll('.slider-dot').forEach(function (d, i) {
        d.classList.toggle('active', i === activePage);
      });
    }

    // ── Compute slide width ────────────────────────────────────────────────────
    function getCardWidth() {
      if (cards.length === 0) return 0;
      var gap = 24; // 1.5rem in px
      return cards[0].offsetWidth + gap;
    }

    function getPerPage() {
      var w = window.innerWidth;
      if (w >= 1024) return 3;
      if (w >= 640)  return 2;
      return 1;
    }

    // ── Move to index ──────────────────────────────────────────────────────────
    function goTo(index) {
      var max = total - perPage;
      if (max < 0) max = 0;
      current = Math.max(0, Math.min(index, max));
      track.style.transform = 'translateX(-' + (current * getCardWidth()) + 'px)';
      updateDots();
    }

    function goToPage(page) {
      goTo(page * perPage);
    }

    // ── Controls ───────────────────────────────────────────────────────────────
    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        goTo(current - perPage);
        resetAuto();
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        goTo(current + perPage);
        if (current >= total - perPage) goTo(0); // wrap
        resetAuto();
      });
    }

    // ── Auto-advance ───────────────────────────────────────────────────────────
    function startAuto() {
      autoInterval = setInterval(function () {
        var next = current + perPage;
        if (next >= total) next = 0;
        goTo(next);
      }, 5000);
    }

    function resetAuto() {
      clearInterval(autoInterval);
      startAuto();
    }

    // ── Pause on hover / focus ─────────────────────────────────────────────────
    slider.addEventListener('mouseenter', function () { clearInterval(autoInterval); });
    slider.addEventListener('focusin',    function () { clearInterval(autoInterval); });
    slider.addEventListener('mouseleave', startAuto);
    slider.addEventListener('focusout',   startAuto);

    // ── Touch / swipe ──────────────────────────────────────────────────────────
    var touchStartX = 0;
    var touchEndX   = 0;
    slider.addEventListener('touchstart', function (e) {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });
    slider.addEventListener('touchend', function (e) {
      touchEndX = e.changedTouches[0].screenX;
      var diff = touchStartX - touchEndX;
      if (Math.abs(diff) > 50) {
        if (diff > 0) {
          goTo(current + perPage);
          if (current >= total - perPage) goTo(0);
        } else {
          goTo(current - perPage);
        }
        resetAuto();
      }
    }, { passive: true });

    // ── Keyboard ──────────────────────────────────────────────────────────────
    slider.setAttribute('tabindex', '0');
    slider.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { goTo(current + perPage); resetAuto(); }
      if (e.key === 'ArrowLeft')  { goTo(current - perPage); resetAuto(); }
    });

    // ── Resize ────────────────────────────────────────────────────────────────
    var resizeTimer;
    window.addEventListener('resize', function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () {
        var newPer = getPerPage();
        if (newPer !== perPage) {
          perPage    = newPer;
          pageCount  = Math.ceil(total / perPage);
          current    = 0;
          buildDots();
        }
        goTo(current);
      }, 200);
    });

    // ── Init ──────────────────────────────────────────────────────────────────
    buildDots();
    goTo(0);
    startAuto();
  });

})();
