# BarberShop — Salon Booking & Business Management

> A full-featured barber/salon booking system with role-based access, staff availability management, and owner dashboard with income/expense analytics.

**Built with:** Laravel 12, Breeze (Blade + Tailwind), Filament v3, Chart.js

---

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- SQLite (default) or MySQL

### Installation

```bash
# Clone the repo
git clone <repo-url> barbershop
cd barbershop

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database (SQLite — default)
touch database/database.sqlite
php artisan migrate --seed

# Build frontend
npm run build
# or for development:
npm run dev

# Start server
php artisan serve
```

Visit: [http://localhost:8000](http://localhost:8000)

---

## 👤 Demo Credentials

| Role     | Email                  | Password     |
|----------|------------------------|--------------|
| Owner    | owner@barbershop.test  | password     |
| Barber   | barber1@barbershop.test| password     |
| Barber   | barber2@barbershop.test| password     |
| Customer | customer@barbershop.test| password    |

---

## 🏗 Architecture

### Roles & Permissions
- **Owner**: Full access — manage services, barbers, appointments, finances
- **Barber**: View own appointments, mark days off, cancel/complete appointments
- **Customer**: Browse services, book appointments, manage own bookings

### Core Features
- 📅 **Online Booking** — Select service → barber → time slot → confirm
- 🗓 **Availability Management** — Barbers can block off days/ranges
- 💰 **Finance Dashboard** — Income/expense tracking, weekly/monthly charts
- 🔒 **Role-Based Access** — Spatie Laravel Permission
- 📊 **Owner Panel** — Custom analytics dashboard

### Tech Stack
| Layer     | Technology |
|-----------|-----------|
| Backend   | Laravel 12 |
| Auth      | Laravel Breeze |
| Admin     | Custom Blade Dashboard |
| Frontend  | Blade + Tailwind CSS |
| Charts    | Chart.js |
| DB        | SQLite (dev) / MySQL (prod) |
| Timezone  | Europe/Istanbul |

---

## 🧭 Milestones

- [x] **Milestone 0**: Scaffolding — Laravel + Breeze + blue theme
- [x] **Milestone 1**: Roles & authorization (Spatie Permission)
- [x] **Milestone 2**: Core booking data model & Seeders
- [x] **Milestone 3**: Customer booking flow (Wizard + Slots)
- [x] **Milestone 4**: Barber panel (Appointments & Availability)
- [x] **Milestone 5**: Owner dashboard (Analytics & Finance)
- [x] **Milestone 6**: Polish & portfolio readiness

---

## 📁 Project Structure

```
├── app/
│   ├── Http/Controllers/
│   │   ├── BookingController.php
│   │   ├── BarberController.php
│   │   ├── FinanceController.php
│   │   ├── ReportController.php
│   │   └── ...
│   ├── Models/
│   └── Middleware/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── booking/        (Customer Flow)
│       ├── barber/         (Barber Panel)
│       ├── owner/          (Owner Dashboard)
│       └── components/
├── routes/
│   ├── web.php
│   └── auth.php
└── public/
```

---

## 📜 License

This project is for portfolio/demo purposes.

---

*Built by Burak — 2026*
