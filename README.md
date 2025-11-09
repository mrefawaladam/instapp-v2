# InstApp v2

Aplikasi Instagram-like yang dibangun dengan Laravel 12 dan Inertia.js Vue 3.

## Teknologi yang Digunakan

- **Backend**: Laravel 12
- **Frontend**: Vue 3 dengan TypeScript
- **SSR Framework**: Inertia.js
- **Styling**: Tailwind CSS
- **Build Tool**: Vite
- **Database**: SQLite (default) / MySQL / PostgreSQL

## Persyaratan Sistem

Sebelum memulai, pastikan Anda telah menginstall:

- **PHP** >= 8.2
- **Composer** (dependency manager untuk PHP)
- **Node.js** >= 18.x dan **npm** atau **yarn**
- **Database** (SQLite, MySQL, atau PostgreSQL)

## Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/mrefawaladam/instapp-v2
cd instapp-v2
```

### 2. Install Dependencies PHP

```bash
composer install
```

### 3. Setup Environment

Buat file `.env` dari template (jika belum ada):

```bash
cp .env.example .env
```

Atau jika file `.env.example` tidak ada, buat file `.env` baru dan konfigurasi sesuai kebutuhan:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

**Untuk SQLite (default):**

Buat file database SQLite:

```bash
touch database/database.sqlite
```

Pastikan konfigurasi di `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

**Untuk MySQL/PostgreSQL:**

Update file `.env` dengan konfigurasi database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

### 5. Jalankan Migration

```bash
php artisan migrate
```

### 6. (Opsional) Seed Database

Jika ada seeder untuk data dummy:

```bash
php artisan db:seed
```

### 7. Install Dependencies Node.js

```bash
npm install
```

### 8. Build Assets

Untuk development:

```bash
npm run dev
```

Atau untuk production:

```bash
npm run build
```

## Menjalankan Aplikasi

### Development Mode

Jalankan server Laravel dan Vite secara bersamaan:

```bash
composer run dev
```

Atau jalankan secara terpisah:

**Terminal 1 - Laravel Server:**
```bash
php artisan serve
```

**Terminal 2 - Vite Dev Server:**
```bash
npm run dev
```

Aplikasi akan tersedia di `http://localhost:8000`

### Production Mode

1. Build assets terlebih dahulu:
```bash
npm run build
```

2. Optimasi Laravel:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. Jalankan server:
```bash
php artisan serve
```

## Struktur Project

```
instapp-v2/
├── app/
│   ├── Domain/           # Domain layer (Contracts, Repositories, Services)
│   ├── Http/             # HTTP layer (Controllers, Middleware, Requests)
│   └── Models/           # Eloquent Models
├── database/
│   ├── migrations/       # Database migrations
│   └── seeders/          # Database seeders
├── resources/
│   ├── js/
│   │   ├── Components/   # Vue Components
│   │   ├── Pages/        # Inertia Pages
│   │   ├── composables/  # Vue Composables
│   │   └── types/        # TypeScript types
│   └── css/              # CSS files
├── routes/
│   ├── api.php          # API routes
│   └── web.php          # Web routes
└── tests/               # Test files
```

## Testing

Jalankan test suite:

```bash
composer test
```

Atau dengan PHPUnit:

```bash
php artisan test
```

## Fitur Utama

- ✅ Authentication & Authorization
- ✅ Post Management
- ✅ Media Upload
- ✅ Like & Comment System
- ✅ Follow/Unfollow Users
- ✅ Search Functionality
- ✅ Notifications
- ✅ Bookmarks
- ✅ Tags System

