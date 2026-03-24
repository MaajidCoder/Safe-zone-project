<?php
require_once '../includes/db.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    if ($action === 'create_incident') {
        $user_id = $_SESSION['user_id'];
        $type = $_POST['type'] ?? 'General';
        $description = $_POST['description'] ?? '';
        $location = $_POST['location'] ?? '';

        if (empty($description) || empty($location)) {
            throw new Exception("Description and Location are required");
        }

        // Handle File Upload
        $evidence_path = null;
        if (isset($_FILES['evidence']) && $_FILES['evidence']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../assets/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = basename($_FILES['evidence']['name']);
            $targetPath = $uploadDir . time() . '_' . $fileName;
            
            // Allow only specific types
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/webm'];
            $fileType = mime_content_type($_FILES['evidence']['tmp_name']);
            
            if (!in_array($fileType, $allowedTypes)) {
                throw new Exception("Invalid file type. Only images and videos are allowed.");
            }

            if (move_uploaded_file($_FILES['evidence']['tmp_name'], $targetPath)) {
                $evidence_path = $targetPath;
            } else {
                throw new Exception("Failed to upload file.");
            }
        }

        $stmt = $conn->prepare("INSERT INTO incidents (user_id, type, description, location, evidence) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $user_id, $type, $description, $location, $evidence_path);

        try {
            $stmt->execute();
            echo json_encode(['success' => true, 'message' => 'Incident reported']);
        } catch (mysqli_sql_exception $e) {
            // Self-Healing: Check if error is due to missing 'evidence' column
            if (strpos($e->getMessage(), "Unknown column 'evidence'") !== false) {
                // Add the missing column
                $conn->query("ALTER TABLE incidents ADD COLUMN evidence VARCHAR(255) AFTER location");
                
                // Re-prepare and retry execution
                $stmt = $conn->prepare("INSERT INTO incidents (user_id, type, description, location, evidence) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("issss", $user_id, $type, $description, $location, $evidence_path);
                
                if ($stmt->execute()) {
                    echo json_encode(['success' => true, 'message' => 'Incident reported (Schema Updated)']);
                    exit;
                }
            }
            throw $e;
        }
    } elseif ($action === 'update_status') {
        // Simple status update for admin/authority
        // In a real app, check role permissions here
        $id = $_POST['id'];
        $status = $_POST['status'];
        
        $stmt = $conn->prepare("UPDATE incidents SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        
        if ($stmt->execute()) {
             echo json_encode(['success' => true]);
        } else {
             throw new Exception("Update failed");
        }

    } elseif ($action === 'admin_broadcast') {
        if ($_SESSION['role'] !== 'admin') {
            throw new Exception('Unauthorized.');
        }

        $user_id = $_SESSION['user_id'];
        $type = $_POST['type'];
        $location = $_POST['location'];
        $description = $_POST['description'];
        $evidence_path = null;
        $status = 'resolved'; // Auto-published

        // Ensure evidence column exists (self-healing)
        $colCheck = $conn->query("SHOW COLUMNS FROM incidents LIKE 'evidence'");
        if ($colCheck->num_rows == 0) {
            $conn->query("ALTER TABLE incidents ADD COLUMN evidence VARCHAR(255) DEFAULT NULL");
        }

        $stmt = $conn->prepare("INSERT INTO incidents (user_id, type, description, location, evidence, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $user_id, $type, $description, $location, $evidence_path, $status);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Broadcast published successfully']);
        } else {
            throw new Exception("Error: " . $stmt->error);
        }

    } elseif ($action === 'delete_incident') {
        if ($_SESSION['role'] !== 'admin') {
            throw new Exception('Unauthorized.');
        }

        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM incidents WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
             echo json_encode(['success' => true]);
        } else {
             throw new Exception("Delete failed");
        }

    } elseif ($action === 'add_note') {
        $incident_id = $_POST['incident_id'];
        $user_id = $_SESSION['user_id'];
        $note = $_POST['note'];

        if (empty($note)) throw new Exception("Note cannot be empty");

        $stmt = $conn->prepare("INSERT INTO incident_notes (incident_id, user_id, note) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $incident_id, $user_id, $note);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            throw new Exception("Failed to add note: " . $stmt->error);
        }

    } elseif ($action === 'get_notes') {
        $incident_id = $_GET['id'];
        
        $stmt = $conn->prepare("SELECT n.*, u.first_name, u.role FROM incident_notes n JOIN users u ON n.user_id = u.id WHERE n.incident_id = ? ORDER BY n.created_at DESC");
        $stmt->bind_param("i", $incident_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $notes = [];
        while($row = $result->fetch_assoc()) {
            $notes[] = $row;
        }
        
        echo json_encode(['success' => true, 'notes' => $notes]);

    } elseif ($action === 'update_incident_details') {
        if ($_SESSION['role'] !== 'authority' && $_SESSION['role'] !== 'admin') {
            throw new Exception('Unauthorized.');
        }

        $id = $_POST['id'];
        $type = $_POST['type'];
        $description = $_POST['description'];
        $location = $_POST['location'];

        $stmt = $conn->prepare("UPDATE incidents SET type = ?, description = ?, location = ? WHERE id = ?");
        $stmt->bind_param("sssi", $type, $description, $location, $id);

        if ($stmt->execute()) {
             echo json_encode(['success' => true]);
        } else {
             throw new Exception("Update failed: " . $stmt->error);
        }

    } else {
        throw new Exception("Invalid action");
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
