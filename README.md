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


## 👤 Developer

Developed by ([@kaushalyaherathcs](https://github.com/kaushalyaherathcs)).<br>
all right received

## 📄 License

This project is licensed under the [MIT License](LICENSE).
