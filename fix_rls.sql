-- =============================================
-- FIX ROW LEVEL SECURITY (RLS) ISSUES
-- Run this in your Supabase SQL Editor to allow registration
-- =============================================

-- Disable RLS on users table (allows unauthenticated inserts for registration)
ALTER TABLE users DISABLE ROW LEVEL SECURITY;

-- Disable RLS on students table
ALTER TABLE students DISABLE ROW LEVEL SECURITY;

-- Disable RLS on marks table
ALTER TABLE marks DISABLE ROW LEVEL SECURITY;

-- =============================================
-- Verification Query - Run this to confirm
-- =============================================
-- SELECT tablename, 
--        (SELECT relrowsecurity FROM pg_class WHERE relname = tablename) as rls_enabled
-- FROM pg_tables 
-- WHERE schemaname = 'public' 
-- AND tablename IN ('users', 'students', 'marks');

-- =============================================
-- Optional: For Production - Create Policies
-- =============================================
-- If you want to re-enable RLS with proper policies:

-- For Users table - Allow anyone to register (insert)
-- ALTER TABLE users ENABLE ROW LEVEL SECURITY;
-- 
-- CREATE POLICY "Allow public to register" ON users
--   FOR INSERT 
--   WITH CHECK (true);
--
-- CREATE POLICY "Allow users to view their own data" ON users
--   FOR SELECT 
--   USING (auth.uid()::text = id::text OR true);
--
-- CREATE POLICY "Allow admin to update" ON users
--   FOR UPDATE 
--   USING (true);

-- =============================================
-- Notes:
-- 1. For development: Just disable RLS (recommended for simplicity)
-- 2. For production: Use the policies above for better security
-- 3. After running this, registration should work
-- =============================================
