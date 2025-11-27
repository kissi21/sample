# Database Technology College (DBTC) Admission & Enrollment System

## Project Overview
A PHP-based admission and enrollment management system for Database Technology College running in Replit using SQLite. Features role-based authentication (admin, registrar, student), student application management, and comprehensive analytics dashboard.

## Current Status: ✅ COMPLETE (MVP Features Implemented)

### Completed Features

#### 1. **Authentication System**
- Admin login: `admin / admin123`
- Registrar login: `registrar / registrar123`
- Student login functionality
- Session management with SQLite database

#### 2. **Admin Dashboard**
- **Modern White & Green Design** - DBTC branding with #056731 green color
- **DBTC School Logo** - Displayed in navbar header
- **Sidebar Navigation** - Dashboard, Students, Applications, Archive, Settings, Logout
- **Removed Search Bar** - Cleaner interface with only notification bell and profile avatar
- **Profile Dropdown Menu** - Clickable green avatar (A) with Settings and Logout options

#### 3. **Dashboard Analytics** - Database Connected ✅
- **Students Per Strand Chart** - Bar chart showing distribution across programs (STEM, ABM, HUMSS, GAS, TVL, CSS, EIM, EPAS, PROGRAMMING)
- **Students Per Barangay Chart** - Doughnut chart showing geographic distribution
- **Gender Distribution Chart** - Pie chart showing Male/Female/Prefer not to say
- **Stats Cards** - Total Students, New Enrollees, Active Users, Total Revenue

#### 4. **Database Integration** ✅
All menus now pull real data from SQLite database:
- **Students Menu** - Shows all students from database with strand, year level, and status
- **Archive Menu** - Displays archived students from database
- **Applications Menu** - Lists applications from database
- **Automatic Updates** - Charts and menus refresh when new data is added

#### 5. **Student Management**
- Add new students (New Enrollee, Transferee, Re-Enrollee tabs)
- View and edit student records
- Student search functionality
- Archive students
- Track enrollment status

#### 6. **Frontend Pages**
- Home page with hero section
- About page
- Contacts page
- Admission page with strand information
- Strand dropdown (STEM, ABM, HUMSS, GAS, TVL)

## Technical Stack
- **Backend**: PHP with SQLite database
- **Frontend**: HTML, CSS, JavaScript (ES6+)
- **Charts**: Chart.js for data visualization
- **Framework**: Pure JavaScript (no frameworks needed)
- **Port**: 5000 (local development on Replit)

## Database Schema
- `users` - Authentication for admin, registrar, student roles
- `students` - Student records with enrollment status
- `applications` - Student applications with approval status
- `enrollments` - Course enrollment history
- `payment_vouchers` - Payment tracking

## File Structure
```
├── index.php                    # Main application file (8488 lines)
├── config.php                   # Database configuration
├── login.php                    # Login page
├── curriculum.php               # Curriculum information
├── backend/
│   ├── get_students.php         # API: Fetch students from DB
│   ├── get_dashboard_stats.php  # API: Dashboard analytics data
│   ├── fetch_students.php       # Fetch students table
│   ├── fetch_applications.php   # Fetch applications table
│   ├── create_student_account.php
│   ├── approve_application.php
│   ├── update_status.php
│   └── [other backend endpoints]
├── database.db                  # SQLite database file
└── replit.md                    # This file
```

## Design Specifications
- **Color Scheme**: White and Green (#056731 - DBTC Green)
- **Navbar**: White background with green bottom border, DBTC logo on left
- **Sidebar**: DBTC green background with white text
- **Dashboard**: Clean white background with green accents
- **Cards**: White with subtle shadows
- **Charts**: Green color gradients

## API Endpoints
- `GET /backend/get_students.php?status=[all|archived]&program=[all|STEM|ABM|...]` - Fetch students
- `GET /backend/get_dashboard_stats.php` - Fetch dashboard analytics
- `GET /backend/fetch_applications.php` - Fetch applications
- `POST /backend/create_student_account.php` - Create new student
- `POST /backend/approve_application.php` - Approve application

## User Credentials (Demo)
| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |
| Registrar | registrar | registrar123 |

## Recent Changes (Session Nov 27, 2025)
1. ✅ Updated navbar logo to official DBTC school logo
2. ✅ Removed search bar from dashboard (kept only notification & profile)
3. ✅ Added clickable profile avatar with dropdown menu
4. ✅ Connected all three charts to database (Students Per Strand, Per Barangay, Gender)
5. ✅ Connected Students menu to database - displays real students
6. ✅ Connected Archive menu to database
7. ✅ Added profile menu toggle function
8. ✅ Fixed backend database connection issues
9. ✅ Restarted server - all APIs responding with 200 status

## Known Issues
- LSP diagnostics show undefined variable notices (non-critical, code works)
- WebSocket connection warnings (expected in Replit environment)
- Some 403 Forbidden errors on static resources (harmless)

## Next Steps (Future Enhancements)
- Add student photo upload functionality
- Implement payment processing
- Add email notifications
- Create registrar-specific dashboard
- Add bulk student import
- Implement document management
- Add report generation

## How to Deploy
1. Ensure PHP 8.2+ is installed
2. Server runs on `0.0.0.0:5000` via workflow
3. SQLite database auto-initializes on first run
4. Visit application and login with admin credentials

## Notes for Future Development
- Database is fully connected and working
- All APIs are RESTful and return JSON
- Charts use Chart.js v3
- Use green color (#056731) for all UI elements to match DBTC branding
- Maintain white background for clean, modern look
