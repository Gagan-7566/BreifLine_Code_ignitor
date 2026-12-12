# BriefLine – News Application (CodeIgniter 4)

## Student Details
- **Name:** Gagan Gowda KA
- **Registration Number:** 24UG00351
- **University:** Chanakya University

## Project Details
- **Project Name:** BriefLine
- **Evaluation:** Midterm Evaluation

## Project Description
BriefLine is a minimalist web-based news application built with **CodeIgniter 4 (PHP MVC)** and **MySQL**. It presents clear updates on science, space discovery, and clean energy through a clean, responsive Bootstrap 5 interface.

The application includes user authentication (sign up and login), public article viewing, and a protected admin dashboard for creating, editing, publishing, uploading images for, and deleting news articles.

## Tech Stack
- **Frontend:** HTML, Bootstrap 5
- **Backend:** PHP 8.0+ with CodeIgniter 4.4
- **Database:** MySQL (via CodeIgniter MySQLi driver & Migrations)

## Project Structure
- `app/Controllers/` — `Home`, `Article`, `Auth`, `AdminAuth`, `Admin\Dashboard`, `Admin\News`
- `app/Models/` — `NewsModel`, `UserModel`
- `app/Filters/` — `AdminAuthFilter`
- `app/Database/Migrations/` — `users` and `news` table migrations
- `app/Database/Seeds/` — `BriefLineSeeder` (starter admin + Science & Space articles)
- `app/Views/` — Bootstrap 5 layouts, partials, public pages, auth, and admin views
- `public/` — Web document root (`index.php`, `assets/`, `images/`, `uploads/`)

## Local Setup (XAMPP / PHP 8.0+)
1. Ensure PHP's `intl` extension is enabled in `C:\xampp\php\php.ini` (`extension=intl`).
2. Start **MySQL** in XAMPP and create the `briefline` database (if it does not exist yet):
   ```sql
   CREATE DATABASE IF NOT EXISTS briefline CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Copy `env` to `.env` (already preconfigured for local `briefline` MySQL) and adjust database credentials if needed.
4. Run migrations and seed starter data:
   ```bash
   php spark migrate
   php spark db:seed BriefLineSeeder
   ```
   Seeded admin login: `admin@briefline.local` / `admin123` (change in production).
5. Start the local development server:
   ```bash
   php spark serve
   ```
   Or point Apache's `DocumentRoot` to the `public/` directory.

## GitHub Repository
https://github.com/Gagan-7566/BriefLine
