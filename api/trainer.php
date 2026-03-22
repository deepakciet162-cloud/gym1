<?php
require_once __DIR__ . '/../app/utils/Auth.php';
require_once __DIR__ . '/../app/utils/Security.php';
require_once __DIR__ . '/../app/controllers/TrainerController.php';

Auth::requireRole('trainer');
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';

    if ($action === 'assign_workout') {
        $userId = (int)$_POST['client_id'];
        $title = Security::sanitizeInput($_POST['title']);
        $details = Security::sanitizeInput($_POST['details']);
        $date = $_POST['date'];
        
        $trainerController = new TrainerController();
        $success = $trainerController->assignNewWorkout($userId, $_SESSION['user_id'], $title, $details, $date);
        
        echo json_encode(['success' => $success]);
        exit;
    }
}
?>
