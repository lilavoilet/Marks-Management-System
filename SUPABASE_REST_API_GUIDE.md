# Supabase REST API Limitations & Solutions

## ⚠️ Important: Raw SQL Queries NOT Supported

The **Supabase REST API does NOT support raw SQL queries** like regular SQL databases.

### ❌ What Does NOT Work
```php
// These will NOT work with Supabase REST API:
$db->query("SELECT COUNT(*) FROM users");
$db->query("SELECT AVG(gpa) FROM marks");
$db->query("SELECT DISTINCT student_name FROM marks");
```

### ✅ What DOES Work

Use these REST API methods instead:

```php
// SELECT all records
$users = $db->select('users');

// SELECT with conditions
$admin_users = $db->select('users', ['role' => 'admin']);

// INSERT
$db->insert('users', ['username' => 'john', 'password' => 'hashed']);

// UPDATE
$db->update('users', ['role' => 'lecturer'], ['id' => 5]);

// DELETE
$db->delete('users', ['id' => 5]);
```

---

## 📊 Calculating Aggregates in PHP

Instead of using SQL aggregation, fetch data and calculate in PHP:

### Count Records
```php
// SQL way (doesn't work):
// SELECT COUNT(*) FROM users

// REST API way:
$users = $db->select('users');
$count = count($users);
```

### Sum Values
```php
// SQL way (doesn't work):
// SELECT SUM(marks) FROM marks

// REST API way:
$marks = $db->select('marks');
$total = array_sum(array_column($marks, 'marks'));
```

### Average
```php
// SQL way (doesn't work):
// SELECT AVG(gpa) FROM marks

// REST API way:
$marks = $db->select('marks');
$gpas = array_column($marks, 'gpa');
$average = array_sum($gpas) / count($gpas);
$average_formatted = number_format($average, 2);
```

### Distinct Values
```php
// SQL way (doesn't work):
// SELECT DISTINCT student_name FROM marks

// REST API way:
$marks = $db->select('marks');
$unique_students = array_unique(array_column($marks, 'student_name'));
```

### Group By (Counting per Group)
```php
// SQL way (doesn't work):
// SELECT student_name, COUNT(*) FROM marks GROUP BY student_name

// REST API way:
$marks = $db->select('marks');

// Group by student
$grouped = [];
foreach ($marks as $mark) {
    $student = $mark['student_name'];
    if (!isset($grouped[$student])) {
        $grouped[$student] = [];
    }
    $grouped[$student][] = $mark;
}

// Now count per student
foreach ($grouped as $student => $student_marks) {
    echo "$student: " . count($student_marks) . " marks\n";
}
```

### Join/Filter
```php
// SQL way (doesn't work):
// SELECT * FROM marks WHERE student_name = 'John' AND course = 'Math'

// REST API way (simple filter):
$marks_john = $db->select('marks', ['student_name' => 'John']);

// For complex filtering, fetch and filter in PHP:
$marks = $db->select('marks');
$filtered = array_filter($marks, function($mark) {
    return $mark['student_name'] === 'John' && $mark['course'] === 'Math';
});
```

---

## 📈 Real-World Example: Dashboard Statistics

### Before (Doesn't Work)
```php
// ❌ This will FAIL
$res = $conn->query("SELECT COUNT(*) as count FROM users");
$total_users = $res->fetch_assoc()['count'];

$res = $conn->query("SELECT AVG(gpa) as avg_gpa FROM marks");
$avg_gpa = $res->fetch_assoc()['avg_gpa'];
```

### After (Works!)
```php
// ✅ This works with Supabase REST API
try {
    // Get all records
    $users = $db->select('users');
    $marks = $db->select('marks');
    
    // Calculate statistics
    $total_users = count($users);
    $unique_students = count(array_unique(array_column($marks, 'student_name')));
    
    // Average GPA
    $gpas = array_filter(array_column($marks, 'gpa'));
    $avg_gpa = !empty($gpas) ? number_format(array_sum($gpas) / count($gpas), 2) : '0.00';
    
} catch (Exception $e) {
    // Handle error
    $total_users = 0;
    $avg_gpa = '0.00';
}
```

---

## 🔍 Filtering Examples

