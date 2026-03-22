<?php
require_once __DIR__ . '/../config/database.php';

class Trainer {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getActiveClients($trainerId) {
        $query = "
            SELECT u.id, u.name, u.email, p.goal, p.weight, p.avatar 
            FROM users u
            JOIN profiles p ON u.id = p.user_id
            JOIN enrollments e ON u.id = e.user_id
            JOIN courses c ON e.course_id = c.id
            WHERE c.trainer_id = :trainer_id AND e.status = 'active'
            GROUP BY u.id
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':trainer_id', $trainerId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function assignWorkout($userId, $trainerId, $title, $details, $date) {
        $query = "INSERT INTO workouts (user_id, trainer_id, title, details, scheduled_date) VALUES (:uid, :tid, :title, :details, :date)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $userId);
        $stmt->bindParam(':tid', $trainerId);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':details', $details);
        $stmt->bindParam(':date', $date);
        return $stmt->execute();
    }

    public function getRecentWorkoutsAssigned($trainerId, $limit = 5) {
        $query = "SELECT title, scheduled_date, status, users.name as client_name 
                  FROM workouts 
                  JOIN users ON workouts.user_id = users.id 
                  WHERE trainer_id = :tid 
                  ORDER BY scheduled_date DESC LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':tid', $trainerId);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
