<?php

class DashboardController extends Controller {

    public function index() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
            $this->redirect('/SECON/public/login');
        }

        $userId = $_SESSION['user_id'];
        $db = Database::getInstance()->getConnection();

        // Check if profile exists
        $stmt = $db->prepare("SELECT * FROM applicants WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);

        $applications = [];
        if ($profile) {
            // Get Applications
            $stmt = $db->prepare("
                SELECT a.*, s.name as school_name 
                FROM applications a 
                JOIN schools s ON a.school_id = s.id 
                WHERE a.applicant_id = :applicant_id
            ");
            $stmt->execute(['applicant_id' => $profile['id']]);
            $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Fetch Schools for the Application Form (Tab 1)
        $stmt = $db->query("SELECT * FROM schools");
        $schools = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('dashboard/index', [
            'title' => 'My Dashboard - SECON',
            'profile' => $profile,
            'applications' => $applications,
            'schools' => $schools
        ]);
    }
}
