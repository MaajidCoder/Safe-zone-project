<?php
require_once '../includes/db.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    if ($action === 'get_contacts') {
        $stmt = $conn->prepare("SELECT * FROM contacts WHERE user_id = ? ORDER BY name ASC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        echo json_encode(['success' => true, 'data' => $result->fetch_all(MYSQLI_ASSOC)]);

    } elseif ($action === 'add_contact') {
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $relation = $_POST['relation'] ?? '';

        if (empty($name) || empty($phone)) throw new Exception("Name and Phone are required");

        $stmt = $conn->prepare("INSERT INTO contacts (user_id, name, phone, relation) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $name, $phone, $relation);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Contact added']);
        } else {
            throw new Exception("Failed to add contact");
        }

    } elseif ($action === 'delete_contact') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $user_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            throw new Exception("Failed to delete contact");
        }

    } elseif ($action === 'get_volunteer_dashboard_data') {
        // 1. Stats
        // Tasks Available: Pending or Investigating
        $sql_open = "SELECT COUNT(*) as count FROM incidents WHERE status IN ('pending', 'investigating')";
        $available = $conn->query($sql_open)->fetch_assoc()['count'];

        // Tasks Completed: Resolved
        $sql_closed = "SELECT COUNT(*) as count FROM incidents WHERE status = 'resolved'";
        $completed = $conn->query($sql_closed)->fetch_assoc()['count'];

        // Active Alerts: SOS, Theft, etc.
        $sql_alerts = "SELECT COUNT(*) as count FROM incidents WHERE status IN ('investigating', 'resolved') OR type IN ('SOS EMERGENCY', 'Theft', 'Vandalism')";
        $alerts = $conn->query($sql_alerts)->fetch_assoc()['count'];

        // 2. Recent Tasks List (Pending incidents someone might want to help with)
        // Ignoring user's own reports might be good, but for now show all public pending
        $sql_tasks = "SELECT id, type, location, description, created_at, status FROM incidents WHERE status IN ('pending', 'investigating') ORDER BY created_at DESC LIMIT 10";
        $tasks_result = $conn->query($sql_tasks);
        $tasks = $tasks_result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            'success' => true, 
            'stats' => [
                'available' => $available,
                'completed' => $completed,
                'alerts' => $alerts
            ],
            'tasks' => $tasks
        ]);

    } elseif ($action === 'get_alerts') {
        // Fetch recent major incidents as alerts
        $sql = "SELECT * FROM incidents WHERE status IN ('investigating', 'resolved') OR type IN ('SOS EMERGENCY', 'Theft', 'Vandalism') ORDER BY created_at DESC LIMIT 10";
        $result = $conn->query($sql);
        echo json_encode(['success' => true, 'data' => $result->fetch_all(MYSQLI_ASSOC)]);

    } else {
        throw new Exception("Invalid action");
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
