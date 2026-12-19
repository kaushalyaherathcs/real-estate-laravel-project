# CyloneKeys - Real Estate Listing Management Website

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-database-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

A dynamic, database-driven real estate listing website built with **Laravel**. Registered users can publish, browse, update and delete property advertisements with image uploads. Ownership-based authorization makes sure users can only change or delete **their own** listings.



## Features

- **User authentication:** registration, login and logout with Laravel Breeze. Passwords are hashed with bcrypt.
- **Public landing page:** shows the published listings with image, title, location and price. Publisher names and contact numbers are shown only to logged-in users.
- **Create listings:** authenticated users publish a property with a title, image (JPG, PNG or WebP, max 2 MB), description, location, price (LKR) and contact number. The listing is linked to the logged-in user automatically.
- **Browse all listings:** a protected page showing every user's listings with the publisher's name, newest first, paginated.
- **My Listings dashboard:** shows only the logged-in user's properties, with an overview (number of listings, total listed value, latest listing date), a listings table and the add-listing form on one scrolling page.
- **Edit and delete own listings:** full CRUD protected by `PropertyPolicy` and `Gate::authorize()`. Editing shows the existing values, the image can be replaced, and deleting asks for confirmation first.
- **Server-side validation:** every form is validated with Laravel validation rules and shows an error message under each field.

---

## Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | PHP 8.5, Laravel 13.x |
| **Authentication** | Laravel Breeze (Blade + Alpine.js) |
| **Database** | MySQL (XAMPP / phpMyAdmin) |
| **Frontend** | Blade templates, Tailwind CSS (Breeze pages), custom CSS based on free HTML templates (landing page and dashboard), Vite |
| **Tools** | Composer 2.8, Node.js / npm, Git |

---

## Getting Started

### Prerequisites

- PHP with the `pdo_mysql`, `mbstring` and `fileinfo` extensions enabled
- Composer
- Node.js and npm
- MySQL (for example through XAMPP)

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/kaushalyaherathcs/real-estate-laravel-project-.git
cd real-estate-laravel-project-

# 2. Install dependencies
composer install
npm install

# 3. Create the environment file and application key
cp .env.example .env        # on Windows PowerShell: copy .env.example .env
php artisan key:generate
```

### Database

1. Start MySQL and create an empty database named `real_estate_db` (collation `utf8mb4_unicode_ci`).
2. Open `.env` and check the database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=real_estate_db
DB_USERNAME=root
DB_PASSWORD=
```

3. Create the tables:

```bash
php artisan migrate
```

### Run the application

```bash
# Make uploaded images accessible from the browser
php artisan storage:link

# Compile the front-end assets (use "npm run build" for a one-time build)
npm run dev

# In a second terminal, start the server
php artisan serve
```

Open **http://127.0.0.1:8000** in your browser.


## Project Structure

```text
app/
  Http/Controllers/
    PropertyController.php     Listings CRUD, dashboard, landing page data
    Auth/                      Breeze authentication controllers
  Models/
    Property.php               Property model, $fillable, belongsTo(User)
    User.php                   User model, hasMany(Property)
  Policies/
    PropertyPolicy.php         Ownership rules for update and delete
database/migrations/           users and properties table definitions
resources/views/
  welcome.blade.php            Public landing page
  dashboard.blade.php          My Listings dashboard
  properties/                  Browse Listings and Edit pages
  auth/                        Login and registration pages
routes/
  web.php, auth.php            Application and authentication routes
```

---

## Credits

- [Laravel](https://laravel.com) and [Laravel Breeze](https://github.com/laravel/breeze)

---

## Developer

Developed by [@kaushalyaherathcs](https://github.com/kaushalyaherathcs).

---

## License

This project is licensed under the [MIT License](LICENSE).
