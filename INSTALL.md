# Installation Guide — Laravel Portfolio Website

## Requirements
- PHP 8.2+
- Composer 2.x
- MySQL 8.0+ (or MariaDB 10.6+)
- Node.js 18+ & npm
- Git

---

## Quick Start (Local Development)

### 1. Clone / Extract the project
```bash
cd /var/www   # or wherever you keep projects
# If using git:
git clone <your-repo-url> portfolio
cd portfolio

# If extracting zip:
unzip portfolio-laravel.zip -d portfolio
cd portfolio
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Install Node.js dependencies & build assets
```bash
npm install
npm run build
```

### 4. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials:
```env
APP_NAME="My Portfolio"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio_db
DB_USERNAME=root
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=hello@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 5. Create the database
```bash
mysql -u root -p -e "CREATE DATABASE portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 6. Run migrations and seed data
```bash
php artisan migrate --seed
```

### 7. Create storage symlink
```bash
php artisan storage:link
```

### 8. Start the development server
```bash
php artisan serve
```

Visit **http://localhost:8000** — your portfolio is live!

**Admin Panel:** http://localhost:8000/admin  
**Credentials:** admin@portfolio.com / password

---

## Development Workflow

### Hot-reload assets during development
```bash
npm run dev
```

### Clear caches
```bash
php artisan optimize:clear
```

### Re-seed (WARNING: destroys existing data)
```bash
php artisan migrate:fresh --seed
```

---

## Configuration

### Email (for contact form notifications)
Set MAIL_* variables in `.env`. For local testing use Mailtrap or Mailpit:
```bash
# Install Mailpit for local email testing
# https://mailpit.axllent.org/docs/install/
```

### Image storage
Uploaded images go to `storage/app/public/`. The `php artisan storage:link` command creates a symlink at `public/storage` so they are web-accessible.

### Google Maps (Contact page)
Add your Google Maps Embed API key to `GOOGLE_MAPS_KEY` in `.env`, then update the embed URL in `resources/views/pages/contact.blade.php`.

