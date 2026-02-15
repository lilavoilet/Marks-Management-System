<?php
/**
 * Supabase Helper Functions
 * Useful utility functions for working with Supabase
 */

require_once 'config.php';

/**
 * Authenticate user with email and password
 */
function authenticateUser($email, $password) {
    try {
        $users = $db->select('users', ['email' => $email]);
        
        if (empty($users)) {
            return ['success' => false, 'message' => 'User not found'];
        }
        
        $user = $users[0];
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'] ?? 'student';
            $_SESSION['user_name'] = $user['full_name'] ?? 'User';
            
            return ['success' => true, 'message' => 'Login successful'];
        } else {
            return ['success' => false, 'message' => 'Invalid password'];
        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

/**
 * Register a new user
 */
function registerUser($email, $password, $fullName, $role = 'student') {
    global $db;
    try {
        // Check if user exists
        $existing = $db->select('users', ['email' => $email]);
        if (!empty($existing)) {
            return ['success' => false, 'message' => 'Email already registered'];
        }
        
        // Create new user
        $newUser = [
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'full_name' => $fullName,
            'role' => $role
        ];
        
        $result = $db->insert('users', $newUser);
        
        return ['success' => true, 'message' => 'User registered successfully', 'user' => $result];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
    }
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user has specific role
 */
function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

/**
 * Redirect to login if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Require specific role
 */
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        die('Permission denied. This page requires ' . $role . ' access.');
    }
}

/**
 * Get current logged in user
 */
function getCurrentUser() {
    global $db;
    if (!isLoggedIn()) {
        return null;
    }
    
    try {
        $users = $db->select('users', ['id' => $_SESSION['user_id']]);
        return !empty($users) ? $users[0] : null;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Get student marks with details
 */
function getStudentMarks($studentId) {
    global $db;
    try {
        $marks = $db->select('marks', ['student_id' => $studentId]);
        return $marks;
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get lecturer's students
 */
function getLecturerStudents($lecturerId) {
    global $db;
    try {
        $marks = $db->select('marks', ['lecturer_id' => $lecturerId]);
        return $marks;
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Add or update marks
 */
function saveMarks($studentId, $subject, $marks, $examDate = null, $lecturerId = null) {
    global $db;
    try {
        $data = [
            'student_id' => $studentId,
            'subject' => $subject,
            'marks' => $marks
        ];
        
        if ($examDate) {
            $data['exam_date'] = $examDate;
        }
        
        if ($lecturerId) {
            $data['lecturer_id'] = $lecturerId;
        }
        
        // Try to find existing record
        $existing = $db->select('marks', [
            'student_id' => $studentId,
            'subject' => $subject
        ]);
        
        if (!empty($existing)) {
            // Update existing
            $result = $db->update('marks', $data, [
                'student_id' => $studentId,
                'subject' => $subject
            ]);
        } else {
            // Insert new
            $result = $db->insert('marks', $data);
        }
        
        return ['success' => true, 'message' => 'Marks saved successfully'];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error saving marks: ' . $e->getMessage()];
    }
}

/**
 * Delete marks
 */
function deleteMarks($markId) {
    global $db;
    try {
        $db->delete('marks', ['id' => $markId]);
        return ['success' => true, 'message' => 'Marks deleted successfully'];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error deleting marks: ' . $e->getMessage()];
    }
}

/**
 * Get student summary (statistics)
 */
function getStudentSummary($studentId) {
    global $db;
    try {
        $marks = $db->select('marks', ['student_id' => $studentId]);
        
        if (empty($marks)) {
            return [
                'total_subjects' => 0,
                'average_marks' => 0,
                'highest_marks' => 0,
                'lowest_marks' => 0
            ];
        }
        
        $markValues = array_map(function($m) { return $m['marks']; }, $marks);
        
        return [
            'total_subjects' => count($marks),
            'average_marks' => round(array_sum($markValues) / count($markValues), 2),
            'highest_marks' => max($markValues),
            'lowest_marks' => min($markValues),
            'marks_detail' => $marks
        ];
    } catch (Exception $e) {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Sanitize input
 */
function sanitizeInput($input) {
    return htmlspecialchars(stripslashes(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email format
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate password strength
 */
function isStrongPassword($password) {
    return strlen($password) >= 8 && 
           preg_match('/[A-Z]/', $password) && 
           preg_match('/[0-9]/', $password);
}

/**
 * Log user activity
 */
function logActivity($action, $details = '') {
    global $db;
    if (!isLoggedIn()) {
        return;
    }
    
    try {
        $logEntry = [
            'user_id' => $_SESSION['user_id'],
            'action' => $action,
            'details' => $details,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        if (method_exists($db, 'insert')) {
            $db->insert('activity_log', $logEntry);
        }
    } catch (Exception $e) {
        // Silently fail logging
    }
}

/**
 * Get all students (for admin/lecturer)
 */
function getAllStudents() {
    global $db;
    try {
        $students = $db->select('students');
        return $students;
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get student by ID
 */
function getStudentById($studentId) {
    global $db;
    try {
        $students = $db->select('students', ['id' => $studentId]);
        return !empty($students) ? $students[0] : null;
    } catch (Exception $e) {
        return null;
    }
}
?>
