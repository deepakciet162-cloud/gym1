<?php
require_once __DIR__ . '/../app/utils/Auth.php';
require_once __DIR__ . '/../app/utils/Security.php';
require_once __DIR__ . '/../app/config/database.php';

Auth::requireLogin();
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify Security
    $action = $_POST['action'] ?? '';
    $userId = $_SESSION['user_id'];

    $db = (new Database())->getConnection();

    if ($action === 'log_progress') {
        $weight = (float)$_POST['weight'];
        $notes = Security::sanitizeInput($_POST['notes'] ?? '');
        
        $query = "INSERT INTO progress_tracking (user_id, current_weight, notes) VALUES (:uid, :weight, :notes)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':uid', $userId);
        $stmt->bindParam(':weight', $weight);
        $stmt->bindParam(':notes', $notes);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Progress Logged']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to log progress']);
        }
        exit;
    }

    if ($action === 'ai_workout_gen') {
        // Stub AI Generator
        $goal = Security::sanitizeInput($_POST['goal'] ?? 'general fitness');
        $plan = "Generated AI Plan for $goal: \n1. Warmup (10m)\n2. Main compound lifts (45m)\n3. Cooldown (5m)";
        echo json_encode(['success' => true, 'plan' => $plan]);
        exit;
    }
}
?>
