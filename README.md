# Personal Portfolio

> Full-stack personal portfolio site built with Laravel (API) + React (SPA) + Docker.

**Current version:** `0.2.0`

---

## Stack

| Layer     | Technology              |
|-----------|-------------------------|
| Backend   | Laravel 9 (PHP 8.3)     |
| Frontend  | React 19 + Vite         |
| Database  | MySQL 8.0               |
| Web server| Nginx (Alpine)          |
| Runtime   | Docker + Docker Compose |
| CI        | GitHub Actions          |

---

## Project Structure

```
.
├── .github/
│   └── workflows/
│       └── ci.yml          # CI pipeline (lint, audit, tests, docker build)
├── backend/                # Laravel REST API
├── frontend/               # React SPA (Vite)
├── docker/
│   ├── nginx/
│   │   └── default.conf    # Nginx config with security headers
│   ├── php/
│   │   └── Dockerfile      # PHP 8.3-FPM image (non-root)
│   └── node/
│       └── Dockerfile      # Node 20 image for Vite dev server
├── docker-compose.yml
├── .env.example            # Docker Compose env template — copy to .env
└── README.md
```

---

## Getting Started

### Prerequisites
- Docker Desktop running
- Git

### Setup

```bash
# 1. Clone the repository
git clone https://github.com/YOUR_USERNAME/portfolio.git
cd portfolio

# 2. Create environment files
cp .env.example .env                      # Docker Compose (MySQL credentials)
cp backend/.env.example backend/.env      # Laravel app config

# 3. Start all services
docker-compose up --build

# 4. Run database migrations (first time only)
docker exec portfolio_php php artisan migrate
```

### Access
| Service       | URL                        |
|---------------|----------------------------|
| Frontend (dev)| http://localhost:5173      |
| API           | http://localhost/api       |
| Health check  | http://localhost/api/health|
| MySQL         | localhost:3306             |

---

## Changelog

### `0.2.0` — Security Hardening + CI Pipeline
- **Nginx:** Security headers (CSP, X-Frame-Options, HSTS, Referrer-Policy, Permissions-Policy), `server_tokens off`, blocked sensitive file extensions
- **Laravel:** CORS locked to `FRONTEND_URL` env var, dual rate limiters (`api`: 60/min, `contact`: 5/min)
- **Docker:** PHP container runs as non-root (`www-data`), write permissions scoped to `storage/` and `bootstrap/cache/` only
- **Secrets:** `.dockerignore` for both services (`.env` excluded from images), Docker Compose credentials moved to root `.env`
- **CI:** GitHub Actions pipeline — PHP lint (Pint), PHP audit, PHPUnit tests (SQLite in-memory), ESLint, npm audit, Docker build validation

### `0.1.0` — Initial Scaffold
- Laravel 9 project initialized in `backend/`
- React + Vite project initialized in `frontend/`
- Docker Compose with Nginx, PHP-FPM, MySQL, and Node services
- Separate Dockerfiles for PHP and Node
- Nginx reverse proxy: serves React static files, proxies `/api` to PHP-FPM

---

## CI/CD Status

| Pipeline | Status |
|----------|--------|
| CI       | [![CI](https://github.com/YOUR_USERNAME/portfolio/actions/workflows/ci.yml/badge.svg)](https://github.com/YOUR_USERNAME/portfolio/actions/workflows/ci.yml) |
| CD       | _Not yet implemented_ |

---

## Roadmap

- [ ] CD pipeline (GitHub Container Registry + server deploy)
- [ ] Portfolio API endpoints (projects, skills, contact form)
- [ ] React UI implementation
- [ ] HTTPS / SSL (Let's Encrypt)
- [ ] Production environment hardening (`APP_DEBUG=false`, `APP_ENV=production`)
