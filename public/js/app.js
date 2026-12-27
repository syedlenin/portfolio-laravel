/**
 * Portfolio App JS
 * Handles: Theme, Preloader, Cursor, Navbar, AOS, Typed, CountUp, Filters
 */

// ─── Theme Management ─────────────────────────────────────────────────────────
const ThemeManager = {
  key: 'portfolio-theme',

  init() {
    const saved = localStorage.getItem(this.key) || 'dark';
    this.apply(saved);

    document.querySelectorAll('#themeToggle, #themeToggleDesktop').forEach(btn => {
      btn.addEventListener('click', () => this.toggle());
    });
  },

  apply(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem(this.key, theme);
    this.updateIcons(theme);
  },

  toggle() {
    const current = document.documentElement.getAttribute('data-theme');
    this.apply(current === 'dark' ? 'light' : 'dark');
  },

  updateIcons(theme) {
    const moonClass = 'bi-moon-stars-fill';
    const sunClass = 'bi-sun-fill';
    document.querySelectorAll('#themeIcon, #themeIconDesktop').forEach(icon => {
      icon.className = `bi ${theme === 'dark' ? moonClass : sunClass}`;
    });
  }
};

// ─── Preloader ────────────────────────────────────────────────────────────────
const Preloader = {
  init() {
    window.addEventListener('load', () => {
      setTimeout(() => {
        const preloader = document.getElementById('preloader');
        if (preloader) {
          preloader.classList.add('hidden');
          setTimeout(() => preloader.remove(), 400);
        }
      }, 800);
    });
  }
};

// ─── Custom Cursor ────────────────────────────────────────────────────────────
const Cursor = {
  dot: null,
  outline: null,

  init() {
    this.dot     = document.getElementById('cursor-dot');
    this.outline = document.getElementById('cursor-outline');
    if (!this.dot || !this.outline) return;

    document.addEventListener('mousemove', e => {
      this.dot.style.left     = e.clientX + 'px';
      this.dot.style.top      = e.clientY + 'px';
      this.outline.style.left = e.clientX + 'px';
      this.outline.style.top  = e.clientY + 'px';
    });

    // Expand on hover
    document.querySelectorAll('a, button, [role="button"], .glass-card').forEach(el => {
      el.addEventListener('mouseenter', () => this.outline.style.transform = 'translate(-50%, -50%) scale(1.8)');
      el.addEventListener('mouseleave', () => this.outline.style.transform = 'translate(-50%, -50%) scale(1)');
    });
  }
};

// ─── Navbar ───────────────────────────────────────────────────────────────────
const Navbar = {
  init() {
    const navbar = document.getElementById('mainNavbar');
    if (!navbar) return;

    const toggle = () => {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
    };

    window.addEventListener('scroll', toggle, { passive: true });
    toggle();
  }
};

// ─── Back to Top ──────────────────────────────────────────────────────────────
const BackToTop = {
  init() {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;

    window.addEventListener('scroll', () => {
      btn.classList.toggle('visible', window.scrollY > 400);
    }, { passive: true });

    btn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
};

// ─── AOS Init ─────────────────────────────────────────────────────────────────
const AnimationsInit = {
  init() {
    if (typeof AOS !== 'undefined') {
      AOS.init({
        duration: 700,
        once: true,
        offset: 60,
        easing: 'ease-out-cubic',
      });
    }
  }
};

// ─── Typed.js Init ────────────────────────────────────────────────────────────
const TypedInit = {
  init() {
    const el = document.getElementById('typed-roles');
    if (!el || typeof Typed === 'undefined') return;

    const strings = el.dataset.strings;
    if (!strings) return;

    new Typed(el, {
      strings: JSON.parse(strings),
      typeSpeed: 60,
      backSpeed: 40,
      backDelay: 2000,
      loop: true,
      showCursor: true,
      cursorChar: '|',
    });
  }
};

// ─── CountUp Animation ────────────────────────────────────────────────────────
const CountUpInit = {
  init() {
    const counters = document.querySelectorAll('[data-countup]');
    if (!counters.length || typeof CountUp === 'undefined') return;

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !entry.target.dataset.counted) {
          entry.target.dataset.counted = true;
          const target = parseInt(entry.target.dataset.countup, 10);
          const suffix = entry.target.dataset.suffix || '';

          const cu = new CountUp.CountUp(entry.target, target, {
            duration: 2.5,
            suffix,
            useEasing: true,
          });
          cu.start();
        }
      });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));
  }
};

// ─── Skill Bars ───────────────────────────────────────────────────────────────
const SkillBars = {
  init() {
    const bars = document.querySelectorAll('.skill-bar-fill, .skill-progress');
    if (!bars.length) return;

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const bar = entry.target;
          const pct = bar.dataset.width || '0';
          setTimeout(() => { bar.style.width = pct + '%'; }, 200);
          observer.unobserve(bar);
        }
      });
    }, { threshold: 0.3 });

    bars.forEach(bar => observer.observe(bar));
  }
};

