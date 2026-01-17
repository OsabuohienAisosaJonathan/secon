<?php

class SchoolController extends Controller {

    private function checkSchoolAdmin() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'school_admin') {
            $this->redirect('/SECON/public/login');
        }
    }

    public function dashboard() {
        $this->checkSchoolAdmin();
        $db = Database::getInstance()->getConnection();
        $userId = $_SESSION['user_id'];

        // Get School Details for this User
        $stmt = $db->prepare("SELECT * FROM schools WHERE user_id = ?");
        $stmt->execute([$userId]);
        $school = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$school) {
            echo "School account not linked correctly.";
            return;
        }

        // Fetch Admitted Students for THIS School
        // Include Phone, Photo, Score
        $sql = "
            SELECT 
                a.id as application_id,
                CONCAT(app.first_name, ' ', app.last_name) as student_name,
                app.phone,
                app.photo, -- Ensure this matches 'passport_photo' column if named differently in joins
                app.passport_photo,
                app.lga,
                r.score,
                a.choice_level,
                a.status
            FROM applications a
            JOIN applicants app ON a.applicant_id = app.id
            LEFT JOIN results r ON r.applicant_id = app.id
            WHERE a.school_id = ? 
              AND a.status = 'admitted'
            ORDER BY app.first_name ASC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([$school['id']]);
        $admittedStudents = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('school/dashboard', [
            'school' => $school,
            'students' => $admittedStudents,
            'title' => $school['name'] . ' - Portal'
        ]);
    }
}
?>
