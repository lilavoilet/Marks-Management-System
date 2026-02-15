# Supabase Setup Guide

## Step 1: Create a Supabase Project

1. Go to [supabase.com](https://supabase.com)
2. Sign up or log in to your account
3. Click "New Project"
4. Fill in the project name and set a strong password
5. Select your region and click "Create new project"
6. Wait for the project to be created

## Step 2: Get Your Credentials

1. Once your project is created, go to **Settings > API**
2. You'll find:
   - **Project Name** (at the top)
   - **Project URL** - This is your `SUPABASE_URL`
   - **api key (anon, public)** - This is your `SUPABASE_ANON_KEY`
   - **service_role key (secret)** - This is your `SUPABASE_SERVICE_KEY` (keep this private!)

## Step 3: Configure Your Project

1. Copy your credentials from the Supabase dashboard
2. Edit the `.env` file in your project root:

```
SUPABASE_URL=https://your-project-id.supabase.co
SUPABASE_ANON_KEY=your-anon-key-here
SUPABASE_SERVICE_KEY=your-service-key-here
```

## Step 4: Create Tables in Supabase

Go to **SQL Editor** in your Supabase dashboard and create your tables. Here's an example for a student marks system:

### Users Table
```sql
CREATE TABLE users (
  id BIGSERIAL PRIMARY KEY,
  email TEXT UNIQUE NOT NULL,
  password TEXT NOT NULL,
  full_name TEXT,
  role TEXT CHECK (role IN ('admin', 'lecturer', 'student')),
  created_at TIMESTAMP DEFAULT NOW(),
  updated_at TIMESTAMP DEFAULT NOW()
);

CREATE INDEX idx_users_email ON users(email);
```

### Students Table
```sql
CREATE TABLE students (
  id BIGSERIAL PRIMARY KEY,
  user_id BIGINT REFERENCES users(id) ON DELETE CASCADE,
  enrollment_number TEXT UNIQUE NOT NULL,
  course TEXT,
  created_at TIMESTAMP DEFAULT NOW(),
  updated_at TIMESTAMP DEFAULT NOW()
);

CREATE INDEX idx_students_user_id ON students(user_id);
```

### Marks Table
```sql
CREATE TABLE marks (
  id BIGSERIAL PRIMARY KEY,
  student_id BIGINT REFERENCES students(id) ON DELETE CASCADE,
  subject TEXT NOT NULL,
  marks INTEGER CHECK (marks >= 0 AND marks <= 100),
  max_marks INTEGER DEFAULT 100,
  exam_date DATE,
  lecturer_id BIGINT REFERENCES users(id),
  created_at TIMESTAMP DEFAULT NOW(),
  updated_at TIMESTAMP DEFAULT NOW()
);

CREATE INDEX idx_marks_student_id ON marks(student_id);
CREATE INDEX idx_marks_lecturer_id ON marks(lecturer_id);
```

## Step 5: Enable Row Level Security (Optional but Recommended)

In your Supabase dashboard, go to **Authentication > Policies** to set up Row Level Security (RLS) policies for secure data access.

## Step 6: Test Your Connection

Create a test file `test_supabase.php`:

```php
<?php
require 'config.php';

try {
    // Test SELECT
    $users = $db->select('users');
    echo "✓ Connection successful!<br>";
    echo "Users in database: " . count($users) . "<br>";
} catch (Exception $e) {
    echo "✗ Connection failed: " . $e->getMessage();
}
?>
```

Then open in your browser: `http://localhost/student-marks-system/test_supabase.php`

## Using the Database Class

### Select (Get) Records
```php
// Get all users
$users = $db->select('users');

// Get specific user
$user = $db->select('users', ['id' => 1]);

// Get specific columns
$userEmails = $db->select('users', [], 'id,email');
```

### Insert (Create) Records
```php
$newStudent = [
    'user_id' => 1,
    'enrollment_number' => 'STU001',
    'course' => 'Computer Science'
];
$result = $db->insert('students', $newStudent);
```

### Update Records
```php
$updateData = ['course' => 'Information Technology'];
$db->update('students', $updateData, ['id' => 1]);
```

### Delete Records
```php
$db->delete('students', ['id' => 1]);
```

## Environment Variables

- `SUPABASE_URL` - Your Supabase project URL
- `SUPABASE_ANON_KEY` - Anonymous key for client-side requests
- `SUPABASE_SERVICE_KEY` - Service role key (use for sensitive operations, keep secret)
- `DB_USERS_TABLE` - Name of users table (default: 'users')
- `DB_MARKS_TABLE` - Name of marks table (default: 'marks')
- `DB_STUDENTS_TABLE` - Name of students table (default: 'students')

## Important Security Notes

1. **Never** commit `.env` file to version control
2. Keep `SUPABASE_SERVICE_KEY` confidential
3. Use `SUPABASE_ANON_KEY` for frontend/public operations
4. Always validate and sanitize user input
5. Use Supabase's Row Level Security policies for production

## Troubleshooting

**"cURL Error"** - Make sure cURL is enabled in your PHP installation
**"401 Unauthorized"** - Check your API keys in `.env` file
**"Table not found"** - Verify table names match your Supabase schema
**"Connection refused"** - Ensure SUPABASE_URL is correct and your internet is working
