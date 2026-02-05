# Patient Record System

A comprehensive web-based patient record management system built with PHP and MySQL. This system enables healthcare providers to efficiently manage patient information, appointments, prescriptions, laboratory tests, visits, and invoicing.

## Features

- **Patient Management**: Register, view, and manage patient profiles with contact information and allergies
- **Appointments**: Schedule and track patient appointments
- **Prescriptions**: Create and manage patient prescriptions
- **Laboratory Tests**: Record and view laboratory test results for patients
- **Visits/Consultations**: Document patient visits and medical consultations
- **Invoicing**: Generate and manage patient invoices
- **Reports**: Generate comprehensive medical reports
- **User Management**: Manage system users and roles
- **Audit Logging**: Track system activities for security and compliance
- **Admin Dashboard**: Administrative controls and monitoring

## Technology Stack

- **Backend**: PHP (MVC Architecture)
- **Database**: MySQL
- **Frontend**: HTML, CSS, JavaScript
- **Architecture**: Custom MVC framework with controller-based routing

## Project Structure

```
patient-record-system/
├── app/
│   ├── config/          # Configuration files
│   ├── controllers/     # Application controllers
│   ├── helpers/         # Helper functions
│   ├── libraries/       # Core framework libraries
│   ├── models/          # Database models
│   └── views/           # View templates
├── public/              # Public-facing files
│   ├── index.php        # Application entry point
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript files
│   ├── img/             # Images
│   └── uploads/         # Uploaded files (labs, documents)
├── patient_record_system.sql  # Database schema
└── README.md            # This file
```

## Installation

### Prerequisites

- PHP 7.4+
- MySQL 5.7+
- Web server (Apache, Nginx, etc.)
- Git

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd patient-record-system
   ```

2. **Set up the database**
   ```bash
   # Create a new MySQL database
   mysql -u root -p -e "CREATE DATABASE patient_record_system;"
   
   # Import the database schema
   mysql -u root -p patient_record_system < patient_record_system.sql
   ```

3. **Configure the application**
   - Edit `app/config/config.php` with your database credentials
   - Set appropriate file permissions for the `public/uploads/` directory

4. **Configure your web server**
   - Point the document root to the `public/` directory
   - Ensure URL rewriting is enabled (for clean URLs)

5. **Access the application**
   - Open your browser and navigate to `http://localhost` (or your configured domain)
   - Log in with your credentials

## Core Components

### Libraries
- **Core.php**: Main application controller and routing logic
- **Database.php**: Database connection and query execution
- **Controller.php**: Base controller class for all controllers

### Helpers
- **session_helper.php**: Session management utilities
- **audit_helper.php**: Audit logging and tracking functions

### Models
- Patient, Appointment, Prescription, Lab, Visit, Invoice, Report, Audit, Allergy

### Controllers
- Admin, Patients, Appointments, Prescriptions, Labs, Visits, Invoices, Reports, Users

## Database Schema

The system uses a relational database structure with the following main tables:
- `patients`: Patient information and demographics
- `appointments`: Appointment scheduling and tracking
- `prescriptions`: Prescription records
- `labs`: Laboratory test records
- `visits`: Patient visit and consultation records
- `invoices`: Billing and invoice management
- `reports`: Medical reports
- `users`: System user accounts
- `allergies`: Patient allergy information
- `audit_logs`: System activity logs

## Usage

### Patient Registration
1. Navigate to the Patients section
2. Click "Register New Patient"
3. Fill in patient information and submit

### Creating an Appointment
1. Go to Appointments
2. Select a patient
3. Choose date, time, and reason
4. Save appointment

### Managing Prescriptions
1. Access the Prescriptions section
2. Search for a patient
3. Add medications with dosage and duration
4. Save prescription

### Recording Lab Results
1. Go to Labs section
2. Select patient and test type
3. Upload results or enter test data
4. Save lab record

### Viewing Reports
1. Navigate to Reports section
2. Select report type and patient
3. Generate and view report
4. Option to print or export

## User Roles

- **Admin**: Full system access, user management, audit logs
- **Healthcare Provider**: Patient management, appointments, prescriptions, labs, visits
- **Staff**: Support functions, data entry, scheduling

## Security Features

- Session-based authentication
- Audit logging of all activities
- User role-based access control
- Secure password handling

## Troubleshooting

### Database Connection Issues
- Verify MySQL credentials in `app/config/config.php`
- Ensure MySQL service is running
- Check database user permissions

### File Upload Issues
- Verify `public/uploads/labs/` directory exists and is writable
- Check PHP file upload limits in `php.ini`

### Page Not Found Errors
- Ensure URL rewriting is enabled on your web server
- Verify `public/index.php` is the entry point

## Contributing

When contributing to this project:
1. Follow the existing MVC architecture
2. Add database migrations for schema changes
3. Update audit logs for sensitive operations
4. Test all functionality before submitting

## Support

For issues, questions, or suggestions, please refer to the project documentation or contact the development team.

## License

[Add your license information here]

## Version

v1.0.0 - Initial Release
