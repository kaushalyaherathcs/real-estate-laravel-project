# CyloneKeys — Real Estate Listing Management Website

A dynamic, database-driven Real Estate Listing Management web application built with **Laravel**.

Registered users can publish, browse, update, and delete property advertisements with image uploads, while role/ownership authorization ensures users can only modify or delete their own listings.

---

## Features

- **User Authentication:** Secure registration, login, and logout powered by Laravel Breeze (passwords hashed with `bcrypt`).
- **Public Landing Page:** Displays the latest property listings styled with Bootstrap 5 (contact details remain protected for logged-in users).
- **Create Property Listings:** Authenticated users can publish properties with a title, image (JPG/PNG/WebP, max 2 MB), description, location, price (LKR), and contact number.
- **Browse All Listings:** View advertisements published by all registered users, including the publisher's name, paginated and sorted newest first.
- **My Listings Dashboard:** Dedicated dashboard showing only the logged-in user's properties, total listing count, and combined listed value.
- **Edit & Delete Own Listings:** Full CRUD functionality protected by `PropertyPolicy` and `Gate::authorize()`, with a confirmation dialog before deletion.
- **Security Best Practices:** CSRF protection, server-side input validation, SQL injection prevention via Eloquent ORM, mass-assignment protection (`$fillable`), XSS escaping via Blade `{{ }}`, and database-backed session management.

---

## Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | PHP 8.5, Laravel 13.x |
| **Authentication** | Laravel Breeze (Blade + Alpine.js) |
| **Database** | MySQL (XAMPP / phpMyAdmin) |
| **Frontend** | Tailwind CSS, Bootstrap 5.3 (CDN), Vite |
| **Package Managers** | Composer 2.8, Node.js / npm |

---

## Database Schema

The application uses two primary relational tables with a **One-to-Many (`1:N`)** relationship (`ON DELETE CASCADE`):

- **`users`** (`id`, `name`, `email` UNIQUE, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`)
- **`properties`** (`id`, `user_id` FK → `users.id`, `title`, `property_image`, `description`, `location`, `price`, `contact_number`, `created_at`, `updated_at`)

Supporting Laravel tables (`sessions`, `cache`, `jobs`, `migrations`, `password_reset_tokens`) are also created automatically via migrations.

---

## Local Setup Instructions

1. **Clone the repository**
   ```bash
   git clone https://github.com/<your-username>/<your-repo-name>.git
   cd real-estate
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   Copy `.env.example` to `.env` and update your database credentials:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=real_estate_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Set up the database**
   - Create a database named `real_estate_db` in phpMyAdmin (MySQL).
   - Either import the included `real_estate_db.sql` file **or** run:
     ```bash
     php artisan migrate
     ```

5. **Create the storage symlink (for property images)**
   ```bash
   php artisan storage:link
   ```

6. **Build frontend assets (optional if `public/build` is already included)**
   ```bash
   npm install
   npm run build
   ```

7. **Run the application**
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.

---

## Developed by - @kaushalyaherathcs

## 📄 License

This project is licensed under the [MIT License](LICENSE).
