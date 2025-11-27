# Database Technology College (DBTC) - Admission System

## Overview
This is a PHP-based web application for Database Technology College's student admission and enrollment system. The system allows prospective students to apply online and administrators to manage applications.

## Project Architecture
- **Backend**: PHP 8.2 with SQLite database
- **Frontend**: HTML, CSS, JavaScript (embedded in PHP files)
- **Database**: SQLite (database.db)
- **Server**: PHP Built-in development server on port 5000

## Key Features
- Public-facing admission/enrollment forms
- Application status checking
- Admin dashboard for managing applications
- Multiple enrollment tracks (TVL, GAS, HUMSS, ABM)
- Document upload functionality
- Student application tracking

## File Structure
- `index.php` - Main homepage and navigation
- `admission.php` - Admission application form section
- `enrollment.html` - Printable enrollment form
- `config.php` - Database configuration and setup
- `login.php` - Admin authentication
- `logout.php` - Session termination
- `save_application.php` - Handle form submissions
- `fetch_applications.php` - Retrieve applications (debug mode)
- `database.db` - SQLite database file
- `uploads/` - Directory for uploaded documents

## Database Schema
### Tables:
1. **applications** - Stores student application data
   - Personal information
   - Educational background
   - Address details
   - Parent/Guardian information
   - Chosen strand
   - Document uploads
   - Application status (pending/approved/rejected)

2. **admin** - Administrator accounts
   - username, password (hashed), fullname

## Default Admin Credentials
- Username: `admin`
- Password: `admin123`

## Setup & Configuration
The application is configured to run on Replit with:
- Port 5000 (frontend)
- Host: 0.0.0.0 (to work with Replit proxy)
- SQLite database (no external database required)

## Recent Changes (Nov 27, 2025)
- Converted from MySQL to SQLite for Replit compatibility
- Updated all database queries to use PDO instead of mysqli
- Configured PHP server on port 5000
- Created database schema automatically via config.php
- Added .gitignore for database and uploads
- Set up workflow for PHP development server

## Development Notes
- The application uses PHP's built-in server for development
- Database is automatically created on first run
- File uploads are stored in the `uploads/` directory
- Session management for admin authentication
