# Hospital Information System - Maharlika General Hospital

A web-based Hospital Information System built with PHP, MySQL, HTML5, CSS3, and JavaScript.

## Features

### Staff Portal
- Dashboard with patient census chart (Chart.js)
- Patient directory with full records
- Medication Administration Record (MAR)
- Ward census management
- Clinical monitoring with real-time vitals
- Quick patient search

### Patient Portal
- Personal health profile
- Bento-box style dashboard
- Activity tracker widget
- Nutrition monitoring
- Billing & payments with dynamic totals
- Current medications list
- Notification system

## Technology Stack
- **Backend**: PHP 7.4+
- **Database**: MySQL (XAMPP)
- **Frontend**: HTML5, CSS3 (Flexbox/Grid), JavaScript
- **Charts**: Chart.js
- **Security**: Prepared statements (mysqli), password hashing, session management

## Installation

### Prerequisites
- XAMPP (Apache + MySQL)
- PHP 7.4 or higher
- Git (for cloning the repository)

### Setup Steps

1. **Clone the Repository**
   ```bash
   git clone https://github.com/YOUR-USERNAME/hospital-information-system.git
   cd hospital-information-system
   ```

2. **Start XAMPP**
   - Start Apache and MySQL services

3. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import `database.sql` file from the project root
   - This creates the `hospital_system` database with sample data

4. **Copy Files to XAMPP**
   - Copy all project files to `C:\xampp\htdocs\` directory
   - The files should be directly in htdocs root (includes/, config/, staff/, patient/, assets/, index.php)

5. **Configure Database Connection**
   - Copy `config/database.example.php` to `config/database.php`
   - Edit `config/database.php` with your credentials (default: localhost, root, no password)

6. **Access the System**
   - Open browser: `http://127.0.0.1/index_hospital.php`
   - Or use: `http://localhost/index_hospital.php` (if localhost resolves correctly)

## Demo Credentials

### Staff Login
- Email: `staff@hospital.com`
- Password: `password`

### Patient Login
- Email: `patient@hospital.com`
- Password: `password`

## Project Structure

```
Hospital Information System/
├── config/
│   └── database.php          # Database configuration
├── includes/
│   ├── Database.php          # Database wrapper with prepared statements
│   └── Auth.php              # Authentication & session management
├── staff/
│   ├── dashboard.php         # Staff dashboard
│   ├── patients.php          # Patient directory
│   ├── medication.php        # Medication administration
│   ├── ward-census.php       # Ward census
│   └── logout.php            # Logout handler
├── patient/
│   ├── dashboard.php         # Patient dashboard
│   ├── billing.php           # Billing & payments
│   ├── feedback.php          # Patient feedback
│   ├── reminders.php         # Daily reminders
│   └── logout.php            # Logout handler
├── assets/
│   ├── css/
│   │   └── style.css         # Main stylesheet
│   └── js/
│       └── main.js           # JavaScript utilities
├── index.php                 # Landing page with role selection
├── database.sql              # Database schema & sample data
├── .gitignore                # Git ignore file
├── LICENSE                   # MIT License
├── CONTRIBUTING.md           # Contribution guidelines
└── CHANGELOG.md              # Version history
```

## Design Features

### Color Palette
- Primary Purple: `#4a1a5c`
- Dark Purple: `#2d0f3d`
- Cream: `#f5f0e8`
- White: `#ffffff`
- Accent: `#7c3a92`

### Layout
- Responsive Flexbox/Grid design
- Bento-box style dashboard cards
- Split-screen role selection
- Dynamic form reveal with JavaScript

## Security Features
- Password hashing with `password_hash()`
- Prepared statements for SQL injection prevention
- Session-based authentication
- Role-based access control
- CSRF protection ready

## Database Schema

### Tables
- `users` - Authentication & user info
- `patients` - Patient records
- `billing` - Billing & payments
- `medications` - Medication records
- `clinical_monitoring` - Vital signs & monitoring

## Future Enhancements
- Appointment scheduling
- Lab results integration
- Prescription management
- Real-time notifications
- Mobile responsive improvements
- Export reports (PDF)

## Contributing

Contributions are welcome! Please read [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Version History

See [CHANGELOG.md](CHANGELOG.md) for version history and updates.

## Notes
- All database operations use prepared statements
- Code is modular with static methods for easy maintenance
- Session management handles role-based access
- Dynamic billing total calculation from database
- **Important**: Never commit `config/database.php` with real credentials