// ─── Project Filters ─────────────────────────────────────────────────────────
// ─── Project Filter (AJAX Search) ─────────────────────────────────────────
// ─── Project Filters ─────────────────────────────────────────────────────────
// ─── Project Filters ─────────────────────────────────────────────────────────
const ProjectFilter = {
  init() {
    const filterBtns = document.querySelectorAll('.filter-tab');
    const searchInput = document.getElementById('projectSearch');
    const grid = document.querySelector('[data-project-grid]');

    if (!filterBtns.length && !searchInput) return;

    // Category filter buttons — still do a page load (category is server-side)
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const category = btn.dataset.filter;
        const search = searchInput ? searchInput.value.trim() : '';
        let url = category !== 'all' ? `?category=${category}` : '?';
        if (search) url += `&search=${encodeURIComponent(search)}`;
        window.location.href = url;
      });
    });

    // Live search — AJAX, no page reload
    if (searchInput && grid) {
      let timeout;
      searchInput.addEventListener('input', () => {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
          const q = searchInput.value.trim();
          const category = new URLSearchParams(window.location.search).get('category') || '';
          const url = new URL(window.location.href);
          if (q) url.searchParams.set('search', q);
          else url.searchParams.delete('search');
          if (category && category !== 'all') url.searchParams.set('category', category);

          fetch(url.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
          })
          .then(r => r.text())
          .then(html => {
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const newGrid = doc.querySelector('[data-project-grid]');
            if (newGrid) {
              grid.innerHTML = newGrid.innerHTML;
              if (window.AOS) AOS.refresh();
            }
          })
          .catch(err => console.error('Search error:', err));
        }, 350);
      });
    }
  }
};

// ─── Contact Form ─────────────────────────────────────────────────────────────


// ─── Project Gallery Swiper ───────────────────────────────────────────────────
const GallerySwiper = {
  init() {
    const galleryEl = document.querySelector('.project-gallery-main');
    const thumbEl   = document.querySelector('.project-gallery-thumbs');
    if (!galleryEl || typeof Swiper === 'undefined') return;

    const thumbSwiper = thumbEl ? new Swiper(thumbEl, {
      spaceBetween: 10,
      slidesPerView: 4,
      freeMode: true,
      watchSlidesProgress: true,
    }) : null;

    new Swiper(galleryEl, {
      spaceBetween: 10,
      navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
      pagination: { el: '.swiper-pagination', clickable: true },
      thumbs: thumbSwiper ? { swiper: thumbSwiper } : undefined,
    });
  }
};

// ─── Testimonial Swiper ───────────────────────────────────────────────────────
const TestimonialSwiper = {
  init() {
    const el = document.querySelector('.testimonials-swiper');
    if (!el || typeof Swiper === 'undefined') return;

    new Swiper(el, {
      slidesPerView: 1,
      spaceBetween: 24,
      loop: true,
      autoplay: { delay: 5000, disableOnInteraction: false },
      pagination: { el: '.swiper-pagination', clickable: true },
      breakpoints: {
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 },
      },
    });
  }
};

// ─── Toast Notification ───────────────────────────────────────────────────────
function showToast(message, type = 'success') {
  let container = document.querySelector('.toast-container-custom');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container-custom';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = `toast-custom ${type}`;
  toast.innerHTML = `
    <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-circle-fill'}"></i>
    <span>${message}</span>
  `;

  container.appendChild(toast);
  setTimeout(() => toast.remove(), 4000);
}

// ─── Admin Sidebar Toggle ─────────────────────────────────────────────────────
const AdminSidebar = {
  init() {
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.admin-sidebar');
    if (!toggle || !sidebar) return;

    toggle.addEventListener('click', () => sidebar.classList.toggle('open'));

    // Close on outside click
    document.addEventListener('click', e => {
      if (window.innerWidth < 992 && sidebar.classList.contains('open') &&
          !sidebar.contains(e.target) && !toggle.contains(e.target)) {
        sidebar.classList.remove('open');
      }
    });
  }
};

// ─── Flash Messages ───────────────────────────────────────────────────────────
const FlashMessages = {
  init() {
    const flash = document.getElementById('flashMessage');
    if (flash) {
      showToast(flash.dataset.message, flash.dataset.type || 'success');
      flash.remove();
    }
  }
};

// ─── Initialize All ───────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  ThemeManager.init();
  Preloader.init();
  Cursor.init();
  Navbar.init();
  BackToTop.init();
  AnimationsInit.init();
  TypedInit.init();
  CountUpInit.init();
  SkillBars.init();
  ProjectFilter.init();

  GallerySwiper.init();
  TestimonialSwiper.init();
  AdminSidebar.init();
  FlashMessages.init();
});

window.showToast = showToast;

// ─── Skills Page Bar Animation ────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  const bars = document.querySelectorAll('.skill-progress-lg');
  if (!bars.length) return;
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const bar = entry.target;
        bar.style.width = (bar.dataset.width || '0') + '%';
        observer.unobserve(bar);
      }
    });
  }, { threshold: 0.3 });
  bars.forEach(bar => observer.observe(bar));
});

