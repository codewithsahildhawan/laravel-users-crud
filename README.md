# Laravel User Management System

A simple User Management system built with **Laravel 12**, implementing CRUD operations, AJAX-based status toggle, toast notifications, and server-side validation. This project demonstrates best practices for handling forms, AJAX requests, and Bootstrap 5 integration.

---

## Features

* Create, edit, update, and delete users
* AJAX form submission with real-time error handling
* Toggle user **Active/Inactive** status without page reload
* Toast notifications for success/error messages
* Pagination with Bootstrap 5 styling
* Server-side validation using Laravel FormRequest
* Password hashing and confirmation
* Clean reusable Blade components

---

## Requirements

* PHP >= 8.1
* Laravel 12
* MySQL or PostgreSQL
* Composer
* Node.js & NPM (optional, for compiling assets)

---

## Installation

1. Clone the repository:

```bash
git clone https://github.com/yourusername/laravel-user-management.git
cd laravel-user-management
```

2. Install PHP dependencies:

```bash
composer install
```

3. Copy `.env.example` to `.env` and configure database:

```bash
cp .env.example .env
```

4. Generate application key:

```bash
php artisan key:generate
```

5. Run migrations:

```bash
php artisan migrate
```

6. (Optional) Seed the database with sample users:

```bash
php artisan db:seed
```

7. Install frontend dependencies (if using Laravel Mix or Vite):

```bash
npm install
npm run dev
```

8. Serve the application:

```bash
php artisan serve
```

Open your browser at [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## Routes

| Method | URI                   | Action                       | Name               |
| ------ | --------------------- | ---------------------------- | ------------------ |
| GET    | /                     | UserController\@index        | users.index        |
| GET    | /create               | UserController\@create       | users.create       |
| POST   | /store                | UserController\@store        | users.store        |
| GET    | /{user}/edit          | UserController\@edit         | users.edit         |
| PUT    | /{user}/update        | UserController\@update       | users.update       |
| DELETE | /{user}/delete        | UserController\@destroy      | users.destroy      |
| POST   | /{user}/toggle-status | UserController\@toggleStatus | users.toggleStatus |

---

## Blade Components

* **Reusable input component:** `resources/views/components/form-input.blade.php`
* Handles label, name, type, placeholder, value, required, and validation errors.

---

## JavaScript / AJAX

* Form submissions handled via jQuery AJAX
* Status toggle handled via AJAX on `.toggleStatusBtn`
* Toast notifications displayed for success and error events

---

## Validation

* Form validation implemented using `App\Http\Requests\UserRequest`
* Validation rules include:

  * `first_name` and `last_name`: required, string, max 255
  * `email`: required, valid email, unique
  * `password`: required for new users, confirmed, min 8 characters
* AJAX error messages shown inline next to form fields

---

## Database

**users table schema:**

| Column      | Type         | Notes                    |
| ----------- | ------------ | ------------------------ |
| id          | BIGINT       | Primary key              |
| first\_name | VARCHAR(255) | Required                 |
| last\_name  | VARCHAR(255) | Required                 |
| email       | VARCHAR(255) | Required, unique         |
| password    | VARCHAR(255) | Hashed                   |
| is\_active  | TINYINT      | 1 = Active, 0 = Inactive |
| created\_at | TIMESTAMP    | Auto                     |
| updated\_at | TIMESTAMP    | Auto                     |

---

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature-name`)
3. Commit your changes (`git commit -m 'Add new feature'`)
4. Push to the branch (`git push origin feature-name`)
5. Open a pull request

---

## License

This project is **open-source** and available under the [MIT License](LICENSE).

---

## Author

**Your Name** – https://github.com/codewithsahildhawan/
