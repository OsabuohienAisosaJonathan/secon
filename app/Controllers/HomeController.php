<?php

class HomeController extends Controller {
    public function index() {
        $db = Database::getInstance()->getConnection();
        
        // Fetch schools with upcoming deadlines
        $stmt = $db->query("SELECT * FROM schools WHERE application_deadline IS NOT NULL AND application_deadline > NOW() ORDER BY application_deadline ASC LIMIT 4");
        $upcomingDeadlines = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('home', [
            'title' => 'Welcome to SECON',
            'upcomingDeadlines' => $upcomingDeadlines
        ]);
    }
}
