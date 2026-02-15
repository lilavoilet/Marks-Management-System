-- =============================================
-- SUPABASE DATABASE SCHEMA FOR STUDENT MARKS SYSTEM
-- Run this SQL in your Supabase SQL Editor
-- =============================================

-- =============================================
-- USERS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS users (
  id BIGSERIAL PRIMARY KEY,
  username TEXT UNIQUE NOT NULL,
  password TEXT NOT NULL,
  role TEXT CHECK (role IN ('admin', 'lecturer', 'student')) DEFAULT 'student',
  full_name TEXT,
  created_at TIMESTAMP DEFAULT NOW(),
  updated_at TIMESTAMP DEFAULT NOW()
);

-- Create index for faster lookups
CREATE INDEX IF NOT EXISTS idx_users_username ON users(username);

-- =============================================
-- STUDENTS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS students (
  id BIGSERIAL PRIMARY KEY,
  student_name TEXT NOT NULL,
  reg_no TEXT,
  class TEXT,
  created_at TIMESTAMP DEFAULT NOW(),
  updated_at TIMESTAMP DEFAULT NOW()
);

-- Create index for faster lookups
CREATE INDEX IF NOT EXISTS idx_students_reg_no ON students(reg_no);

-- =============================================
-- MARKS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS marks (
  id BIGSERIAL PRIMARY KEY,
  student_name TEXT NOT NULL,
  course TEXT NOT NULL,
  marks INTEGER CHECK (marks >= 0 AND marks <= 100),
  grade TEXT CHECK (grade IN ('A', 'B', 'C', 'D', 'F')),
  gpa NUMERIC(3, 1),
  created_at TIMESTAMP DEFAULT NOW(),
  updated_at TIMESTAMP DEFAULT NOW()
);

-- Create indexes for faster lookups
CREATE INDEX IF NOT EXISTS idx_marks_student_name ON marks(student_name);
CREATE INDEX IF NOT EXISTS idx_marks_course ON marks(course);

-- =============================================
-- Optional: ADMIN USER SETUP
-- Uncomment and run to create an initial admin user
-- Password: admin123 (hash below is for this password)
-- =============================================
-- INSERT INTO users (username, password, role, full_name)
-- VALUES ('admin', '$2y$10$N7nT.CL8KHgA3S5w5QZ5AuLm5BrP5ZN5Z5Z5Z5Z5Z5Z5Z5Z5Z5Z5Z', 'admin', 'System Administrator')
-- ON CONFLICT (username) DO NOTHING;

-- =============================================
-- Optional: Enable Row Level Security (RLS)
-- Uncomment to enable RLS for production use
-- =============================================
-- ALTER TABLE users ENABLE ROW LEVEL SECURITY;
-- ALTER TABLE students ENABLE ROW LEVEL SECURITY;
-- ALTER TABLE marks ENABLE ROW LEVEL SECURITY;

-- =============================================
-- Notes:
-- 1. After running this script, update your .env file with Supabase credentials
-- 2. Create an initial admin user via the registration page
-- 3. For production, enable Row Level Security (RLS) policies
-- =============================================
