<?php
require_once __DIR__ . '/../app/utils/Auth.php';
require_once __DIR__ . '/../app/utils/Security.php';
require_once __DIR__ . '/../app/config/database.php';

Auth::requireRole('admin');
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete_user') {
        $userId = (int)$_POST['user_id'];
        $db = (new Database())->getConnection();
        
        $query = "DELETE FROM users WHERE id = :id AND role != 'admin'";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $userId);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
        exit;
    }
}
?>
