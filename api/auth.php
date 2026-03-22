<?php
require_once __DIR__ . '/../app/utils/Auth.php';
require_once __DIR__ . '/../app/utils/Security.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

Auth::startSession();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !Security::verifyCSRFToken($_POST['csrf_token'])) {
        header("Location: /gym/auth.php?error=csrf");
        exit();
    }

    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $authController = new AuthController();

    if ($action === 'login') {
        $email = Security::sanitizeInput($_POST['email']);
        $password = $_POST['password'];

        $authController->login($email, $password);
    } 
    elseif ($action === 'register') {
        $name = Security::sanitizeInput($_POST['name']);
        $email = Security::sanitizeInput($_POST['email']);
        $password = $_POST['password'];
        $phone = Security::sanitizeInput($_POST['phone'] ?? '');
        $education = Security::sanitizeInput($_POST['education'] ?? '');
        $course_selection = Security::sanitizeInput($_POST['course_selection'] ?? '');
        $source = Security::sanitizeInput($_POST['source'] ?? '');
        $referral_details = Security::sanitizeInput($_POST['referral_details'] ?? '');

        $authController->register($name, $email, $password, $phone, $education, $course_selection, $source, $referral_details);
    } 
    else {
        header("Location: /gym/index.php");
        exit();
    }

} elseif (isset($_GET['action']) && $_GET['action'] == 'logout') {
    $authController = new AuthController();
    $authController->logout();
} else {
    header("Location: /gym/auth.php");
    exit();
}
?>
