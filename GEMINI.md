# GEMINI.md

## Project Overview

This is a web application built with the Laravel framework (version 12). It appears to be a simple program management system. The application uses a MySQL database (inferred from `config/database.php`) and Tailwind CSS for the frontend.

The application has the following key features:

*   User authentication (login/logout).
*   A public-facing page.
*   An authenticated area to manage a single program's information.

## Building and Running

### Prerequisites

*   PHP >= 8.2
*   Composer
*   Node.js & npm
*   A database (e.g., MySQL)

### Setup

1.  **Install PHP dependencies:**
    ```bash
    composer install
    ```

2.  **Install frontend dependencies:**
    ```bash
    npm install
    ```

3.  **Set up your environment:**
    *   Copy the `.env.example` file to `.env`:
        ```bash
        copy .env.example .env
        ```
    *   Generate an application key:
        ```bash
        php artisan key:generate
        ```
    *   Configure your database credentials in the `.env` file.

4.  **Run database migrations and seeders:**
    ```bash
    php artisan migrate --seed
    ```

### Development

To run the development server, which includes the PHP server, queue listener, and Vite for frontend assets:

```bash
composer run dev
```

This will start:
*   The Laravel development server on `http://127.0.0.1:8000`
*   The queue worker
*   The Vite development server for hot-reloading frontend assets

### Testing

To run the project's test suite:

```bash
composer test
```

## Development Conventions

*   **Routing:** Routes are defined in `routes/web.php`. Authenticated routes are grouped under the `auth` middleware.
*   **Controllers:** Controllers are located in `app/Http/Controllers`. The project follows the standard Laravel controller pattern.
*   **Models:** Eloquent models are in the `app/Models` directory.
*   **Views:** Blade templates are located in `resources/views`. The project uses a layout file (`layouts/app.blade.php`).
*   **Frontend:** Frontend assets are managed with Vite and are located in the `resources/js` and `resources/css` directories. The project uses Tailwind CSS.
