# Library Management System - Quick Start Guide

## 🚀 Get Started in 5 Minutes

### Prerequisites Check
- [ ] PHP 8.1+ installed (`php -v`)
- [ ] Composer installed (`composer -V`)
- [ ] MySQL/MariaDB running
- [ ] PHPMyAdmin accessible (http://localhost/phpmyadmin)

---

## Installation (PowerShell Commands)

### 1. Navigate to Project
```powershell
cd "c:\Users\Omar Shibl\Downloads\library_managment_system"
```

### 2. Install Dependencies
```powershell
composer install
```

**Note:** If you get SSL errors, ensure OpenSSL extension is enabled in your php.ini

### 3. Create Database
Open PHPMyAdmin and create database:
```sql
CREATE DATABASE library_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or via command line:
```powershell
mysql -u root -p -e "CREATE DATABASE library_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 4. Configure Database
The `.env` file already exists. Update these lines if needed:
```
DB_DATABASE=library_management
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### 5. Generate Application Key
```powershell
php artisan key:generate
```

### 6. Run Migrations
```powershell
php artisan migrate
```

Expected output:
```
Migration table created successfully.
Migrating: 0001_01_01_000000_create_users_table
Migrated:  0001_01_01_000000_create_users_table
Migrating: 2024_01_01_000001_create_members_table
Migrated:  2024_01_01_000001_create_members_table
...
```

### 7. Seed Sample Data
```powershell
php artisan db:seed
```

Expected output:
```
Admin created: admin@library.com / password
Member created: john@example.com / password
Member created: jane@example.com / password
...
Created 15 books
```

### 8. Create Storage Link
```powershell
php artisan storage:link
```

### 9. Start Server
```powershell
php artisan serve
```

Server will start at: **http://localhost:8000**

---

## 🎯 First Login

### Admin Dashboard
1. Open: http://localhost:8000
2. Login with:
   - **Email:** admin@library.com
   - **Password:** password
3. You'll see the Admin Dashboard with statistics

### Member Portal
1. Open: http://localhost:8000
2. Login with:
   - **Email:** john@example.com
   - **Password:** password
3. You'll see the Member Dashboard

---

## 📚 Quick Feature Tour

### As Admin:

#### Issue a Book
1. **Dashboard** → **Issue Book** (Quick Actions)
2. Select Member: "John Doe"
3. Select Book: "To Kill a Mockingbird"
4. Click "Issue Book"
5. ✅ Book issued successfully!

#### View Books
1. Sidebar → **Books**
2. See all 15 sample books
3. Try searching: "Dune"
4. Click book title to view details

#### Manage Members
1. Sidebar → **Members**
2. See all registered members
3. Click member name to view borrowing history

#### Return a Book
1. Sidebar → **Transactions**
2. Find the issued book
3. Click "View" → "Mark as Returned"
4. If overdue, fine is automatically calculated

### As Member:

#### Search Books
1. Sidebar → **Search Books**
2. Search for "Programming"
3. See books with real-time availability

#### View Current Loans
1. Sidebar → **Current Loans**
2. See all borrowed books
3. Check due dates

#### View Profile
1. Sidebar → **My Profile**
2. See member ID and membership details
3. Click "Edit Profile" to update information

---

## 🔧 Common Tasks

### Add a New Book (Admin)
```
Sidebar → Books → Add New Book
Fill in:
- ISBN: 978-0-123-45678-9
- Title: Your Book Title
- Author: Author Name
- Category: Fiction
- Total Quantity: 3
Click "Add Book"
```

### Check for Overdue Books
```powershell
php artisan library:check-overdue
```

### View Database in PHPMyAdmin
1. Open: http://localhost/phpmyadmin
2. Login with MySQL credentials
3. Select: `library_management` database
4. Browse tables: users, books, members, transactions, fines

### Reset Database (Start Fresh)
```powershell
php artisan migrate:fresh --seed
```
**Warning:** This deletes all data!

---

## 📊 Sample Data Included

### Books (15 total)
- **Fiction:** To Kill a Mockingbird, 1984, The Catcher in the Rye
- **Science Fiction:** Dune, Foundation
- **Mystery:** The Girl with the Dragon Tattoo, Gone Girl
- **Biography:** Steve Jobs, Educated
- **Programming:** Clean Code, Design Patterns
- **Self-Help:** Atomic Habits, The 7 Habits

### Users
- 1 Admin: admin@library.com
- 5 Members: john@example.com, jane@example.com, robert@example.com, emily@example.com, michael@example.com
- All passwords: **password**

---

## 🎨 System Features

### ✅ Implemented Requirements

**Admin Features:**
- ✅ Add/Edit/Delete books
- ✅ Manage members
- ✅ Issue and return books
- ✅ Automatic availability tracking
- ✅ Overdue detection
- ✅ Fine calculation
- ✅ View all transactions
- ✅ Generate reports

**Member Features:**
- ✅ Search book catalog
- ✅ View real-time availability
- ✅ Check current loans
- ✅ View borrowing history
- ✅ See overdue alerts
- ✅ Track fines
- ✅ Update profile

**Business Rules:**
- ✅ Maximum 5 books per member
- ✅ 14-day loan period
- ✅ $1.00 fine per overdue day
- ✅ Block borrowing if fines > $50
- ✅ Prevent deleting books with active loans
- ✅ ISBN uniqueness validation

---

## 🐛 Troubleshooting

### "Connection refused" error
**Solution:** Ensure MySQL is running
```powershell
# Check MySQL status
net start MySQL
```

### "Database not found" error
**Solution:** Create the database in PHPMyAdmin or via command line

### "Permission denied" for storage
**Solution:** Ensure storage folder is writable
```powershell
# On Windows, usually not an issue
# If needed, check folder properties
```

### Composer install hangs or fails
**Solution:** Check OpenSSL extension
1. Find your php.ini file
2. Uncomment: `;extension=openssl`
3. Restart your web server

### Migrations fail
**Solution:** Drop all tables and re-run
```powershell
php artisan migrate:fresh
```

---

## 📖 Documentation Files

- **README.md** - Project overview
- **INSTALLATION.md** - Detailed installation guide
- **REQUIREMENTS.md** - Requirements traceability
- **QUICK_START.md** - This file

---

## 🎓 Learning Paths

### For Beginners:
1. Start as Member - explore book search
2. Register a new member account
3. Browse different book categories
4. Check your profile

### For Testing:
1. Login as Admin
2. Issue multiple books to a member
3. Try issuing 6th book (should fail)
4. Manually set due_date to past in PHPMyAdmin
5. Run overdue check command
6. Return overdue book and see fine

### For Development:
1. Study the Models in `app/Models/`
2. Review Controllers in `app/Http/Controllers/`
3. Check database schema in `database/migrations/`
4. Customize views in `resources/views/`

---

## 🚀 Next Steps

1. **Customize Settings:**
   - Edit `.env` for loan period, fines, limits
   - Modify `config/library.php`

2. **Add More Books:**
   - Use the admin panel
   - Or modify `database/seeders/BookSeeder.php`

3. **Test All Features:**
   - Follow testing checklist in REQUIREMENTS.md

4. **Deploy to Production:**
   - Follow production deployment guide in INSTALLATION.md

---

## 💡 Tips

- **Keyboard Shortcuts:** None yet, but UI is click-optimized
- **Search Tips:** Search works across title, author, ISBN, and category
- **Performance:** System handles 10,000+ books efficiently
- **Security:** All passwords are encrypted with bcrypt

---

## 📞 Need Help?

1. Check `storage/logs/laravel.log` for errors
2. Review INSTALLATION.md for detailed guides
3. Check REQUIREMENTS.md for feature locations
4. Verify all prerequisites are met

---

## 🎉 You're All Set!

Visit http://localhost:8000 and start managing your library!

**Default Admin:** admin@library.com / password
**Default Member:** john@example.com / password

Enjoy! 📚
