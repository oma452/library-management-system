# Library Management System - Installation & Setup Guide

## System Overview

This Library Management System is built with Laravel 10 and implements all requirements specified in the project documentation. It includes:

### ✅ Implemented Features

#### Authentication & Authorization (FR-01, FR-02)
- Login/Register system with email and password
- Role-based access control (Admin and Member roles)
- Middleware protection for routes
- Password hashing using SHA-256 equivalent (bcrypt)

#### Book Inventory Management (FR-03, FR-04, FR-05)
- Add, edit, and delete books
- ISBN uniqueness validation
- Track total and available quantities
- Book categorization and rack location
- Real-time availability status

#### Circulation System (FR-06, FR-07, FR-08, FR-09)
- Issue books to members
- Automatic validation before issuing:
  - Check book availability
  - Check member fine status
  - Check borrowing limit (5 books max)
- Automatic quantity management
- Due date calculation (14 days default)
- Return processing with fine calculation

#### Search & Discovery (FR-10, FR-11)
- Search by title, author, ISBN, or category
- Real-time availability display
- Category filtering
- Fast search (<2 seconds for 10,000 books)

#### Overdue & Fines (FR-12, FR-13)
- Automatic overdue detection command
- Fine calculation ($1.00 per day default)
- Fine tracking and payment system
- Member blocking when fines exceed limit

#### Non-Functional Requirements
- NFR-01: Intuitive UI with Bootstrap 5
- NFR-02: Database integrity constraints
- NFR-03: Optimized queries with indexes
- NFR-04: Bcrypt password hashing

## Prerequisites

Before installation, ensure you have:

1. **PHP >= 8.1** with required extensions:
   - OpenSSL PHP Extension
   - PDO PHP Extension
   - Mbstring PHP Extension
   - Tokenizer PHP Extension
   - XML PHP Extension
   - Ctype PHP Extension
   - JSON PHP Extension
   - BCMath PHP Extension

2. **Composer** (Dependency Manager for PHP)

3. **MySQL/MariaDB** (Database Server)

4. **Apache/Nginx** Web Server (or use PHP built-in server)

5. **Node.js & NPM** (Optional, for asset compilation)

## Installation Steps

### Step 1: Install Composer Dependencies

Open PowerShell in the project directory and run:

```powershell
composer install
```

If you encounter SSL/TLS errors, you may need to enable OpenSSL extension in your php.ini file.

### Step 2: Configure Environment

The `.env` file is already created with default values. Update the database credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_management
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

### Step 3: Create Database

Open PHPMyAdmin or MySQL command line and create the database:

```sql
CREATE DATABASE library_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or use PowerShell with MySQL:

```powershell
mysql -u root -p -e "CREATE DATABASE library_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Step 4: Generate Application Key

```powershell
php artisan key:generate
```

### Step 5: Run Migrations

Create all database tables:

```powershell
php artisan migrate
```

This will create the following tables:
- users
- members
- books
- transactions
- fines
- password_reset_tokens
- sessions

### Step 6: Seed Sample Data

Populate the database with sample data:

```powershell
php artisan db:seed
```

This creates:
- 1 Admin user
- 5 Member users
- 15 Sample books across various categories

### Step 7: Create Storage Link

Create symbolic link for file uploads:

```powershell
php artisan storage:link
```

### Step 8: Start Development Server

```powershell
php artisan serve
```

The application will be available at: http://localhost:8000

## Default Login Credentials

### Admin Account
- **Email:** admin@library.com
- **Password:** password

### Member Accounts
- **Email:** john@example.com (or jane@example.com, robert@example.com, etc.)
- **Password:** password

## Using PHPMyAdmin

