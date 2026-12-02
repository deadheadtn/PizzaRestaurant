# PizzaRestaurant

Restaurant website and order management platform built with HTML5, CSS, JavaScript, PHP, and MySQL.

![PizzaRestaurant screenshot](screen.png)

## Features

- Public storefront with menu browsing, product ratings, and customer feedback
- Account registration with CAPTCHA verification and email activation
- Admin dashboard (`admin/`) for managing products, orders, promotions, users, and customer claims

## Local Setup

1. **Import the database schema** into MySQL:
   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS projet;"
   mysql -u root -p projet < projet.sql
   ```

2. **Configure environment variables**:
   ```bash
   cp .env.example .env
   ```
   Edit `.env` with your local `DB_*`, `SMTP_*`, and `APP_URL` values.

3. **Serve locally** with PHP's built-in server or Apache/Nginx:
   ```bash
   php -S localhost:8080
   ```

## Notes

- This is an archived university project originally written for PHP 7; database and mail credentials have been externalized to `.env` / environment variables via [includes/env.php](includes/env.php).

## License

[MIT](LICENSE)
