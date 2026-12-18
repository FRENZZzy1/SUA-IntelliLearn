# SUA IntelliLearn

**SUA IntelliLearn** is a web-based Electronic Learning Management System (LMS) developed for **Saint Uriel Academy of Taguig City**. It supports day-to-day academic activities for administrators, teachers, and students, with intelligent tools that assist with academic monitoring and learning management.

## Main Features

### Administrator
- Manage user accounts and role-based access.
- Manage school years, sections, subjects, and class offerings.
- Publish announcements and manage academic settings.
- View dashboards, reports, and academic analytics.
- Manage teacher evaluation rounds and review evaluation results.

### Teacher
- Manage assigned classes and view class overviews.
- Record attendance and manage student grades.
- Create and manage quizzes, including AI-assisted quiz generation based on teacher-provided learning materials.
- Review student performance and identify students who may need academic support.
- Use teacher-focused AI assistance and academic insights.

### Student
- Access class learning materials and course pages.
- Take available quizzes and view grades.
- Check attendance, announcements, and the academic calendar.
- Participate in teacher evaluations when an evaluation round is available.

### Intelligent Assistance
- Uriel AI provides academic assistance within the system.
- Academic performance monitoring helps teachers identify students who may be at risk.
- AI-assisted quiz generation is intended to use the learning materials supplied by the teacher.

> AI-generated insights are intended to support educators and administrators. They should be reviewed by authorized school personnel and should not replace professional judgment.

## Technology Stack

- **Backend:** PHP
- **Frontend:** HTML, CSS, JavaScript
- **Database:** MySQL / MariaDB
- **Local development environment:** XAMPP (Apache and MySQL)
- **Dependency management:** Composer

### Composer Dependencies

The project declares the following Composer packages:

- `phpmailer/phpmailer` — email delivery
- `phpoffice/phpspreadsheet` — spreadsheet import/export
- `smalot/pdfparser` — PDF text extraction

## Requirements

For local development, prepare:

- Windows, macOS, or Linux
- XAMPP or an equivalent PHP + Apache + MySQL/MariaDB environment
- PHP **8.2 or a compatible version** (the project has been developed/tested in a PHP 8.2 XAMPP environment)
- Composer
- A MySQL/MariaDB database and the project's database schema

Enable the PHP extensions required by the installed Composer packages and application, including `mysqli`, `pdo_mysql`, `fileinfo`, and `zip` where applicable.

## Local Installation (XAMPP)

1. **Clone the repository** into your XAMPP `htdocs` directory:

   ```bash
   cd C:\\xampp\\htdocs
   git clone https://github.com/FRENZZzy1/SUA-IntelliLearn.git
   cd SUA-IntelliLearn
   ```

   If you already have the project locally, open its folder instead.

2. **Install PHP dependencies:**

   ```bash
   composer install
   ```

3. **Prepare the database.**

   Create a MySQL/MariaDB database using phpMyAdmin or the MySQL command line. Import the database schema and any required seed data supplied separately by the project maintainers.

   **Important:** The current GitHub repository does not contain a complete database export. The `migration_school_year_archive.sql` file is only a small optional migration; it is not a complete database schema and cannot initialize the system by itself. Obtain the correct database backup/schema from the project maintainers before proceeding.

4. **Configure the database connection.**

   Open `config/config.php` and configure the local database host, database name, username, and password for your environment. Keep local credentials private. Do not commit real passwords, API keys, mail credentials, or other secrets to Git.

5. **Configure optional integrations.**

   Set up email delivery and AI-provider credentials using the configuration expected by the project. Keep all credentials in local/private configuration and follow the deployment provider's environment-variable or secret-management process. Do not copy production credentials into a local development environment.

6. **Start the services.**

   Open the XAMPP Control Panel and start **Apache** and **MySQL**.

7. **Open the application.**

   Visit:

   ```text
   http://localhost/SUA-IntelliLearn/
   ```

   The root `index.php` redirects to the public login page.

## Database Migration Note

The repository includes `migration_school_year_archive.sql`, which adds school-year archiving fields to an existing `schoolyears` table. It is not a replacement for the full database. Apply it only when your database needs that migration and after taking a backup.

## Project Structure

```text
SUA-IntelliLearn/
├── config/          # Application configuration and account setup helpers
├── includes/        # Shared PHP logic, headers, sidebars, and integrations
├── public/
│   ├── admin/       # Administrator pages and functions
│   ├── teacher/     # Teacher pages and functions
│   ├── student/     # Student pages and functions
│   └── ...          # Shared public assets and pages
├── composer.json    # PHP dependencies
├── index.php        # Redirects to the login page
└── migration_school_year_archive.sql
```

## Security and Data Handling

- Never commit database passwords, API keys, SMTP credentials, or production configuration.
- Use test accounts and non-production data during local development.
- Restrict access to administrator and school records to authorized users.
- Back up the database before applying migrations or making structural changes.
- Do not publish student records, personal information, or database exports in public repositories.

## Development Notes

- Make changes on a feature or documentation branch rather than directly on `main`.
- Test changes using a local database before deploying them to the live system.
- Keep database schema changes and migration instructions documented alongside the relevant code.
- Confirm that email and AI integrations are configured before testing features that depend on them.

## Project Information

- **Project:** SUA IntelliLearn
- **Client:** Saint Uriel Academy of Taguig City
- **Project type:** Electronic Learning Management System with Intelligent Teacher Assistance
- **Repository:** https://github.com/FRENZZzy1/SUA-IntelliLearn

---

For setup assistance, database schema access, or deployment configuration, coordinate with the project maintainers.
