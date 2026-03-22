<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $name;
    public $email;
    public $password;
    public $role;
    
    // New AME fields
    public $phone;
    public $education;
    public $course_selection;
    public $source;
    public $referral_details;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function findByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (name, email, password, role, phone, education, course_selection, source, referral_details) 
                  VALUES (:name, :email, :password, :role, :phone, :education, :course_selection, :source, :referral_details)";
        $stmt = $this->conn->prepare($query);

        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone ?? ''));
        $this->education = htmlspecialchars(strip_tags($this->education ?? ''));
        $this->course_selection = htmlspecialchars(strip_tags($this->course_selection ?? ''));
        $this->source = htmlspecialchars(strip_tags($this->source ?? ''));
        $this->referral_details = htmlspecialchars(strip_tags($this->referral_details ?? ''));
        
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":role", $this->role);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":education", $this->education);
        $stmt->bindParam(":course_selection", $this->course_selection);
        $stmt->bindParam(":source", $this->source);
        $stmt->bindParam(":referral_details", $this->referral_details);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getUserStats($userId) {
        // Mock method to get active programs, workouts completed, etc.
        $query = "SELECT COUNT(*) as workouts_completed FROM workouts WHERE user_id = :id AND status = 'completed'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        $workouts = $stmt->fetch(PDO::FETCH_ASSOC)['workouts_completed'];

        $query = "SELECT current_weight FROM progress_tracking WHERE user_id = :id ORDER BY recorded_on DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        $weight_result = $stmt->fetch(PDO::FETCH_ASSOC);
        $weight = $weight_result ? $weight_result['current_weight'] : 0;

        return [
            'workouts' => $workouts,
            'weight' => $weight,
            'streak' => rand(2,10) // Mocking streak
        ];
    }
}
?>
