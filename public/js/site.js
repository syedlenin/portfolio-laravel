/**
 * Public site behaviour. No dependencies.
 *  - theme toggle (persisted)
 *  - mobile navigation
 *  - live project search / category filter
 *  - project gallery
 *  - contact form (AJAX, per-field errors)
 */
(function () {
  'use strict';

  var root = document.documentElement;

  // ---- Theme ---------------------------------------------------------------
  var themeKey = 'portfolio-theme';
  var themeButton = document.querySelector('.theme-toggle');
  var themeLabel = themeButton && themeButton.querySelector('[data-theme-label]');

  function currentTheme() {
    return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
  }

  function paintThemeLabel() {
    // The label names the theme you will switch to.
    if (themeLabel) themeLabel.textContent = currentTheme() === 'dark' ? 'Light' : 'Dark';
  }

  if (themeButton) {
    paintThemeLabel();
    themeButton.addEventListener('click', function () {
      var next = currentTheme() === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem(themeKey, next); } catch (e) { /* storage unavailable */ }
      paintThemeLabel();
    });
  }

  // ---- Mobile navigation ---------------------------------------------------
  var navToggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('site-nav');

  if (navToggle && nav) {
    navToggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.focus();
      }
    });
  }

  // ---- Project search and category filter ---------------------------------
  var filterForm = document.querySelector('[data-project-filter]');
  var results = document.querySelector('[data-project-results]');

  if (filterForm && results && window.fetch && window.URL) {
    var searchInput = filterForm.querySelector('input[name="search"]');
    var categoryLinks = document.querySelectorAll('.filter-list a[data-category]');
    var timer = null;
    var controller = null;

    var activeCategory = function () {
      var current = document.querySelector('.filter-list a[aria-current="true"]');
      return current ? current.getAttribute('data-category') : 'all';
    };

    var buildUrl = function (search, category) {
      var url = new URL(filterForm.getAttribute('action'), window.location.href);
      if (search) url.searchParams.set('search', search);
      if (category && category !== 'all') url.searchParams.set('category', category);
      return url.toString();
    };

    var load = function (url, push) {
      if (controller) controller.abort();
      controller = new AbortController();

      fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        signal: controller.signal
      })
        .then(function (res) {
          if (!res.ok) throw new Error('Request failed');
          return res.text();
        })
        .then(function (html) {
          results.innerHTML = html;
          if (window.history) history[push ? 'pushState' : 'replaceState'](null, '', url);
        })
        .catch(function (err) {
          if (err.name !== 'AbortError') window.location.href = url; // fall back to a normal page load
        });
    };

    searchInput.addEventListener('input', function () {
      clearTimeout(timer);
      timer = setTimeout(function () {
        load(buildUrl(searchInput.value.trim(), activeCategory()), false);
      }, 250);
    });

    filterForm.addEventListener('submit', function (e) {
      e.preventDefault();
      clearTimeout(timer);
      load(buildUrl(searchInput.value.trim(), activeCategory()), false);
    });

    categoryLinks.forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        categoryLinks.forEach(function (other) { other.removeAttribute('aria-current'); });
        link.setAttribute('aria-current', 'true');
        load(buildUrl(searchInput.value.trim(), link.getAttribute('data-category')), true);
      });
    });

    window.addEventListener('popstate', function () { window.location.reload(); });
  }

  // ---- Project gallery -----------------------------------------------------
  document.querySelectorAll('[data-gallery]').forEach(function (gallery) {
    var main = gallery.querySelector('[data-gallery-main]');
    var caption = gallery.querySelector('[data-gallery-caption]');

    gallery.addEventListener('click', function (e) {
      var button = e.target.closest('button[data-src]');
      if (!button || !main) return;

      main.src = button.getAttribute('data-src');
      main.alt = button.getAttribute('data-alt') || '';
      if (caption) caption.textContent = button.getAttribute('data-caption') || '';

      gallery.querySelectorAll('button[data-src]').forEach(function (other) {
        other.removeAttribute('aria-current');
      });
      button.setAttribute('aria-current', 'true');
    });
  });

  // ---- Contact form --------------------------------------------------------
  var form = document.querySelector('[data-contact-form]');

  if (form && window.fetch && window.FormData) {
    var submit = form.querySelector('[data-submit]');
    var status = form.querySelector('[data-form-status]');
    var tokenMeta = document.querySelector('meta[name="csrf-token"]');

    var setStatus = function (state, text) {
      status.textContent = text || '';
      if (state) status.setAttribute('data-state', state);
      else status.removeAttribute('data-state');
    };

    var clearErrors = function () {
      form.querySelectorAll('.field-error').forEach(function (el) {
        el.hidden = true;
        el.textContent = '';
      });
      form.querySelectorAll('[aria-invalid]').forEach(function (el) {
        el.removeAttribute('aria-invalid');
      });
    };

    var showErrors = function (errors) {
      var first = null;
      Object.keys(errors).forEach(function (name) {
        var field = form.elements[name];
        var message = form.querySelector('#error-' + name);
        if (!field || !message) return;
        message.textContent = errors[name][0];
        message.hidden = false;
        field.setAttribute('aria-invalid', 'true');
        if (!first) first = field;
      });
      if (first) first.focus();
    };

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      clearErrors();
      setStatus('', '');
      submit.disabled = true;
      var label = submit.textContent;
      submit.textContent = 'Sending…';

      fetch(form.action, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': tokenMeta ? tokenMeta.content : ''
        },
        body: new FormData(form)
      })
        .then(function (res) {
          return res.json().catch(function () { return {}; }).then(function (data) {
            return { ok: res.ok, status: res.status, data: data };
          });
        })
        .then(function (r) {
          if (r.ok && r.data.success) {
            form.reset();
            setStatus('success', r.data.message || 'Message sent.');
          } else if (r.status === 422 && r.data.errors) {
            showErrors(r.data.errors);
            setStatus('error', 'Please check the highlighted fields.');
          } else {
            setStatus('error', r.data.message || 'Something went wrong. Please try again, or email me directly.');
          }
        })
        .catch(function () {
          setStatus('error', 'Network error. Check your connection and try again.');
        })
        .then(function () {
          submit.disabled = false;
          submit.textContent = label;
        });
    });
  }
})();
