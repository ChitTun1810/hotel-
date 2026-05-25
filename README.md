# 🏨 Hotel Booking System

A full-featured Hotel Booking Management System built with **Laravel 12**, **AdminLTE**, and **MySQL**. It supports an admin panel for managing rooms and bookings, along with a public-facing booking flow for guests.

---

## ✨ Features

- 🔐 **Authentication** — Register, login, and password reset via Laravel UI
- 🛏️ **Room Management** — Admins can create, update, and delete rooms with availability status
- 📅 **Booking Management** — Guests can book rooms; admins can view and manage all reservations
- 👥 **User Management** — Admin panel for managing registered users
- 📊 **Admin Dashboard** — Stats overview with booking and room summaries
- 🎨 **AdminLTE UI** — Clean, responsive back-office interface

---

## 🛠️ Tech Stack

| Layer       | Technology                  |
|-------------|-----------------------------|
| Backend     | PHP 8.2 / Laravel 12        |
| Frontend    | Blade, AdminLTE 3, Bootstrap |
| Database    | MySQL 8.0                   |
| Web Server  | Nginx (Alpine)              |
| Runtime     | PHP-FPM 8.2                 |
| Build Tools | Vite, Node.js               |
| Container   | Docker / Docker Compose     |

---

## 📁 Project Structure

```
hotel/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/           # AdminDashboard, Room, Booking, User controllers
│   │   ├── Auth/            # Login, Register, etc.
│   │   ├── BookingController.php
│   │   └── HomeController.php
│   └── Models/              # User, Room, Booking
├── database/
│   ├── migrations/          # All table migrations
│   ├── seeders/
│   └── factories/
├── resources/views/
│   ├── admin/               # Admin panel views
│   └── auth/                # Auth views
├── nginx/
│   └── default.conf         # Nginx server config
├── Dockerfile               # PHP-FPM container
├── docker-compose.yml       # Multi-container setup
└── .env.docker              # Docker-specific env vars
```

---

## 🐳 Docker Setup

### Prerequisites

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed and running
- Git

### 1. Clone the Repository

```bash
git clone https://github.com/<your-username>/hotel.git
cd hotel
```

### 2. Configure Environment

Copy the Docker environment file:

```bash
cp .env.docker .env
```

> **Note:** The `.env.docker` file is pre-configured for Docker networking. Do **not** use your local `.env` when running with Docker.

### 3. Build and Start Containers

```bash
docker compose up -d --build
```

This starts three services:

| Service | Container     | Port          | Description          |
|---------|---------------|---------------|----------------------|
| `app`   | `hotel_app`   | —             | PHP-FPM 8.2 runtime  |
| `db`    | `hotel_db`    | `3307:3306`   | MySQL 8.0 database   |
| `nginx` | `hotel_nginx` | `8888:80`     | Nginx web server     |

### 4. Install Dependencies & Run Migrations

```bash
# Install PHP dependencies
docker compose exec app composer install

# Generate application key (if not already in .env.docker)
docker compose exec app php artisan key:generate

# Run database migrations
docker compose exec app php artisan migrate

# (Optional) Seed the database
docker compose exec app php artisan db:seed
```

### 5. Build Frontend Assets

```bash
docker compose exec app npm install
docker compose exec app npm run build
```

### 6. Set Storage Permissions

```bash
docker compose exec app chmod -R 775 storage bootstrap/cache
```

### 7. Open the App

Visit: **[http://localhost:8888](http://localhost:8888)**

---

## 🔧 Docker Architecture

```
┌─────────────────────────────────────────┐
│              Docker Network             │
│              hotel_network              │
│                                         │
│  ┌──────────┐    ┌───────────────────┐  │
│  │  nginx   │───▶│  app (PHP-FPM)    │  │
│  │ :8888:80 │    │  hotel_app:9000   │  │
│  └──────────┘    └────────┬──────────┘  │
│                           │             │
│                  ┌────────▼──────────┐  │
│                  │  db (MySQL 8.0)   │  │
│                  │  hotel_db:3306    │  │
│                  └───────────────────┘  │
└─────────────────────────────────────────┘
```

- **Nginx** serves static files and proxies PHP requests to **PHP-FPM** via FastCGI
- **PHP-FPM** handles all Laravel application logic
- **MySQL** persists data in a named Docker volume (`db_data`)
- All three services communicate over the `hotel_network` bridge network

---

## 🖥️ Local Development (Without Docker)

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+ & npm
- MySQL 8.0 (or [Laravel Herd](https://herd.laravel.com/))

### Setup

```bash
# Install PHP dependencies
composer install

# Copy and configure environment
cp .env.example .env
php artisan key:generate

# Configure your database credentials in .env, then:
php artisan migrate

# Install and build frontend
npm install
npm run dev
```

---

## 🧰 Useful Docker Commands

```bash
# View running containers
docker compose ps

# View application logs
docker compose logs -f app

# Access the app container shell
docker compose exec app bash

# Run Artisan commands
docker compose exec app php artisan <command>

# Run Tinker (REPL)
docker compose exec app php artisan tinker

# Stop all containers
docker compose down

# Stop and remove volumes (wipes database)
docker compose down -v
```

---

## 🗄️ Database

| Setting       | Value        |
|---------------|--------------|
| Host          | `db` (Docker) / `127.0.0.1` (local) |
| Port          | `3307` (host) / `3306` (container)  |
| Database      | `my_hotel`   |
| Username      | `root`       |
| Password      | `secret`     |

You can connect with any MySQL client (e.g., TablePlus, DBeaver) using host `127.0.0.1` and port `3307`.

---

## 🚀 Deployment

For production deployment:

1. Set `APP_ENV=production` and `APP_DEBUG=false` in your environment
2. Generate a secure `APP_KEY`
3. Use a strong database password
4. Run `composer install --optimize-autoloader --no-dev`
5. Run `npm run build` and serve the `/public/build` assets
6. Configure proper Nginx SSL with Let's Encrypt

---

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/your-feature`
3. Commit your changes: `git commit -m "feat: add your feature"`
4. Push to the branch: `git push origin feature/your-feature`
5. Open a Pull Request

---

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).
