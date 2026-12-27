# 🚀 Laravel Portfolio Website

A **premium, full-featured developer portfolio** built with Laravel 12, Bootstrap 5, MySQL, and JavaScript. Agency-level design with dark/light mode, glassmorphism effects, smooth animations, and a complete admin panel.

---

## ✨ Features

### Frontend
- 🎨 Dark/Light mode toggle (persisted via localStorage)
- 💎 Glassmorphism cards and premium UI effects
- 📱 Fully responsive (mobile-first)
- ⚡ AOS scroll animations + smooth transitions
- 🖱️ Custom animated cursor (desktop)
- ⌨️ Typed.js hero typewriter effect
- 🔢 CountUp animated statistics
- 🖼️ Swiper.js project image galleries
- 📊 Animated skill progress bars
- 🗺️ Google Maps embed (contact page)

### Pages
| Page | Description |
|------|-------------|
| **Home** | Hero, stats, featured projects, testimonials, CTA |
| **About** | Bio, skills by category, experience & education timeline, CV download |
| **Projects** | Filterable grid (category + search), pagination |
| **Project Detail** | Gallery, full description, features, tech stack, challenges & solutions |
| **Skills** | Tech cloud, grouped progress bars, soft skills |
| **Services** | Service cards with features, process steps, pricing |
| **Blog** | Post listings with sidebar, newsletter signup |
| **Blog Detail** | Full post, share buttons, related posts |
| **Contact** | AJAX form, info cards, Google Map |

### Admin Panel (`/admin`)
| Module | Features |
|--------|----------|
| **Dashboard** | Stats cards, recent messages, top projects, quick actions |
| **Projects** | Full CRUD, thumbnail + gallery upload, toggle featured/published |
| **Skills** | Full CRUD, category grouping, sort order |
| **Services** | Full CRUD, features list, pricing |
| **Testimonials** | Full CRUD, toggle published |
| **Blog** | Full CRUD, rich content, thumbnail, publish toggle |
| **Messages** | View, status update, notes, bulk actions (delete/mark-read) |
| **Settings** | Personal info, contact details, social links, SEO, appearance |
| **Profile** | Name/email/avatar update, password change |

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Framework | Laravel 12 |
| Database | MySQL 8.0 |
| Frontend | Bootstrap 5.3, JavaScript ES6+ |
| Auth | Laravel Breeze |
| Fonts | Syne (headings), DM Sans (body) |
| Icons | Bootstrap Icons 1.11 |
| Animations | AOS, Typed.js, CountUp.js |
| Slider | Swiper.js |
| Build | Vite |

---

## 📁 Project Structure

```
portfolio-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin panel controllers
│   │   │   └── *.php           # Public frontend controllers
│   │   ├── Middleware/
│   │   └── Requests/           # Form request validation
│   ├── Models/                 # Eloquent models
│   └── Providers/
├── database/
│   ├── migrations/             # All 9 migration files
│   └── seeders/                # Sample data seeders
├── resources/
│   ├── css/app.css             # Full premium stylesheet
│   ├── js/app.js               # All JavaScript modules
│   └── views/
│       ├── admin/              # Admin Blade templates
│       ├── auth/               # Login page
│       ├── emails/             # Email templates
│       ├── layouts/            # App layout, navbar, footer
│       ├── pages/              # All public pages
│       └── vendor/             # Pagination overrides
└── routes/
    ├── web.php                 # All routes
    └── auth.php                # Breeze auth routes
```

---

## 🚀 Quick Start

See **[INSTALL.md](INSTALL.md)** for detailed setup instructions.

```bash
# 1. Install dependencies
composer install && npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate
# Edit .env with your DB credentials

# 3. Migrate & seed
php artisan migrate --seed

# 4. Storage symlink
php artisan storage:link

# 5. Build assets & serve
npm run build
php artisan serve
```

Visit `http://localhost:8000`  
Admin: `http://localhost:8000/admin` → `admin@portfolio.com` / `password`

---

## 🎨 Design System

| Token | Value |
|-------|-------|
| Primary accent | `#6C63FF` |
| Secondary accent | `#43CBFF` |
| Gradient | `135deg, #6C63FF → #43CBFF` |
| Dark background | `#0A0A0F` |
| Card bg (dark) | `rgba(255,255,255,0.05)` |
| Heading font | Syne 700/800 |
| Body font | DM Sans 400/500/600 |

---

## 📦 Database Tables

- `users` — admin accounts
- `projects` — portfolio projects
- `project_images` — project gallery images
- `skills` — tech skills with percentages
- `services` — offered services
- `testimonials` — client testimonials
- `contact_messages` — form submissions
- `site_settings` — key-value site configuration
- `blog_posts` — blog articles
- `newsletters` — subscriber emails

---

## 📄 License

MIT License. Free to use for personal and commercial portfolios.

---

## 🙋 Customization Tips

1. **Update your info** — Admin → Settings → Personal tab
2. **Add projects** — Admin → Projects → Add New
3. **Upload CV** — Admin → Settings → Personal → CV Upload
4. **Set social links** — Admin → Settings → Social Media tab
5. **Configure email** — Set `MAIL_*` in `.env` for contact form notifications
6. **Change accent color** — Edit `--accent` CSS variable in `resources/css/app.css`

