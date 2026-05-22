/**
 * HelixPrimer Theme — main.js
 */
(function () {
  'use strict';

  /* ── Navbar scroll shadow ── */
  var header = document.getElementById('hp-header');
  if (header) {
    window.addEventListener('scroll', function () {
      header.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });
  }

  /* ── Mobile nav toggle ── */
  var toggleBtn = document.getElementById('hp-nav-toggle');
  var navLinks  = document.getElementById('hp-nav-links');
  if (toggleBtn && navLinks) {
    toggleBtn.addEventListener('click', function () {
      var open = navLinks.classList.toggle('open');
      toggleBtn.setAttribute('aria-expanded', open);
    });
    navLinks.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        navLinks.classList.remove('open');
        toggleBtn.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* ── Smooth anchor scroll (offset for fixed header) ── */
  document.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var id = this.getAttribute('href');
      if (id === '#') return;
      var target = document.querySelector(id);
      if (target) {
        e.preventDefault();
        var top = target.getBoundingClientRect().top + window.pageYOffset - 78;
        window.scrollTo({ top: top, behavior: 'smooth' });
      }
    });
  });

  /* ── Scroll reveal ── */
  var revealEls = document.querySelectorAll('.hp-reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('hp-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('hp-visible'); });
  }

  /* ── Contact form AJAX ── */
  var form      = document.getElementById('hp-contact-form');
  var submitBtn = document.getElementById('hp-submit');
  var msgEl     = document.getElementById('hp-form-msg');

  function showMsg(text, type) {
    if (!msgEl) return;
    msgEl.textContent = text;
    msgEl.className   = type;   // 'success' or 'error'
    msgEl.style.display = 'block';
  }

  if (form && typeof helixprimerAjax !== 'undefined') {
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      var name  = (form.querySelector('#hp-name')  || {}).value || '';
      var email = (form.querySelector('#hp-email') || {}).value || '';
      var pesan = (form.querySelector('#hp-pesan') || {}).value || '';

      if (!name.trim() || !email.trim() || !pesan.trim()) {
        showMsg('Harap lengkapi semua field yang wajib diisi.', 'error');
        return;
      }

      submitBtn.disabled    = true;
      submitBtn.textContent = 'Mengirim…';

      var data = new FormData(form);
      data.set('action', 'helixprimer_contact');
      data.set('nonce',  helixprimerAjax.nonce);

      fetch(helixprimerAjax.ajaxurl, { method: 'POST', body: data })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res.success) {
            showMsg(res.data.message, 'success');
            form.reset();
          } else {
            showMsg(res.data.message, 'error');
          }
        })
        .catch(function () {
          showMsg('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
        })
        .finally(function () {
          submitBtn.disabled    = false;
          submitBtn.textContent = 'Kirim Pesan';
        });
    });
  }

})();
