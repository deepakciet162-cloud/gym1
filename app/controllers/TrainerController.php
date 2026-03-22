<?php
require_once __DIR__ . '/../models/Trainer.php';

class TrainerController {
    public function getDashboardData($trainerId) {
        $trainerModel = new Trainer();
        try {
            $clients = $trainerModel->getActiveClients($trainerId);
            $recentWorkouts = $trainerModel->getRecentWorkoutsAssigned($trainerId);
            return [
                'clients' => $clients,
                'recentWorkouts' => $recentWorkouts
            ];
        } catch(Exception $e) {
            return [
                'clients' => [],
                'recentWorkouts' => []
            ];
        }
    }

    public function assignNewWorkout($userId, $trainerId, $title, $details, $date) {
        $trainerModel = new Trainer();
        return $trainerModel->assignWorkout($userId, $trainerId, $title, $details, $date);
    }
}
?>
