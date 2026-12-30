# CampusPress — TAU-SEN 305 Holiday Assignment

A Laravel 10 blog and RESTful JWT API platform built for the TAU-SEN 305 assignment.

## Student Information
- **Full Name:** Ewumi Samuel
- **Matriculation Number:** 24/10MSS086
- **Course:** TAU-SEN 305

## Tech Stack & Versions
- **PHP:** 8.1+
- **Framework:** Laravel 10
- **Database:** MySQL (`campuspress`)
- **Frontend:** Blade & Tailwind CSS
- **Authentication:** `php-open-source-saver/jwt-auth` (^2.1)

## Setup Steps
1. **Clone the repository:**
   ```bash
   git clone [https://github.com/YOUR_USERNAME/tau-sen305-holiday-24-10mss086.git](https://github.com/YOUR_USERNAME/tau-sen305-holiday-24-10mss086.git)
   cd tau-sen305-holiday-24-10mss086
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Configure environment variables:**
   ```bash
   cp .env.example .env
   ```
   Update `.env` with your MySQL database credentials (`DB_DATABASE=campuspress`).

4. **Generate application and JWT secrets:**
   ```bash
   php artisan key:generate
   php artisan jwt:secret
   ```

5. **Run migrations and seed the database:**
   ```bash
   php artisan migrate --seed
   ```

6. **Start the development server:**
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.

## Default Test Credentials
- **Email:** `samuel@campuspress.test`
- **Password:** `password`

## Testing & API Documentation
- **Automated Feature Tests:** Run `php artisan test`
- **Postman Collection:** Import `docs/api_collection.json`
- **Screenshots:** Available in the `screenshots/` directory