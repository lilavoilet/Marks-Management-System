# Quick Start Guide - Supabase Integration

## ✅ Setup Complete!

Your student marks system is now configured to use **Supabase** as the database backend. Follow these steps to get it fully operational.

---

## Step 1: Create Tables in Supabase

1. Log into your [Supabase Dashboard](https://supabase.com)
2. Go to **SQL Editor** 
3. Click **New Query**
4. Copy the entire content from `setup.sql` file
5. Paste it into the query editor
6. Click **Run**

Your database tables are now created!

---

## Step 2: Verify Configuration

The `.env` file in your project root should contain your Supabase credentials:

```
SUPABASE_URL=your_supabase_url
SUPABASE_ANON_KEY=your_supabase_anon_key
SUPABASE_SERVICE_KEY=your_supabase_service_key
```

See `.env.example` for the format. **Never commit actual credentials to version control!**

---

## Step 3: Test Your Connection

Open your browser and go to:
```
http://localhost/student-marks-system/test_supabase.php
```

You should see:
- ✓ cURL is enabled
- ✓ Connected to Supabase successfully!

---

## Step 4: Register Your First Admin User

1. Visit: `http://localhost/student-marks-system/`
2. Click **Register**
3. Create an admin account:
   - Username: `admin`
   - Password: `password123` (or your choice)
   - Role: **Admin**
4. Click **Register**
5. You'll be redirected to login
6. Login with your admin credentials

---

## Step 5: Start Using the System

### Dashboard Links:

- **Admin Dashboard**: `http://localhost/student-marks-system/admin_dashboard.php`
- **Manage Marks**: `http://localhost/student-marks-system/manage_marks.php`
- **Manage Students**: `http://localhost/student-marks-system/manage_students.php`

### Available Roles:

| Role | Permissions |
|------|-------------|
| **admin** | Full access - manage users, students, and marks |
| **lecturer** | Can view and manage marks |
| **student** | Can view their own marks |

---

## 🔒 Security Reminders

⚠️ **IMPORTANT:**

1. **Never commit `.env` file to Git**
   - Add `.env` to your `.gitignore`:
     ```
     .env
     .DS_Store
     *.log
     ```

2. **Keep your API keys secret**
   - `SUPABASE_SERVICE_KEY` is private - use it only on the backend
   - `SUPABASE_ANON_KEY` is public - use it for frontend requests

3. **In production:**
   - Use Row Level Security (RLS) policies in Supabase
   - Validate all user inputs
   - Use HTTPS only
   - Store passwords securely (already done with `password_hash()`)

---

## 📝 Database Schema

### Users Table
- `id` - Primary key
- `username` - Unique username
- `password` - Hashed password
- `role` - admin | lecturer | student
- `full_name` - User's full name
- `created_at` - Registration timestamp
- `updated_at` - Last update timestamp

### Students Table
- `id` - Primary key
- `student_name` - Student's full name
- `reg_no` - Registration/enrollment number
- `class` - Class or year
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

### Marks Table
- `id` - Primary key
- `student_name` - Student name (for linking)
- `course` - Course or subject name
- `marks` - Marks obtained (0-100)
- `grade` - Letter grade (A, B, C, D, F)
- `gpa` - GPA value (0.0-4.0)
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

---

## 🛠️ File Structure

```
student-marks-system/
├── config.php              ← Supabase database configuration
├── db_helpers.php          ← Helper functions for database operations
├── .env                    ← Your credentials (DO NOT COMMIT)
├── .env.example            ← Template for .env file
├── setup.sql               ← Database schema SQL script
├── test_supabase.php       ← Connection test page
├── SUPABASE_SETUP.md       ← Detailed setup guide
├── QUICKSTART.md           ← This file
├── login.php               ← User login
├── register.php            ← User registration
├── admin_dashboard.php     ← Admin panel
├── lecturer_dashboard.php  ← Lecturer panel
├── manage_marks.php        ← Add/Edit/Delete marks
├── manage_students.php     ← Manage student records
├── edit_marks.php          ← Edit mark details
├── delete_marks.php        ← Delete confirmation
└── logout.php              ← User logout
```

---

## 🐛 Troubleshooting

### "Row Level Security" (401 Error) on Registration
```
Supabase API Error (401): new row violates row-level security policy
```
**Solution:** Disable RLS or create policies - see [FIX_RLS_ERROR.md](FIX_RLS_ERROR.md)

### Connection Test Fails
- Check your `.env` file has correct credentials
- Verify Supabase project is active
- Check your internet connection
- Ensure cURL is enabled in PHP

### "Table not found" Error
- Run the SQL from `setup.sql` in Supabase SQL Editor
- Wait a moment for tables to be created
- Refresh the page

### "401 Unauthorized" Error
- Check API keys in `.env` are correct
- Regenerate keys in Supabase dashboard if needed
- Ensure no extra spaces in `.env` values

### cURL Not Enabled
- Edit `php.ini`
- Uncomment or add: `;extension=curl` → `extension=curl`
- Restart Apache/XAMPP

---

## 📚 API Usage Examples

### In Your PHP Files

```php
<?php
require 'config.php';

// SELECT all records
$users = $db->select('users');

// SELECT with conditions
$admin = $db->select('users', ['username' => 'admin']);

// INSERT
$newUser = [
    'username' => 'johndoe',
    'password' => password_hash('password123', PASSWORD_DEFAULT),
    'role' => 'student'
];
$db->insert('users', $newUser);

// UPDATE
$db->update('users', ['role' => 'lecturer'], ['username' => 'johndoe']);

// DELETE
$db->delete('users', ['username' => 'johndoe']);

?>
```

---

## ✨ Next Steps

1. ✅ Tables created in Supabase
2. ✅ Configuration complete
3. ✅ Connection tested
4. ✅ First admin user registered
5. Start managing student marks!

---

## 📞 Support

- **Supabase Documentation**: https://supabase.com/docs
- **PHP cURL Documentation**: https://www.php.net/manual/en/book.curl.php
- **REST API Guide**: See `SUPABASE_SETUP.md`

---

**Last Updated**: February 15, 2026
**Status**: ✅ Fully Functional
