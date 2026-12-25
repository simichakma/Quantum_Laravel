## 📖 Overview

**Quantum Healing** helps organizers run their healing programs smoothly. Instead of tracking attendance in notebooks and spreadsheets, admins can record sessions, organize events, manage teams across branches and keep members informed, all in one place.

---

## ✨ Features

| Module | What it does |
| --- | --- |
| 🧘 **Healing Attendance** | Record and track member attendance for each healing session |
| 📅 **Events** | Create, schedule and manage healing events and programs |
| 👥 **Teams** | Organize members into teams and assign team leaders |
| 🏢 **Branches** | Manage multiple branches and their members |
| 💬 **Communication** | Send notices and messages to members and teams |
| 📊 **Dashboard & Reports** | Overview of attendance, events and member activity |
| 🔐 **Authentication** | Secure login with role-based access for admins and staff |

---

## 🛠️ Tech Stack

| Layer | Technology |
| --- | --- |
| **Back End** | Laravel (PHP) |
| **Front End** | Blade, Bootstrap, JavaScript, jQuery |
| **Database** | MySQL |
| **Server** | Apache |

---

## 📸 Screenshots

> Add screenshots of the app in a `screenshots/` folder and update the paths below.

| Dashboard | Attendance |
| --- | --- |
| ![Dashboard](screenshots/dashboard.png) | ![Attendance](screenshots/attendance.png) |

| Events | Teams |
| --- | --- |
| ![Events](screenshots/events.png) | ![Teams](screenshots/teams.png) |

---

## ⚙️ Installation

### Requirements
- PHP 8.1 or higher
- Composer
- MySQL 5.7+ / MariaDB
- Node.js & npm (for front-end assets)

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/simichakma/Quantum_Laravel.git
cd Quantum_Laravel
```

**2. Install dependencies**
```bash
composer install
npm install
```

**3. Set up the environment file**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Configure the database** in `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quantum_healing
DB_USERNAME=root
DB_PASSWORD=
```

**5. Run migrations** (or import the provided SQL file)
```bash
php artisan migrate --seed
```

**6. Build assets and start the server**
```bash
npm run build
php artisan serve
```

Open **http://127.0.0.1:8000** in your browser.

---

## 📁 Project Structure

```
Quantum_Laravel/
├── app/
│   ├── Http/Controllers/   # Attendance, Event, Team, Branch controllers
│   └── Models/             # Eloquent models
├── database/
│   ├── migrations/         # Database tables
│   └── seeders/            # Sample data
├── resources/views/        # Blade templates
├── routes/web.php          # Web routes
├── public/                 # CSS, JS, images
└── .env.example            # Environment settings
```

---

## 🗺️ Roadmap

- [ ] Export attendance reports to PDF / Excel
- [ ] SMS and email notifications for events
- [ ] Mobile-friendly attendance check-in
- [ ] REST API for a mobile app

---
