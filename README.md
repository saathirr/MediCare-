# MediCare Plus - Web Application

An interactive, database-driven web application developed for "MediCare Plus", a private healthcare provider in Sri Lanka.
This system serves Administrators, Doctors, and Patients and features premium glassmorphic UI aesthetics.

## Features
- **User Roles:** Admin, Doctor, and Patient access.
- **Doctor Profiles & Service Listings:** Search and filter by specialization and location.
- **Appointment Booking:** Patients can search and book appointments online.
- **Medical Reports Access:** Secure portal to download/view uploaded reports.
- **Messaging System:** Secure messaging between doctors and registered patients.
- **Feedback System:** Rating and reviews for doctors.
- **Payment Mockup:** A visual online payment interface.
- **Modern UI:** Premium modern design using vanilla CSS glassmorphism effects, variables, and responsive grids.

## Installation & Setup

1. **System Requirements:**
   - XAMPP/WAMP/MAMP (PHP 8+ & MySQL/MariaDB)

2. **Database Configuration:**
   - Access `phpMyAdmin` (typically at `http://localhost/phpmyadmin`).
   - Import the included `database.sql` script into the server, which automatically creates the `medicare_plus` database and populates it with sample Sri Lankan data.
   - Database credentials can be configured in `includes/db.php`. Ensure your local setup has username `root` and an empty password (default for XAMPP).

3. **Running the Application:**
   - Place this project directory (`New folder`) inside your `htdocs` folder (or equivalent web root).
   - Access it via your browser: `http://localhost/New folder/`

## Default Test Accounts (Passwords are all: `password`)
- Admin: `admin@medicare.lk`
- Doctor: `doctor1@medicare.lk`
- Patient: `kamal@gmail.com`

## Directory Structure
- `/assets`: CSS and JS files for frontend behaviors.
- `/includes`: Shared elements (DB connection, header, footer, authentication middleware).
- `/admin`: Administrator views (system reports, doctor/service management).
- `/doctor`: Doctor portal.
- `/patient`: Patient dashboard and functions.
- `/uploads`: Directory for uploaded medical reports and profile images.
