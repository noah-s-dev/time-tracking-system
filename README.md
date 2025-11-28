# ⏰ Time Tracking System

A modern, responsive web application for tracking time spent on tasks and projects. Built with PHP, MySQL, and Bootstrap for a professional user experience.

## 🚀 Project Overview

The Time Tracking System is a comprehensive web application designed to help individuals and teams efficiently track and manage their time across different projects and tasks. It provides an intuitive interface for logging time entries, generating detailed reports, and analyzing productivity patterns.

### Key Benefits
- **Simple Time Tracking**: Easy-to-use interface for logging work hours
- **Project Management**: Organize time entries by projects and tasks
- **Detailed Reporting**: Generate insights into time allocation and productivity
- **User Management**: Secure authentication and user-specific data
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices

## ✨ Key Features

### 🔐 Authentication & Security
- User registration and login system
- Secure password hashing with bcrypt
- Session management with security best practices
- Input validation and sanitization

### ⏱️ Time Tracking
- Add, edit, and delete time entries
- Automatic duration calculation
- Project and task categorization
- Detailed notes for each entry
- Date and time validation

### 📊 Reporting & Analytics
- Daily, weekly, and monthly time summaries
- Project-based time analysis
- Top tasks identification
- Visual progress indicators
- Export-ready data

### 🎨 User Interface
- Modern, responsive design
- Intuitive navigation
- Real-time form validation
- Interactive charts and graphs
- Mobile-optimized layout

### 🔧 Administrative Features
- User management
- Data backup and restore
- System configuration
- Activity logging

## 👥 User Roles

### Regular User
- Create and manage personal time entries
- View personal reports and analytics
- Update profile information
- Access dashboard and time tracking features

### Administrator (Future Enhancement)
- Manage all users and their data
- Generate system-wide reports
- Configure system settings
- Monitor system usage

## 📁 Project Structure

```
time-tracking-system/
├── 📄 index.php                 # Application entry point
├── 📄 config.php                # Configuration and database settings
├── 📄 login.php                 # User authentication
├── 📄 register.php              # User registration
├── 📄 dashboard.php             # Main dashboard interface
├── 📄 add_entry.php             # Add new time entries
├── 📄 edit_entry.php            # Edit existing entries
├── 📄 delete_entry.php          # Delete time entries
├── 📄 reports.php               # Generate reports and analytics
├── 📄 logout.php                # User logout
├── 📄 style.css                 # Custom CSS styles
├── 📁 sql/                      # Database files
│   ├── 📄 setup-database.sql    # Database schema
│   └── 📄 demo_data.sql         # Sample data for testing
└── 📄 README.md                 # Project documentation
```

## 🛠️ Technologies Used

### Backend
- **PHP 8.0+**: Server-side scripting language
- **MySQL 8.0+**: Relational database management system
- **PDO**: Database abstraction layer for secure queries

### Frontend
- **HTML5**: Semantic markup structure
- **CSS3**: Modern styling with custom properties
- **JavaScript**: Interactive functionality
- **Bootstrap 5.1.3**: Responsive UI framework
- **Font Awesome 6.0**: Icon library
- **Chart.js**: Data visualization

### Development Tools
- **XAMPP**: Local development environment
- **Git**: Version control system
- **VS Code**: Code editor (recommended)

## ⚙️ Setup Instructions

### Prerequisites
- PHP 8.0 or higher
- MySQL 8.0 or higher
- Web server (Apache/Nginx) or XAMPP
- Modern web browser

### Accessing the Application

After setup, access the application at:
- **Local URL**: `http://localhost/time-tracking-system` (or your project folder name)
- The application automatically detects the project directory path
- All redirects use relative paths, ensuring compatibility with any base URL

### Installation Steps

1. **Clone or Download the Project**
   ```bash
   git clone https://github.com/noah-s-dev/time-tracking-system.git
   cd time-tracking-system
   ```

2. **Set Up Database**
   - Start your MySQL server
   - Create a new database named `time_tracker`
   - Import the database schema:
     ```bash
     mysql -u root -p time_tracker < sql/setup-database.sql
     ```

3. **Configure Database Connection**
   - Open `config.php`
   - Update database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'time_tracker');
     define('DB_USER', 'your_username');
     define('DB_PASS', 'your_password');
     ```

4. **Set Up Web Server**
   - Place the project folder in your web server's document root (e.g., `htdocs` for XAMPP or `www` for WAMP)
   - The application should be accessible at `http://localhost/time-tracking-system` (or your project folder name)
   - Ensure PHP has write permissions for session management
   - Configure your web server to serve the application
   - **Note**: The application uses relative paths and will work correctly with `http://localhost/project_name` (no port number needed)

5. **Import Demo Data (Optional)**
   ```bash
   mysql -u root -p time_tracker < sql/demo_data.sql
   ```

### Demo Credentials

The system comes with pre-configured demo users for testing different roles and scenarios:

| Username | Email | Role | Password |
|----------|-------|------|----------|
| `demo_user` | demo@example.com | Demo User | `password` |
| `john_doe` | john.doe@company.com | Software Developer | `password` |
| `jane_smith` | jane.smith@company.com | Project Manager | `password` |
| `mike_wilson` | mike.wilson@company.com | UI/UX Designer | `password` |

**Note**: All demo users have the same password: `password`

#### Demo Data Includes:
- **Time Entries**: Sample data spanning January and February 2024
- **Projects**: E-commerce Platform, Mobile App, New Client Project, Time Tracker, General
- **Tasks**: Various realistic tasks for each role (development, design, management)
- **Duration**: Entries ranging from 1 hour to 8 hours per day

## 📖 Usage

### Getting Started
1. **Registration**: Create a new account or use demo credentials
2. **Dashboard**: View your time entries and daily summary
3. **Add Entries**: Click "Add Time Entry" to log your work
4. **View Reports**: Access detailed analytics and insights

### Adding Time Entries
1. Navigate to the dashboard
2. Click "Add Time Entry" button
3. Fill in the required fields:
   - Task name
   - Project name (optional)
   - Start and end times
   - Notes (optional)
4. Click "Save Time Entry"

### Generating Reports
1. Go to the Reports page
2. Select report type (daily, weekly, monthly, or project-based)
3. Choose date range
4. View generated reports and analytics

### Managing Entries
- **Edit**: Click the edit icon on any time entry
- **Delete**: Use the delete option with confirmation
- **Filter**: Use date picker to view specific dates

## 🎯 Intended Use

### Personal Use
- Track personal project time
- Monitor productivity patterns
- Maintain work-life balance
- Analyze time allocation

### Small Business
- Employee time tracking
- Project cost analysis
- Client billing support
- Productivity monitoring

### Freelancers
- Client project tracking
- Time-based billing
- Project profitability analysis
- Work schedule management

### Educational
- Study time tracking
- Research project management
- Academic productivity monitoring
- Learning progress analysis

## 🔒 Security Features

- **Password Security**: Bcrypt hashing with salt
- **SQL Injection Prevention**: Prepared statements
- **XSS Protection**: Input sanitization
- **CSRF Protection**: Session-based security
- **Secure Sessions**: HTTP-only cookies

## 🚀 Performance Optimization

- **Database Indexing**: Optimized queries
- **Caching**: Session-based caching
- **Minified Assets**: Optimized CSS and JS
- **Responsive Images**: Mobile-optimized loading

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📝 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---

**© 2025 RiverTheme. All rights reserved.**