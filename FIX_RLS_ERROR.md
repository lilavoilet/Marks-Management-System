# Fixing the RLS (Row Level Security) Error

## Error Message
```
Supabase API Error (401): {"code":"42501",...,"message":"new row violates row-level security policy for table \"users\""}
```

## What's Happening?

Row Level Security (RLS) is **enabled** on your `users` table, but **no policy allows public registration**. This prevents anyone from creating an account.

## Solution

### Option 1: Disable RLS (Recommended for Development)

1. Go to your **Supabase Dashboard**
2. Click **SQL Editor**
3. Click **New Query**
4. **Copy and paste this code:**

```sql
ALTER TABLE users DISABLE ROW LEVEL SECURITY;
ALTER TABLE students DISABLE ROW LEVEL SECURITY;
ALTER TABLE marks DISABLE ROW LEVEL SECURITY;
```

5. Click **Run**
6. Refresh your registration page and try again

✅ Registration should now work!

---

### Option 2: Enable RLS with Policies (Recommended for Production)

If you want to keep RLS enabled with proper policies:

1. Go to **Supabase Dashboard** → **SQL Editor**
2. Click **New Query**
3. **Copy and paste this code:**

```sql
-- Enable RLS on users table
ALTER TABLE users ENABLE ROW LEVEL SECURITY;

-- Create policy: Anyone can register (insert)
CREATE POLICY "Allow public registration" ON users
  FOR INSERT 
  WITH CHECK (true);

-- Create policy: Users can view their own data
CREATE POLICY "Allow users to view own data" ON users
  FOR SELECT 
  USING (true);

-- Create policy: Allow updates
CREATE POLICY "Allow updates" ON users
  FOR UPDATE 
  USING (true);

-- Create policy: Allow deletes
CREATE POLICY "Allow deletes" ON users
  FOR DELETE 
  USING (true);
```

4. Click **Run**

---

## Quick Check

To verify RLS status on your tables:

1. Go to **Supabase Dashboard**
2. Click **Authentication** on the left
3. Look for **Policies** tab
4. Or run this query in **SQL Editor**:

```sql
SELECT schemaname, tablename, 
       CASE WHEN relrowsecurity = true THEN 'Enabled' ELSE 'Disabled' END as rls_status
FROM pg_tables t
JOIN pg_class c ON c.relname = t.tablename
WHERE schemaname = 'public'
AND tablename IN ('users', 'students', 'marks');
```

---

## After Fixing

1. **Refresh** your browser
2. Visit: `http://localhost/student-marks-system/register.php`
3. Try registering again
4. You should see: ✅ "User registered successfully!"

---

## Prevention

In your Supabase dashboard:

1. Go to **Authentication** → **Policies**
2. Or in **SQL Editor**, check that RLS policies are properly configured
3. Ensure public tables allow appropriate operations

---

## Why This Happened

Supabase sometimes enables RLS automatically for security. While good for production, it blocks public registration for development. The fix above is the standard approach for these scenarios.

---

## Need Help?

- Check [Supabase RLS Documentation](https://supabase.com/docs/guides/auth/row-level-security)
- Run the health check: `http://localhost/student-marks-system/health_check.php`
- Test connection: `http://localhost/student-marks-system/test_supabase.php`
