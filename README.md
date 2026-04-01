# CampusBloom (Web Technologies 2 Final Project)

A student hub + soft habit tracker with a virtual garden.

## What’s inside
- PHP + MySQL (XAMPP friendly)
- Login/Register with roles (student/admin)
- Announcements + Resources upload/download (admin)
- Daily check-in (sleep/study/water/activity/mood/energy)
- Plant stages + friendly feedback
- History page (last 30 days)

## Folder structure
- `/auth` login/register/logout
- `/admin` admin pages (post announcements, upload resources, manage users)
- `/includes` config, db connection, guards, plant logic, header/footer
- `/assets` CSS/JS
- `/database/schema.sql` database schema
- `/uploads` uploaded resource files (created automatically)

## How to run (XAMPP)
1. Install XAMPP and start **Apache** + **MySQL**.
2. Copy the folder `campusbloom` into:
   `xampp/htdocs/`
3. Create the database:
   - Open `http://localhost/phpmyadmin`
   - Go to **Import**
   - Import: `database/schema.sql`
4. Open the website:
   `http://localhost/campusbloom/index.php`

## Admin account (demo)
1. Register a normal account first.
2. In phpMyAdmin, open `users` table and set your account role to `admin`.
   - Or: log in as admin once you have one and use **Admin > Manage Users** to switch roles.

## Notes for presentation
- Mention tables: `users`, `daily_checkins`, `announcements`, `resources`, `messages`
- Explain plant logic: score → stage → visual state + message (in `/includes/plant.php`)
