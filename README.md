# 🎬 Image & Video Converter

A Laravel-based web application for converting, processing, and managing images and videos. Built with a rich set of packages including FFmpeg integration, Spatie Media Library, role-based permissions, and a Dockerized development environment.

---

## ✨ Features

- **Image conversion & processing** — resize, crop, and convert images using Intervention Image
- **Video conversion** — transcode and process video files via FFmpeg (pbmedia/laravel-ffmpeg)
- **Media library** — manage uploaded files with Spatie Laravel Media Library
- **Role-based access control** — user permissions managed via Spatie Laravel Permission
- **Interactive data tables** — powered by Yajra DataTables
- **Authentication** — Laravel UI with Sanctum API token support
- **SweetAlert notifications** — clean modal-based user feedback
- **Dockerized environment** — Laravel Sail with MySQL 8.0 for consistent dev setup

---

## 🧰 Requirements

| Requirement | Version |
|---|---|
| PHP | ^8.0.2 |
| Composer | ^2.x |
| Node.js & NPM | ^16.x or later |
| MySQL | 8.0 |
| FFmpeg | Latest stable |
| Docker & Docker Compose | (optional, for Sail) |

---

## 🚀 Installation

### Option 1 — Standard (local PHP environment)

**1. Clone the repository**
```bash
git clone https://github.com/moeezniddu/image-video-convertor.git
cd image-video-convertor
```

**2. Install PHP dependencies**
```bash
composer install
```

**3. Install Node dependencies**
```bash
npm install
```

**4. Set up environment file**
```bash
cp .env.example .env
```

**5. Generate application key**
```bash
php artisan key:generate
```

**6. Configure your database**

Open `.env` and update the following values:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=image_video_convertor
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

**7. Run database migrations and seeders**
```bash
php artisan migrate --seed
```

**8. Link the storage folder**
```bash
php artisan storage:link
```

**9. Build frontend assets**
```bash
npm run dev
```

**10. Start the development server**
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`.

---

### Option 2 — Docker (Laravel Sail)

**1. Clone the repository**
```bash
git clone https://github.com/moeezniddu/image-video-convertor.git
cd image-video-convertor
```

**2. Copy the environment file**
```bash
cp .env.example .env
```

**3. Install Composer dependencies (without local PHP)**
```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php81-composer:latest \
    composer install --ignore-platform-reqs
```

**4. Start Sail**
```bash
./vendor/bin/sail up -d
```

**5. Generate app key and run migrations**
```bash
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
```

**6. Build frontend assets**
```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```

The application will be available at `http://localhost`.

---

## ▶️ Running the Project

| Command | Description |
|---|---|
| `php artisan serve` | Start the local dev server |
| `npm run dev` | Build frontend assets (development) |
| `npm run build` | Build frontend assets (production) |
| `php artisan queue:work` | Start background job processing |
| `php artisan storage:link` | Create the public storage symlink |

---

## 📁 Repository Structure

```
image-video-convertor/
├── app/
│   ├── Helpers/
│   │   └── Helpers.php             # Global helper functions
│   ├── Http/
│   │   ├── Controllers/            # Application controllers
│   │   └── Middleware/             # Custom middleware
│   └── Models/                     # Eloquent models
├── bootstrap/                      # Framework bootstrap files
├── config/                         # Application configuration files
├── database/
│   ├── migrations/                 # Database migration files
│   ├── factories/                  # Model factories for testing
│   └── seeders/                    # Database seeders
├── docker/
│   └── 8.1/
│       └── Dockerfile              # PHP 8.1 Docker image definition
├── lang/                           # Language / translation files
├── public/                         # Web root (index.php, assets)
├── resources/
│   ├── views/                      # Blade templates
│   ├── js/                         # JavaScript source files
│   └── css/                        # CSS/SCSS source files
├── routes/
│   ├── web.php                     # Web routes
│   └── api.php                     # API routes
├── storage/                        # Logs, cache, uploaded media
├── tests/                          # Unit and feature tests
├── .env.example                    # Example environment config
├── composer.json                   # PHP dependencies
├── docker-compose.yml              # Laravel Sail Docker setup
├── package.json                    # Node.js dependencies
├── vite.config.js                  # Vite bundler config
└── webpack.mix.js                  # Laravel Mix config (legacy)
```

---

## ⚙️ Key Environment Variables

```env
APP_NAME=ImageVideoConverter
APP_ENV=local
APP_KEY=                        # Generated via artisan key:generate
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=image_video_convertor
DB_USERNAME=root
DB_PASSWORD=

# Media / FFmpeg
FFMPEG_BINARIES=/usr/bin/ffmpeg
FFPROBE_BINARIES=/usr/bin/ffprobe

# Queue driver (use 'database' or 'redis' for video jobs)
QUEUE_CONNECTION=sync

# Storage
FILESYSTEM_DISK=local
```

---

## 📦 Key Packages

| Package | Purpose |
|---|---|
| `intervention/image` | Image resizing, cropping, and conversion |
| `pbmedia/laravel-ffmpeg` | Video processing via FFmpeg |
| `spatie/laravel-medialibrary` | File/media management |
| `spatie/laravel-permission` | Role and permission management |
| `laravel/sanctum` | API token authentication |
| `laravel/ui` | Auth scaffolding (login/register) |
| `yajra/laravel-datatables` | Server-side DataTables |
| `realrashid/sweet-alert` | SweetAlert modal notifications |

---

## 🧪 Running Tests

```bash
php artisan test
```

Or with PHPUnit directly:

```bash
./vendor/bin/phpunit
```

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/your-feature-name`
3. Commit your changes: `git commit -m 'Add some feature'`
4. Push to the branch: `git push origin feature/your-feature-name`
5. Open a Pull Request

Please make sure your code follows the existing style (`.styleci.yml` and `.prettierrc.json` are configured).

---

## 🛡️ Security

If you discover a security vulnerability, please open a private issue or contact the repository owner directly. Do not disclose security issues publicly.

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