### Simple Filter (Single Condition)
```php
// Get all admin users
$admin_users = $db->select('users', ['role' => 'admin']);

// Returns array of users with role = 'admin'
```

### Complex Filter (Multiple Conditions in PHP)
```php
// Get marks for a specific student in a specific course
$marks = $db->select('marks');

$filtered = array_filter($marks, function($mark) {
    return $mark['student_name'] === 'John Doe' 
        && $mark['course'] === 'Mathematics';
});

// Returns array of matching marks
```

### Filter with Range (in PHP)
```php
// Get marks between 60 and 80
$marks = $db->select('marks');

$filtered = array_filter($marks, function($mark) {
    return $mark['marks'] >= 60 && $mark['marks'] <= 80;
});
```

---

## 📋 Complete Working Examples in Your Project

### ✅ admin_dashboard.php
```php
// Fetch all data
$users = $db->select('users');
$marks = $db->select('marks');

// Calculate statistics
$stats['total_users'] = count($users);
$stats['total_marks'] = count($marks);

// Get unique students
$unique_students = array_unique(array_column($marks, 'student_name'));
$stats['total_students'] = count($unique_students);

// Average GPA
$gpas = array_filter(array_column($marks, 'gpa'));
$stats['avg_gpa'] = !empty($gpas) 
    ? number_format(array_sum($gpas) / count($gpas), 2) 
    : '0.00';
```

### ✅ lecturer_dashboard.php
```php
$marks = $db->select('marks');

// Count unique courses
$courses = array_unique(array_column($marks, 'course'));
$stats['total_courses'] = count($courses);

// Count unique students
$students = array_unique(array_column($marks, 'student_name'));
$stats['total_students'] = count($students);

// Average marks
$mark_values = array_filter(array_column($marks, 'marks'));
$stats['avg_marks'] = !empty($mark_values)
    ? number_format(array_sum($mark_values) / count($mark_values), 1)
    : '0.0';
```

### ✅ manage_marks.php
```php
// Get all marks
$allMarks = $db->select('marks');

// Search in PHP
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $filtered = array_filter($allMarks, function($mark) use ($search) {
        return stripos($mark['student_name'], $search) !== false 
            || stripos($mark['course'], $search) !== false;
    });
    $results = array_reverse($filtered);
} else {
    $results = array_reverse($allMarks);
}
```

---

## Performance Considerations

### ✅ Good For
- Small to medium datasets (< 10,000 records)
- Simple filtering and aggregation
- Quick prototyping and MVP development

### ⚠️ Potential Issues
- **Large datasets**: Fetching 100,000+ records and processing in PHP is slow
- **Complex queries**: Avoid loading entire table to filter tiny subset
- **Real-time**: PHP can't do real-time updates like WebSockets

### 🚀 Solutions for Large Data
1. **Use PostgreSQL functions** (via Supabase's RPC endpoints)
2. **Filter early**: Use REST API filters when possible
3. **Paginate results**: Fetch data in chunks
4. **Cache data**: Store in session or file cache
5. **Use Supabase Realtime** for live updates

---

## 🆘 Troubleshooting

### Error: "URL rejected: Malformed input"
**Cause**: Trying to use SQL query as REST API endpoint
**Solution**: Use select(), insert(), update(), delete() methods only

### Error: "Unknown column" or "Table doesn't exist"
**Cause**: Table name typo or table wasn't created
**Solution**: Check table names in Supabase dashboard

### Error: "500 Server Error" when fetching large datasets
**Cause**: Too much data being transferred
**Solution**: 
- Limit query results if possible
- Process data more efficiently
- Consider pagination

---

## 📚 Further Reading

- [Supabase REST API Docs](https://supabase.com/docs/guides/api)
- [PostgREST Documentation](http://postgrest.org/)
- [PHP Array Functions](https://www.php.net/manual/en/ref.array.php)

---

## 🎯 Best Practices

1. **Always wrap in try-catch** for database operations
2. **Fetch once, filter/calculate multiple times** from the result
3. **Use array_column(), array_filter(), array_unique()** for data manipulation
4. **Cache results** for unchanged data
5. **Index your database** tables for better REST API performance
6. **Use select() filters** to reduce data transfer when possible

