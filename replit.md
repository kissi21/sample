# Database Technology College (DBTC) - Admission System

## Overview
This is a PHP-based web application for Database Technology College's student admission and enrollment system. The system allows prospective students to apply online and administrators to manage applications.

## Project Architecture
- **Backend**: PHP 8.2 with SQLite database (PDO)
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
- Application approve/reject/delete functionality

## File Structure
```
├── index.php             - Main homepage and navigation
├── admission.php         - Admission application form section
├── enrollment.html       - Printable enrollment form
├── config.php            - Database configuration and schema setup
├── login.php             - Admin authentication
├── logout.php            - Session termination
├── save_application.php  - Handle form submissions
├── fetch_applications.php - Legacy debug endpoint
├── backend/
│   ├── fetch_applications.php  - Get all applications (JSON API)
│   ├── get_application.php     - Get single application details (JSON API)
│   ├── update_status.php       - Update application status (JSON API)
│   └── delete_application.php  - Delete application (JSON API)
├── uploads/              - Directory for uploaded documents
├── database.db           - SQLite database file
└── replit.md             - Project documentation
```

## Database Schema
### Tables:
1. **applications** - Stores student application data
   - Personal information (name, birthdate, sex, age)
   - Educational background (last school, grade level, strand)
   - Address details (region, province, city, barangay, address)
   - Parent/Guardian information (names and contacts)
   - Document uploads (stored as comma-separated paths)
   - Application status (pending/approved/rejected)
   - Timestamps

2. **admin** - Administrator accounts
   - username, password (hashed), fullname

## Default Admin Credentials
- Username: `admin`
- Password: `admin123`

## Backend API Endpoints
| Endpoint | Method | Description |
|----------|--------|-------------|
| `/backend/fetch_applications.php` | GET | Returns all applications as JSON |
| `/backend/get_application.php?id=N` | GET | Returns full details of application N |
| `/backend/update_status.php` | POST | Updates application status (id, status) |
| `/backend/delete_application.php` | POST | Deletes application (id) |
| `/save_application.php` | POST | Saves new application from form |
| `/login.php` | POST | Admin authentication |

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
- Created backend API endpoints for CRUD operations
- Updated admin panel to fetch applications from database
- Fixed document display and viewing functionality
- Added application approve/reject/delete with database updates
- Created .gitignore for database and uploads
- Set up workflow for PHP development server
- Configured deployment for autoscale

## Development Notes
- The application uses PHP's built-in server for development
- Database is automatically created on first run with default admin
- File uploads are stored in the `uploads/` directory
- Session management for admin authentication
- All backend endpoints return JSON responses
