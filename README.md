# Library Management System

A Laravel-based web application for managing library books, members, borrowing transactions, returns, overdue items, fines, and book requests.

## Features

- Role-based authentication for administrators and members
- Book catalog management with quantity and availability tracking
- Member registration and account management
- Book issue and return workflows
- Borrowing limits and availability validation
- Overdue transaction detection
- Fine calculation and payment tracking
- Member blocking based on outstanding fines
- Book search by title, author, ISBN, or category
- Member book requests for unavailable titles
- Admin dashboards for books, members, transactions, fines, and requests

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.1+, Laravel 10 |
| Database | MySQL or MariaDB |
| Templates | Laravel Blade |
| Frontend tooling | Vite, Axios, JavaScript, CSS |
| Dependency management | Composer, npm |

## Project Structure

```text
app/
├── Console/Commands/       # Artisan commands, including overdue checks
├── Http/Controllers/       # Authentication, admin, and member controllers
└── Models/                 # Eloquent models

database/
├── migrations/             # Database schema
└── seeders/                # Demo users and book data

resources/
├── css/                    # Application styles
├── js/                     # Frontend JavaScript
└── views/                  # Blade templates for auth, admin, and member areas

routes/web.php              # Web routes and role-protected application flows
config/library.php          # Library rules and defaults
public/                     # Public entry point and built assets
```

## Requirements

- PHP 8.1 or newer with the extensions required by Laravel
- Composer
- MySQL or MariaDB
- Node.js and npm for frontend asset development/builds

## Installation

1. Clone the repository and enter the project directory:

   ```bash
   git clone https://github.com/oma452/library-management-system.git
   cd library-management-system
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file and generate the application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp`.

4. Create a MySQL/MariaDB database, then update the `DB_*` values in `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=library_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Run migrations and seed the demonstration data:

   ```bash
   php artisan migrate --seed
   ```

6. Install frontend dependencies and build the assets:

   ```bash
   npm install
   npm run build
   ```

7. Start the local development server:

   ```bash
   php artisan serve
   ```

   Open `http://localhost:8000` in a browser.

## Configuration

Library rules can be configured through `.env` and are read by `config/library.php`:

| Variable | Default | Purpose |
| --- | ---: | --- |
| `LIBRARY_MAX_BOOKS_PER_MEMBER` | `5` | Maximum active books per member |
| `LIBRARY_LOAN_PERIOD_DAYS` | `14` | Default loan period |
| `LIBRARY_FINE_PER_DAY` | `1.00` | Fine charged per overdue day |
| `LIBRARY_MAX_FINE_BEFORE_BLOCK` | `50.00` | Fine threshold for borrowing restrictions |

Do not commit `.env`; use `.env.example` as the configuration template.

## Demo Accounts

The database seeders create demonstration accounts using the password `password`:

| Role | Email |
| --- | --- |
| Administrator | `admin@library.com` |
| Member | `john@example.com` |

Change or remove seeded credentials before using the application outside a local demonstration environment.

## Common Commands

```bash
# Run the application
php artisan serve

# Check and update overdue transactions
php artisan library:check-overdue

# Run the Laravel scheduler locally, if scheduled tasks are configured
php artisan schedule:work

# Rebuild frontend assets during development
npm run dev
```

## Documentation

Additional project documentation is available in the repository:

- [`QUICK_START.md`](QUICK_START.md) — quick setup and first-use guidance
- [`INSTALLATION.md`](INSTALLATION.md) — detailed installation and troubleshooting
- [`PROJECT_SUMMARY.md`](PROJECT_SUMMARY.md) — project overview and structure
- [`REQUIREMENTS.md`](REQUIREMENTS.md) — requirements and implementation notes
- [`COMPLETE_GUIDE.md`](COMPLETE_GUIDE.md) — extended reference guide
- [`TEST_REPORT.md`](TEST_REPORT.md) — existing test report
- [`INDEX.md`](INDEX.md) — documentation index

## Application Routes

The application uses Laravel web routes rather than a separate public API. Route groups are organized by access level:

- Public authentication: `/login`, `/register`
- Administrator area: `/admin/...`
- Member area: `/member/...`
- Authenticated dashboard redirect: `/dashboard`

See [`routes/web.php`](routes/web.php) for the complete route definitions.

## Screenshots

No screenshots are currently included in the repository.

## Future Improvements

Potential improvements include adding automated CI checks, expanding automated test coverage, and adding maintained application screenshots or deployment documentation.

## License

This project is licensed under the [MIT License](LICENSE).

## Author

Maintained by [oma452](https://github.com/oma452).
