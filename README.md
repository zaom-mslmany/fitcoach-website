FITCOACH – Fitness Coach Website

A dynamic fitness coaching website built with Laravel, featuring a public-facing website and a secure admin dashboard for managing training programs and workout videos.

Project Overview

FITCOACH provides visitors with information about the fitness coach, available training programs, and workout videos. It also includes an admin dashboard that allows the website owner to manage website content without editing code.

Features

Public Website

- Responsive homepage design.
- Coach introduction and profile section.
- Dynamic training programs.
- Individual program details pages.
- Workout videos section.
- Contact section with WhatsApp integration.
- Dark and light mode support.

Admin Dashboard

- Secure admin login and logout.
- Protected dashboard access.
- Create, view, edit, and delete training programs.
- Manage workout videos.
- Change admin password.
- Dark and light mode settings.

Technologies Used

- PHP
- Laravel
- MySQL / SQLite
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- Git & GitHub

Installation

1. Clone the repository:
   
   git clone https://github.com/zaom-mslmany/fitcoach-website.git

2. Navigate to the project directory:
   
   cd fitcoach-website

3. Install PHP dependencies:
   
   composer install

4. Install frontend dependencies:
   
   npm install

5. Create your environment file:
   
   cp .env.example .env
   
   On Windows PowerShell, use:
   
   Copy-Item .env.example .env

6. Generate the application key:
   
   php artisan key:generate

7. Configure your database and admin credentials in ".env".

8. Run database migrations and seed the admin account:
   
   php artisan migrate --seed

9. Build frontend assets:
   
   npm run build

10. Start the development server:

php artisan serve

Admin Account Setup

Set the following variables in your local ".env" file before running the database seeder:

ADMIN_EMAIL=your-email@example.com
ADMIN_PASSWORD=your-secure-password

The admin account is created through the database seeder.

Author

Moaz Elmslmany

GitHub: "zaom-mslmany" (https://github.com/zaom-mslmany)

---

FITCOACH – A Laravel-based fitness coaching website.


Screenshots

Home Page

![Home Page](screenshots/home_page.jpeg)

Training Programs

![Training Programs](screenshots/training_programs.jpeg)

Admin Dashboard

![Admin Dashboard](screenshots/dashboard_view.jpeg)

Programs Management

![Programs Management](screenshots/program_management.jpeg)

Settings Page

![Settings Page](screenshots/settings_page.jpeg)

Contact Section

![Contact Section](screenshots/contact-footer.jpeg)