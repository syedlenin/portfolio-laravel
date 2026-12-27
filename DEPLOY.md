# Deployment Guide — Laravel Portfolio Website

## Deploying to a VPS (Ubuntu 22.04 / 24.04)

### 1. Server setup
```bash
# Update & install essentials
sudo apt update && sudo apt upgrade -y
sudo apt install -y git curl unzip

# PHP 8.3
sudo add-apt-repository ppa:ondrej/php -y
sudo apt install -y php8.3-fpm php8.3-mysql php8.3-mbstring \
  php8.3-xml php8.3-curl php8.3-zip php8.3-bcmath \
  php8.3-intl php8.3-gd php8.3-redis

# Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Node.js 20.x
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs

# Nginx & MySQL
sudo apt install -y nginx mysql-server
```

### 2. MySQL database setup
```bash
sudo mysql_secure_installation
sudo mysql -u root -p

CREATE DATABASE portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'portfolio_user'@'localhost' IDENTIFIED BY 'STRONG_PASSWORD_HERE';
GRANT ALL PRIVILEGES ON portfolio_db.* TO 'portfolio_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Deploy the application
```bash
sudo mkdir -p /var/www/portfolio
sudo chown $USER:$USER /var/www/portfolio

# Clone your repo
git clone https://github.com/youruser/portfolio.git /var/www/portfolio
cd /var/www/portfolio

# Install dependencies (production)
composer install --optimize-autoloader --no-dev
npm install && npm run build

# Set permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Environment
cp .env.example .env
php artisan key:generate

# Edit .env with production values
nano .env

# Run migrations
php artisan migrate --seed --force

# Storage symlink
php artisan storage:link

# Optimize for production
php artisan optimize
```

### 4. Nginx configuration
```bash
sudo nano /etc/nginx/sites-available/portfolio
```

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/portfolio/public;
    index index.php;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header X-XSS-Protection "1; mode=block";

    # Gzip compression
    gzip on;
    gzip_types text/css application/javascript text/javascript application/json image/svg+xml;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Cache static assets
    location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg|woff2)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/portfolio /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

### 5. SSL with Let's Encrypt
```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
# Auto-renewal is configured automatically
```

### 6. Supervisor for Queue Workers (optional)
```bash
sudo apt install -y supervisor
sudo nano /etc/supervisor/conf.d/portfolio-worker.conf
```

```ini
[program:portfolio-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/portfolio/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/portfolio/storage/logs/worker.log
```

```bash
sudo supervisorctl reread && sudo supervisorctl update
sudo supervisorctl start portfolio-worker:*
```

---

## Deploying to Shared Hosting (cPanel)

1. Upload all files **except** `public/` folder contents to `/home/youraccount/portfolio/`
2. Upload the **contents** of `public/` to `public_html/`
3. Edit `public_html/index.php` — change the two paths:
   ```php
   require __DIR__.'/../portfolio/vendor/autoload.php';
   $app = require_once __DIR__.'/../portfolio/bootstrap/app.php';
   ```
4. Create `.env` in `/home/youraccount/portfolio/` with your cPanel MySQL credentials
5. Run `php artisan migrate --seed` via cPanel Terminal or SSH
6. Run `php artisan storage:link` — if symlinks are not supported, copy `storage/app/public/` contents to `public_html/storage/`

---

## Deploying to Laravel Forge / Ploi

1. Connect your server (DigitalOcean / AWS / Hetzner)
2. Create a new site pointing to your repository
3. Add environment variables in the dashboard
4. Enable **Quick Deploy** for auto-deploy on git push
5. Run the following deploy script:
   ```bash
   cd /home/forge/yourdomain.com
   git pull origin main
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan migrate --force
   php artisan optimize
   php artisan queue:restart
   ```

---

## Post-Deployment Checklist

- [ ] `.env` has `APP_ENV=production` and `APP_DEBUG=false`
- [ ] `APP_URL` is set to your actual domain with https
- [ ] Database migrations ran successfully
- [ ] `php artisan storage:link` completed
- [ ] Mail sending tested (contact form)
- [ ] Admin login works at `/admin`
- [ ] SSL certificate is active
- [ ] Images upload and display correctly
- [ ] All pages load without errors

