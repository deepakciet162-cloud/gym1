<?php
require_once __DIR__ . '/../config/database.php';

class Admin {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getSystemStats() {
        $stats = [
            'total_mrr' => 0,
            'active_members' => 0,
            'avg_retention' => 94, // Mocked percentage
            'churn_rate' => 2.4     // Mocked percentage
        ];

        // Total MRR
        $query = "SELECT SUM(amount) as mrr FROM payments WHERE status = 'completed' AND MONTH(payment_date) = MONTH(CURRENT_DATE())";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $mrrRes = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['total_mrr'] = $mrrRes['mrr'] ? number_format($mrrRes['mrr'], 2) : "0.00";

        // Active Members
        $query = "SELECT COUNT(*) as members FROM enrollments WHERE status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['active_members'] = $stmt->fetch(PDO::FETCH_ASSOC)['members'];

        return $stats;
    }

    public function getRecentTransactions($limit = 5) {
        $query = "
            SELECT p.amount, p.status, p.payment_date, u.name, c.title as plan
            FROM payments p
            JOIN users u ON p.user_id = u.id
            LEFT JOIN enrollments e ON e.user_id = u.id
            LEFT JOIN courses c ON e.course_id = c.id
            ORDER BY p.payment_date DESC
            LIMIT :limit
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAnnualRevenue() {
        $query = "
            SELECT MONTH(payment_date) as month, SUM(amount) as total 
            FROM payments 
            WHERE YEAR(payment_date) = YEAR(CURRENT_DATE()) AND status = 'completed'
            GROUP BY MONTH(payment_date)
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $months = array_fill(1, 12, 0);
        foreach($results as $row) {
            $months[$row['month']] = (int)$row['total'];
        }
        return array_values($months);
    }
}
?>
