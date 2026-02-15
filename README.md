# 📚 Student Marks Management System

A PHP-based student marks management system integrated with **Supabase** for cloud database management. This system allows admins, lecturers, and students to manage academic records efficiently.

## 🌟 Features

✅ **User Authentication** - Role-based login (Admin, Lecturer, Student)
✅ **Marks Management** - Add, edit, delete, and view student marks
✅ **Student Records** - Manage student information
✅ **Dashboard Statistics** - View key metrics and recent records
✅ **Grade Calculation** - Automatic grade assignment (A, B, C, D, F)
✅ **GPA Tracking** - Calculate and track GPA values
✅ **Student Summary** - Comprehensive student performance reports
✅ **Search & Filter** - Find marks and students quickly
✅ **Responsive Design** - Works on desktop and mobile

## 🛠️ Tech Stack

- **Backend**: PHP 7.4+
- **Database**: Supabase (PostgreSQL)
- **API**: Supabase REST API
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache/XAMPP

## 📋 Prerequisites

- XAMPP or Apache with PHP 7.4+
- cURL extension enabled
- Supabase account (free)
- Git

## 🚀 Quick Start

### 1. Clone the Repository
```bash
cd c:\xampp\htdocs
git clone https://github.com/lilavoilet/Marks-Management-System.git
cd student-marks-system
```

### 2. Configure Supabase Credentials
```bash
# Copy environment template
copy .env.example .env

# Edit .env and add your Supabase credentials:
SUPABASE_URL=https://your-project.supabase.co
SUPABASE_ANON_KEY=your-anon-key
SUPABASE_SERVICE_KEY=your-service-key
```

### 3. Create Database Tables
1. Go to your Supabase Dashboard
2. Open **SQL Editor**
3. Run the SQL from `setup.sql` file

### 4. Fix Row Level Security (RLS)
If you get a 401 Unauthorized error on registration:
1. Go to Supabase Dashboard → **SQL Editor**
2. Run the SQL from `fix_rls.sql`

### 5. Start the Application
```
http://localhost/student-marks-system/
```

### 6. Register First Admin User
1. Click **Register**
2. Create an admin account
3. Login with your credentials

## 📁 Project Structure

```
student-marks-system/
├── config.php                 # Supabase configuration & SupabaseDB class
├── db_helpers.php            # Helper functions for database operations
├── .env                       # Your Supabase credentials (DO NOT COMMIT)
├── .env.example              # Template for .env
├── .gitignore                # Git ignore file
│
├── Authentication
├── login.php                 # User login page
├── register.php              # User registration
├── logout.php                # User logout
│
├── Dashboards
├── admin_dashboard.php       # Admin panel with statistics
├── lecturer_dashboard.php    # Lecturer panel
├── index.php                 # Student dashboard
├── student_summary.php       # Student academic summary
│
├── Marks Management
├── manage_marks.php          # Add/View/Search marks
├── edit_marks.php            # Edit mark records
├── delete_marks.php          # Delete confirmation
│
├── Student Management
├── manage_students.php       # Manage student records
│
├── Utilities
├── test_supabase.php         # Connection test
├── health_check.php          # System health check
│
├── Documentation
├── QUICKSTART.md             # Quick start guide
├── SUPABASE_SETUP.md         # Detailed setup
├── SUPABASE_REST_API_GUIDE.md # API usage guide
├── FIX_RLS_ERROR.md          # Troubleshooting RLS
└── README.md                 # This file
```

## 🔑 User Roles

| Role | Permissions |
|------|-------------|
| **Admin** | Full access - create users, manage all data |
| **Lecturer** | View/manage marks, view students |
| **Student** | View own marks and summary |

## 📚 Documentation

- **[Quick Start Guide](QUICKSTART.md)** - Get started in 5 minutes
- **[Supabase Setup Guide](SUPABASE_SETUP.md)** - Complete setup instructions
- **[REST API Guide](SUPABASE_REST_API_GUIDE.md)** - API usage and examples
- **[Fix RLS Error](FIX_RLS_ERROR.md)** - Troubleshooting Row Level Security

## 🧪 Testing

### Test Supabase Connection
```
http://localhost/student-marks-system/test_supabase.php
```

### Check System Health
```
http://localhost/student-marks-system/health_check.php
```

## 🔒 Security Notes

⚠️ **IMPORTANT:**

1. **Never commit `.env` file** - Contains sensitive credentials
2. **Use .gitignore** - Already configured to exclude `.env`
3. **In Production**:
   - Enable HTTPS only
   - Use Row Level Security (RLS) policies
   - Validate all user inputs
   - Keep API keys secret
   - Use environment-specific credentials

## 🐛 Troubleshooting

### RLS Error (401 Unauthorized)
See [FIX_RLS_ERROR.md](FIX_RLS_ERROR.md) for solution

### cURL Error
Ensure cURL is enabled in PHP:
- Edit `php.ini`
- Uncomment: `;extension=curl` → `extension=curl`
- Restart Apache

### Connection Failed
- Verify Supabase credentials in `.env`
- Check internet connection
- Run `http://localhost/student-marks-system/test_supabase.php`

### Table Not Found
- Run SQL from `setup.sql` in Supabase SQL Editor
- Verify table names match your schema

## 📈 Database Schema

### Users Table
- `id` - Primary key
- `username` - Unique username
- `password` - Hashed password
- `role` - admin | lecturer | student
- `full_name` - User's full name

### Students Table
- `id` - Primary key
- `student_name` - Student's name
- `reg_no` - Registration number
- `class` - Class/Year

### Marks Table
- `id` - Primary key
- `student_name` - Student name (for linking)
- `course` - Subject/Course name
- `marks` - Score (0-100)
- `grade` - Letter grade (A-F)
- `gpa` - GPA value (0.0-4.0)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is open source and available under the MIT License.

## 👥 Support

For issues, questions, or suggestions:
1. Check the [troubleshooting guide](FIX_RLS_ERROR.md)
2. Review [API documentation](SUPABASE_REST_API_GUIDE.md)
3. Visit [Supabase Documentation](https://supabase.com/docs)

## 📞 Contact

- **GitHub**: [lilavoilet](https://github.com/lilavoilet)
- **Project**: [Marks-Management-System](https://github.com/lilavoilet/Marks-Management-System)

---

**Last Updated**: February 15, 2026
**Status**: ✅ Production Ready
**Version**: 1.0.0

---

## 🎯 Next Steps

After setup:
1. ✅ Test the connection (see Testing section)
2. ✅ Register your first admin user
3. ✅ Create some students
4. ✅ Add marks and test the system
5. ✅ Explore all features
6. ✅ Deploy to production (with proper security)

Happy grading! 📊
