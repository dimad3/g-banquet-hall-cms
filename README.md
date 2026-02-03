# Laravel Project

## Overview
This is a Laravel-based web application with an admin panel to manage menus, galleries, sliders, translations, and users. The public-facing site includes banquet pricing, galleries, contacts, and authentication features.

## Requirements
- PHP 8.0 or higher
- Composer
- Laravel 10
- MySQL or another supported database
- Node.js & npm (for frontend assets, if applicable)

## Installation

1. **Clone the repository:**
   ```sh
   git clone https://github.com/your-repo.git
   cd your-repo
   ```

2. **Install dependencies:**
   ```sh
   composer install
   npm install
   ```

3. **Copy and configure environment variables:**
   ```sh
   cp .env.example .env
   php artisan key:generate
   ```
   - Set up database credentials in the `.env` file.

4. **Run migrations and seed the database (if applicable):**
   ```sh
   php artisan migrate --seed
   ```

5. **Serve the application:**
   ```sh
   php artisan serve
   ```
   The application should now be available at `http://127.0.0.1:8000/`.

## Additional Commands
- Run unit tests: `php artisan test`
- Clear cache: `php artisan cache:clear`
- View application logs: `tail -f storage/logs/laravel.log`

## License
This project is open-source and available under the [MIT License](LICENSE).

