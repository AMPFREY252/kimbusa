<?php
/**
 * Authentication Routes
 */

/**
 * Handle user registration
 */
function handleRegister() {
    // Validate input
    validateInput([
        'firstName' => ['required' => true, 'min' => 2, 'max' => 50],
        'lastName' => ['required' => true, 'min' => 2, 'max' => 50],
        'email' => ['required' => true, 'type' => 'email'],
        'phone' => ['required' => true, 'type' => 'phone'],
        'studentId' => ['required' => true, 'min' => 3],
        'course' => ['required' => true, 'min' => 2],
        'yearOfStudy' => ['required' => true, 'type' => 'number'],
        'district' => ['required' => true, 'min' => 2],
        'password' => ['required' => true, 'min' => 6]
    ]);

    $db = Database::getInstance();
    $conn = $db->getConnection();

    // Check if user already exists
    $email = sanitizeInput($_REQUEST['email']);
    $studentId = sanitizeInput($_REQUEST['studentId']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR student_id = ?");
    $stmt->execute([$email, $studentId]);
    
    if ($stmt->fetch()) {
        Response::error('Email or Student ID already registered');
    }

    // Create new user
    $hashedPassword = password_hash(sanitizeInput($_REQUEST['password']), PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("
        INSERT INTO users (
            first_name, last_name, email, phone, student_id, course, 
            year_of_study, district, password, membership_status, role, 
            date_joined, is_active
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'member', NOW(), 1)
    ");

    $success = $stmt->execute([
        sanitizeInput($_REQUEST['firstName']),
        sanitizeInput($_REQUEST['lastName']),
        $email,
        sanitizeInput($_REQUEST['phone']),
        $studentId,
        sanitizeInput($_REQUEST['course']),
        (int)$_REQUEST['yearOfStudy'],
        sanitizeInput($_REQUEST['district']),
        $hashedPassword
    ]);

    if (!$success) {
        Response::serverError('Failed to register user');
    }

    $userId = $conn->lastInsertId();

    // Generate JWT token
    $token = JWT::generate([
        'id' => $userId,
        'email' => $email,
        'role' => 'member'
    ]);

    Response::success([
        'token' => $token,
        'user' => [
            'id' => $userId,
            'firstName' => sanitizeInput($_REQUEST['firstName']),
            'lastName' => sanitizeInput($_REQUEST['lastName']),
            'email' => $email,
            'phone' => sanitizeInput($_REQUEST['phone']),
            'studentId' => $studentId,
            'course' => sanitizeInput($_REQUEST['course']),
            'yearOfStudy' => (int)$_REQUEST['yearOfStudy'],
            'district' => sanitizeInput($_REQUEST['district']),
            'membershipStatus' => 'pending',
            'role' => 'member'
        ]
    ], 'User registered successfully');
}

/**
 * Handle user login
 */
function handleLogin() {
    // Validate input
    validateInput([
        'email' => ['required' => true, 'type' => 'email'],
        'password' => ['required' => true]
    ]);

    $db = Database::getInstance();
    $conn = $db->getConnection();

    $email = sanitizeInput($_REQUEST['email']);
    $password = $_REQUEST['password'];

    // Find user
    $stmt = $conn->prepare("
        SELECT id, first_name, last_name, email, phone, student_id, course, 
               year_of_study, district, membership_status, membership_type, 
               role, password, profile_picture, date_joined, last_login, is_active
        FROM users 
        WHERE email = ? AND is_active = 1
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        Response::error('Invalid credentials');
    }

    // Update last login
    $updateStmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $updateStmt->execute([$user['id']]);

    // Generate JWT token
    $token = JWT::generate([
        'id' => $user['id'],
        'email' => $user['email'],
        'role' => $user['role']
    ]);

    Response::success([
        'token' => $token,
        'user' => [
            'id' => $user['id'],
            'firstName' => $user['first_name'],
            'lastName' => $user['last_name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'studentId' => $user['student_id'],
            'course' => $user['course'],
            'yearOfStudy' => $user['year_of_study'],
            'district' => $user['district'],
            'membershipStatus' => $user['membership_status'],
            'role' => $user['role'],
            'profilePicture' => $user['profile_picture']
        ]
    ], 'Login successful');
}

/**
 * Handle get current user profile
 */
function handleGetProfile() {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    $userId = $_REQUEST['user_id'];

    $stmt = $conn->prepare("
        SELECT id, first_name, last_name, email, phone, student_id, course, 
               year_of_study, district, membership_status, membership_type, 
               role, profile_picture, date_joined, last_login
        FROM users 
        WHERE id = ?
    ");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) {
        Response::notFound('User not found');
    }

    Response::success([
        'user' => [
            'id' => $user['id'],
            'firstName' => $user['first_name'],
            'lastName' => $user['last_name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'studentId' => $user['student_id'],
            'course' => $user['course'],
            'yearOfStudy' => $user['year_of_study'],
            'district' => $user['district'],
            'membershipStatus' => $user['membership_status'],
            'membershipType' => $user['membership_type'],
            'role' => $user['role'],
            'profilePicture' => $user['profile_picture'],
            'dateJoined' => $user['date_joined'],
            'lastLogin' => $user['last_login']
        ]
    ]);
}

/**
 * Handle update user profile
 */
function handleUpdateProfile() {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    $userId = $_REQUEST['user_id'];
    $allowedFields = ['firstName', 'lastName', 'phone', 'course', 'yearOfStudy', 'district'];
    $updateFields = [];
    $values = [];

    foreach ($allowedFields as $field) {
        if (isset($_REQUEST[$field])) {
            $dbField = strtolower(preg_replace('/([A-Z])/', '_$1', $field));
            $updateFields[] = "$dbField = ?";
            $values[] = sanitizeInput($_REQUEST[$field]);
        }
    }

    if (empty($updateFields)) {
        Response::error('No valid fields to update');
    }

    $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = ?";
    $values[] = $userId;

    $stmt = $conn->prepare($sql);
    $success = $stmt->execute($values);

    if (!$success) {
        Response::serverError('Failed to update profile');
    }

    // Return updated user data
    handleGetProfile();
}

/**
 * Handle logout
 */
function handleLogout() {
    Response::success([], 'Logout successful');
}
?>