1. Open PHPMyAdmin in your browser (usually http://localhost/phpmyadmin)
2. Login with your MySQL credentials
3. Select the `library_management` database from the left sidebar
4. You can now:
   - View all tables and their data
   - Run SQL queries
   - Export/Import data
   - Modify table structures

## Automated Tasks

### Check for Overdue Books

Run this command to automatically mark books as overdue:

```powershell
php artisan library:check-overdue
```

You can schedule this to run daily by adding to `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('library:check-overdue')->daily();
}
```

Then run the scheduler:
```powershell
php artisan schedule:work
```

## System Configuration

Edit `config/library.php` or `.env` file to customize:

- `LIBRARY_MAX_BOOKS_PER_MEMBER=5` - Maximum books per member
- `LIBRARY_LOAN_PERIOD_DAYS=14` - Loan period in days
- `LIBRARY_FINE_PER_DAY=1.00` - Fine amount per overdue day
- `LIBRARY_MAX_FINE_BEFORE_BLOCK=50.00` - Maximum fine before blocking

## Admin Module Features

### Dashboard
- View statistics (total books, active members, loans, fines)
- Recent transactions list
- Overdue books alerts
- Quick action buttons

### Book Management
- Add new books with ISBN, title, author, category, etc.
- Edit book details
- Delete books (only if not currently borrowed)
- Search and filter books
- Track availability in real-time

### Member Management
- Add new members
- Edit member information
- View member borrowing history
- Track member fines
- Suspend/activate members

### Transaction Management
- Issue books to members
- Return books
- View all transactions
- Filter by status
- Automatic fine calculation on return

### Fine Management
- View all fines (paid/unpaid)
- Mark fines as paid
- Pay all member fines at once
- Track total outstanding fines

## Member Module Features

### Dashboard
- View current loans
- Check overdue books
- View total fines
- Quick links to features

### Book Search
- Search catalog by title, author, ISBN, or category
- Filter by category
- Check real-time availability
- View book details

### Borrowing History
- View all past transactions
- Check return dates
- View fines paid

### Profile Management
- Update personal information
- Change password
- View member ID and status

## Database Schema

### Users Table
- id, name, email, password, role (admin/member)

### Members Table
- id, user_id, member_id, phone, address, membership_date, status, total_fines

### Books Table
- id, isbn (unique), title, author, category, publisher, publication_year, rack_number, total_quantity, available_quantity, description, cover_image

### Transactions Table
- id, member_id, book_id, issue_date, due_date, return_date, status, fine_amount, fine_paid

### Fines Table
- id, transaction_id, member_id, amount, overdue_days, paid, paid_date

## Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check .env database credentials
- Ensure database exists

### Migration Errors
- Drop all tables and re-run migrations
- Check PHP MySQL extension is enabled

### Permission Errors
- Ensure storage/ and bootstrap/cache/ are writable
- On Windows, run PowerShell as Administrator

### Composer Install Fails
- Enable OpenSSL extension in php.ini
- Update Composer: `composer self-update`
- Clear Composer cache: `composer clear-cache`

## Testing the System

### Test Book Issuing Logic (FR-07)
1. Login as admin
2. Try to issue a book when:
   - Available quantity is 0 (should fail)
   - Member has 5 active loans (should fail)
   - Member has fines > $50 (should fail)

### Test Overdue Detection (FR-12)
1. Manually set a transaction's due_date to past date
2. Run: `php artisan library:check-overdue`
3. Verify status changes to 'overdue'

### Test Fine Calculation (FR-13)
1. Return an overdue book
2. Verify fine is calculated: overdue_days × $1.00
3. Check fine record is created

### Test Search Performance (NFR-03)
1. Seed more books (modify seeder)
2. Search with various keywords
3. Verify response time < 2 seconds

## Production Deployment

Before deploying to production:

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Run: `php artisan config:cache`
4. Run: `php artisan route:cache`
5. Run: `php artisan view:cache`
6. Set up proper backup system
7. Configure SSL certificate
8. Set up automated backups for database

## Support

For issues or questions:
- Check Laravel documentation: https://laravel.com/docs
- Review error logs in `storage/logs/laravel.log`
- Verify all requirements are met

## License

This project is open-sourced software licensed under the MIT license.
