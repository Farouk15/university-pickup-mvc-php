# University Pickup System — PHP MVC

A PHP-only MVC frontend project for a university pickup system showing food trucks, restaurants, menus, cart, checkout, admin, login/signup, and developer team pages.

## Run locally

```bash
php -S localhost:8000 -t public
```

Then open `http://localhost:8000`.

## Demo login

- Student: `student@university.edu` / any password
- Admin: `admin@university.edu` / any password

## MVC structure

- `app/models` — data access and cart/session models
- `app/controllers` — page and action logic
- `app/views` — HTML/PHP templates
- `public/index.php` — front controller/router entry
- `data/vendors.json` — mock vendors, menus, and admin data
