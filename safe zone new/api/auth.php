<?php
// Prevent any implicit output
ob_start();

header('Content-Type: application/json');

// Set error handler to convert notices/warnings to exceptions
set_error_handler(function($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

$response = ['success' => false, 'message' => 'Unknown error'];

try {
    require_once '../includes/db.php';
    
    // Clean buffer after db include in case of successful connection but stray output
    ob_clean(); 

    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        if (empty($_POST['firstName']) || empty($_POST['email']) || empty($_POST['password'])) {
            throw new Exception('Please fill in all required fields.');
        }

        $first_name = trim($_POST['firstName']);
        $last_name = trim($_POST['lastName'] ?? '');
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone'] ?? '');
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $address = trim($_POST['address'] ?? '');
        $role = $_POST['userType'] ?? 'member';

        // Check email
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            throw new Exception('Email address is already registered.');
        }

        // Insert
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, password, address, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $first_name, $last_name, $email, $phone, $password, $address, $role);

        if ($stmt->execute()) {
            $response = ['success' => true, 'message' => 'Registration successful'];
        } else {
            throw new Exception('Database error: ' . $stmt->error);
        }

    } elseif ($action === 'login') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'member';

        $stmt = $conn->prepare("SELECT id, password, role, first_name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                if ($user['role'] !== $role) {
                     throw new Exception('Invalid role selected for this user account. Please select ' . ucfirst($user['role']) . '.');
                }
                
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['first_name'];

                $response = ['success' => true, 'redirect' => "dashboards/{$user['role']}/index.php"];
            } else {
                throw new Exception('Incorrect password.');
            }
        } else {
            throw new Exception('User not found with that email.');
        }
    } elseif ($action === 'admin_create_user') {
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            throw new Exception('Unauthorized action.');
        }

        $first_name = trim($_POST['firstName']);
        $last_name = trim($_POST['lastName'] ?? '');
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone'] ?? '0000000000');
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'] ?? 'member';
        $address = trim($_POST['address'] ?? 'Created by Admin');

        // Check email
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            throw new Exception('Email address is already registered.');
        }

        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, password, address, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $first_name, $last_name, $email, $phone, $password, $address, $role);

        if ($stmt->execute()) {
            $response = ['success' => true, 'message' => 'User created successfully'];
        } else {
            throw new Exception('Database error: ' . $stmt->error);
        }

    } elseif ($action === 'admin_update_user') {
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            throw new Exception('Unauthorized action.');
        }

        $id = $_POST['id'];
        $email = trim($_POST['email']);
        $first_name = trim($_POST['firstName']);
        $role = $_POST['role'];
        
        // Optional password update
        $password_sql = "";
        $types = "sssi";
        $params = [$first_name, $email, $role, $id];
        
        if (!empty($_POST['password'])) {
            $password_sql = ", password = ?";
            $types = "ssssi";
            $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $params = [$first_name, $email, $role, $hashed, $id];
        }

        $stmt = $conn->prepare("UPDATE users SET first_name = ?, email = ?, role = ? $password_sql WHERE id = ?");
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            $response = ['success' => true, 'message' => 'User updated successfully'];
        } else {
            throw new Exception('Database error: ' . $stmt->error);
        }

    } elseif ($action === 'update_password') {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            throw new Exception('Not logged in.');
        }

        $user_id = $_SESSION['user_id'];
        $new_pass = $_POST['newPassword'] ?? '';
        
        if (strlen($new_pass) < 6) {
            throw new Exception('Password must be at least 6 characters.');
        }

        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed, $user_id);

        if ($stmt->execute()) {
            $response = ['success' => true, 'message' => 'Password updated successfully'];
        } else {
            throw new Exception('Database error');
        }

    } elseif ($action === 'get_profile') {
        session_start();
        if (!isset($_SESSION['user_id'])) throw new Exception('Not logged in.');
        
        $stmt = $conn->prepare("SELECT first_name, last_name, email, phone, address, role FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            echo json_encode(['success' => true, 'data' => $row]);
            exit;
        } else {
            throw new Exception('User not found.');
        }

    } elseif ($action === 'update_profile') {
        session_start();
        if (!isset($_SESSION['user_id'])) throw new Exception('Not logged in.');
        
        $user_id = $_SESSION['user_id'];
        $first_name = trim($_POST['firstName']);
        $last_name = trim($_POST['lastName'] ?? '');
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $new_pass = $_POST['newPassword'] ?? '';

        if (empty($first_name) || empty($email)) throw new Exception('Name and Email are required.');

        // Build Query
        $sql = "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ?";
        $types = "sssss";
        $params = [$first_name, $last_name, $email, $phone, $address];

        // Optional Password Update
        if (!empty($new_pass)) {
            if (strlen($new_pass) < 6) throw new Exception('Password must be at least 6 characters.');
            $sql .= ", password = ?";
            $types .= "s";
            $params[] = password_hash($new_pass, PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id = ?";
        $types .= "i";
        $params[] = $user_id;

        // Execute
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        
        if ($stmt->execute()) {
            $_SESSION['name'] = $first_name;
            echo json_encode(['success' => true, 'message' => 'Account settings updated successfully']);
            exit;
        } else {
            throw new Exception('Database error: ' . $stmt->error);
        }

    } else {
        throw new Exception('Invalid action request.');
    }

} catch (Exception $e) {
    $response = ['success' => false, 'message' => $e->getMessage()];
} catch (Error $e) {
    $response = ['success' => false, 'message' => 'Server Error: ' . $e->getMessage()];
}

// Final output
ob_end_clean(); // Clean everything before json output
echo json_encode($response);
exit;
