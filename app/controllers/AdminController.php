<?php
require_once __DIR__ . '/../models/Admin.php';

class AdminController {
    public function getDashboardData() {
        $adminModel = new Admin();
        try {
            return [
                'stats' => $adminModel->getSystemStats(),
                'transactions' => $adminModel->getRecentTransactions(),
                'annualRevenue' => $adminModel->getAnnualRevenue()
            ];
        } catch(Exception $e) {
            return [
                'stats' => ['total_mrr' => 0, 'active_members' => 0, 'avg_retention' => 0, 'churn_rate' => 0],
                'transactions' => [],
                'annualRevenue' => array_fill(0, 12, 0)
            ];
        }
    }
}
?>
