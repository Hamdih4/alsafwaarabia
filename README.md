# Alsafwa Arabia — PHP Website

Simple PHP website for Alsafwa Arabia with lightweight web-services.

## Overview
- Traditional PHP site with server-rendered pages in the repository root.
- Lightweight JSON web services under `web-services/` for AJAX clients.
- Static assets: `css/`, `js/`, `html/`, `img/`.

## Requirements
- PHP 8.0+ (development tested with PHP 8.3)
- A web server or the PHP built-in server for local testing

## Running locally (development)
1. From the project root start PHP built-in server:

```bash
php -S 127.0.0.1:8001 -t .
```

2. Open http://127.0.0.1:8001/ in your browser.

## Important paths & endpoints
- Frontend pages: root `.php` files (e.g. `index.php`, `home.php`).
- HTML fragments used by objects: `html/` (menu, articles, right-pan).
- Static assets: `css/main.css`, `js/` and `img/`.
- AJAX/web services: `web-services/` (examples: `who-am-i.php`, `login.php`, `register.php`, `payments.php`, `get-reports.php`).

## Notes & troubleshooting
- The project does not include a database schema or credentials; check `web-services/` scripts for required DB configuration (likely in `web-config.php` or environment).
- If pages return errors, check `error_log` and the PHP server output.
- If a port is busy, change the host:port in the `php -S` command.

## How to help / next steps
- Add a `README`-section describing DB setup and environment variables.
- Add tests or CI linting for PHP and JS.

---
Generated on May 23, 2026.
