<?php

class AdminController extends Controller {

    private function checkAdmin() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            $this->redirect('/SECON/public/login');
        }
    }

    public function index() {
        $this->checkAdmin();
        $db = Database::getInstance()->getConnection();

        // Statistics
        $totalApplicants = $db->query("SELECT COUNT(*) FROM applicants")->fetchColumn();
        $totalApplications = $db->query("SELECT COUNT(*) FROM applications")->fetchColumn();
        $totalAdmitted = $db->query("SELECT COUNT(*) FROM applications WHERE status = 'admitted'")->fetchColumn(); // Corrected table for admitted status calculation based on standard status enum
        $totalSchools = $db->query("SELECT COUNT(*) FROM schools")->fetchColumn();

        // 1. Fetch All Users (Left Join to get profile info if exists)
        $usersStmt = $db->query("
            SELECT u.id, u.email, u.role, u.created_at, 
                   COALESCE(CONCAT(a.first_name, ' ', a.last_name), 'N/A') as name, 
                   COALESCE(a.phone, 'N/A') as phone
            FROM users u
            LEFT JOIN applicants a ON u.id = a.user_id
            ORDER BY u.created_at DESC
        ");
        $allUsers = $usersStmt->fetchAll(PDO::FETCH_ASSOC);

        // 2. Fetch All Applications
        $appsStmt = $db->query("
            SELECT a.id, a.status, a.applied_at, s.name as school_name, a.school_id, 
                   CONCAT(app.first_name, ' ', app.last_name) as student_name,
                   app.lga as catchment_area,
                   app.passport_photo,
                   COALESCE(r.score, 0) as exam_score,
                   r.result_document
            FROM applications a
            JOIN schools s ON a.school_id = s.id
            JOIN applicants app ON a.applicant_id = app.id
            LEFT JOIN results r ON r.applicant_id = app.id
            ORDER BY a.applied_at DESC
        ");
        $allApplications = $appsStmt->fetchAll(PDO::FETCH_ASSOC);

        // 3. Fetch All Schools
        $schoolsStmt = $db->query("SELECT * FROM schools");
        $allSchools = $schoolsStmt->fetchAll(PDO::FETCH_ASSOC);

        // 4. Fetch Exam Results
        $resultsStmt = $db->query("
            SELECT r.*, r.score as total,
                   CONCAT(app.first_name, ' ', app.last_name) as student_name
            FROM results r
            JOIN applicants app ON r.applicant_id = app.id
        ");
        $allExamResults = $resultsStmt->fetchAll(PDO::FETCH_ASSOC);

        // 5. Fetch School Credentials (Admin Only View)
        $msg = '';
        // Note: Joining schools with users to get credentials
        $credsStmt = $db->query("
            SELECT s.name as school_name, u.username, u.plain_password
            FROM schools s
            JOIN users u ON s.user_id = u.id
            WHERE u.role = 'school_admin'
        ");
        $schoolCredentials = $credsStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calculate School Capacities for Stats
        $totalCapacity = 0;
        foreach ($allSchools as $school) {
            $totalCapacity += $school['capacity'];
        }

        $this->view('admin/dashboard', [
            'title' => 'Super Administrator Portal - SECON',
            'stats' => [
                'totalUsers' => count($allUsers),
                'totalApplications' => $totalApplications,
                'admittedStudents' => $totalAdmitted,
                'totalSchools' => $totalSchools,
                'totalCapacity' => $totalCapacity,
                'pendingApplications' => $totalApplications - $totalAdmitted - $db->query("SELECT COUNT(*) FROM applications WHERE status = 'rejected'")->fetchColumn(),
                'rejectedApplications' => $db->query("SELECT COUNT(*) FROM applications WHERE status = 'rejected'")->fetchColumn()
            ],
            'allUsers' => $allUsers,
            'allApplications' => $allApplications,
            'allSchools' => $allSchools,
            'allExamResults' => $allExamResults,
            'schoolCredentials' => $schoolCredentials
        ]);
    }

    public function schools() {
        $this->checkAdmin();
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM schools");
        $schools = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Simple view output for now (could be a full CRUD page)
        echo "<pre>"; print_r($schools); echo "</pre>";
    }

    public function runAdmission() {
        $this->checkAdmin();
        $db = Database::getInstance()->getConnection();

        // ADMISSION ALGORITHM (Refined)
        $log = [];
        
        // 0. Reset Admissions (Optionally keep if auto-running only for cleared schools)
        // Note: With deadlines, we might NOT want to reset everyone if we are running incrementally.
        // But for consistency with previous request "process stops and algorithm calculates", let's assume valid run.
        $db->exec("DELETE FROM admissions");
        $db->exec("UPDATE applications SET status = 'pending'");

        // Fetch all Schools
        $stmt = $db->query("SELECT * FROM schools");
        $schools = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // --- PHASE 1: FIRST CHOICE ---
        foreach ($schools as $school) {
            // Check Deadline
            if (!empty($school['application_deadline']) && strtotime($school['application_deadline']) > time()) {
                 $log[] = "Skipping {$school['name']} (Deadline not yet passed)";
                 continue; // Skip open schools
            }
            $this->processAdmissionBatch($db, $school, '1', $log);
        }

        // --- PHASE 2: SECOND CHOICE (Fill remaining slots) ---
        foreach ($schools as $school) {
            // Check Deadline
            if (!empty($school['application_deadline']) && strtotime($school['application_deadline']) > time()) {
                 continue; // Skip open schools
            }
            $this->processAdmissionBatch($db, $school, '2', $log);
        }

        // Redirect back with message
        $this->redirect('/SECON/public/admin/dashboard?msg=' . urlencode(implode(' | ', $log)));
    }

    private function processAdmissionBatch($db, $school, $choiceLevel, &$log) {
        $capacity = $school['capacity'];
        $schoolId = $school['id'];
        $batchName = ($choiceLevel == '1') ? "1st Choice" : "2nd Choice";
        $catchmentLGA = $school['catchment_lga'];
        $cutoffMark = $school['cutoff_mark'];

        // Get current admitted count (relevant for Phase 2)
        $countStmt = $db->prepare("SELECT COUNT(*) FROM applications WHERE school_id = ? AND status = 'admitted'");
        $countStmt->execute([$schoolId]);
        $currentAdmitted = $countStmt->fetchColumn(); $slotsAvailable = $capacity - $currentAdmitted;

        if ($slotsAvailable <= 0) {
            $log[] = "{$school['name']} ($batchName): Full.";
            return;
        }

        // Fetch Candidates for this School & Choice Level
        // JOIN results for score.
        // MUST check if candiate is ALREADY admitted to another school (for Phase 2 especially)
        // Actually, for Phase 1, nobody is admitted yet if we reset. 
        // But generally, we should filter out anyone with status='admitted' in ANY application.
        // The safest way is to check the 'admissions' table or 'applications' table for this applicant.
        
        $sql = "
            SELECT a.id as application_id, a.applicant_id, app.lga, r.score
            FROM applications a
            JOIN applicants app ON a.applicant_id = app.id
            JOIN results r ON r.applicant_id = app.id
            WHERE a.school_id = :school_id 
              AND a.choice_level = :choice_level
              AND a.status = 'pending'
              AND r.score >= :cutoff
              AND NOT EXISTS (
                  SELECT 1 FROM applications other_app 
                  WHERE other_app.applicant_id = a.applicant_id 
                  AND other_app.status = 'admitted'
              )
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            'school_id' => $schoolId,
            'choice_level' => $choiceLevel,
            'cutoff' => $cutoffMark
        ]);
        $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Sort: Score DESC, Catchment Priority
        usort($applications, function($a, $b) use ($catchmentLGA) {
            if ($a['score'] == $b['score']) {
                $aInCatchment = (strcasecmp($a['lga'], $catchmentLGA) === 0);
                $bInCatchment = (strcasecmp($b['lga'], $catchmentLGA) === 0);
                if ($aInCatchment && !$bInCatchment) return -1;
                if (!$aInCatchment && $bInCatchment) return 1;
                return 0;
            }
            return ($a['score'] < $b['score']) ? 1 : -1;
        });

        // Select Top N
        $toAdmit = array_slice($applications, 0, $slotsAvailable);

        foreach ($toAdmit as $app) {
            // Admit
            $update = $db->prepare("UPDATE applications SET status = 'admitted' WHERE id = ?");
            $update->execute([$app['application_id']]);

            // Create Admission Record
            $insert = $db->prepare("INSERT INTO admissions (application_id) VALUES (?)");
            $insert->execute([$app['application_id']]);
        }

        if (count($toAdmit) > 0) {
            $log[] = "{$school['name']} ($batchName): Admitted " . count($toAdmit) . ".";
        }
    }

    public function updateSchool() {
        $this->checkAdmin();
        $db = Database::getInstance()->getConnection();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['school_id'];
            $capacity = $_POST['capacity'];
            $cutoff = $_POST['cutoff_mark'];
            $requirements = $_POST['requirements'];
            $deadline = !empty($_POST['deadline']) ? $_POST['deadline'] : null;

            // Handle Logo Upload
            $logoPath = null;
            if (isset($_FILES['school_logo']) && $_FILES['school_logo']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public/uploads/logos/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                
                $ext = pathinfo($_FILES['school_logo']['name'], PATHINFO_EXTENSION);
                $filename = 'school_' . $id . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['school_logo']['tmp_name'], $uploadDir . $filename)) {
                    $logoPath = 'uploads/logos/' . $filename;
                }
            }

            $sql = "UPDATE schools SET capacity = ?, cutoff_mark = ?, requirements = ?, application_deadline = ?";
            $params = [$capacity, $cutoff, $requirements, $deadline];
            
            if ($logoPath) {
                $sql .= ", logo = ?";
                $params[] = $logoPath;
            }
            
            $sql .= " WHERE id = ?";
            $params[] = $id;

            $stmt = $db->prepare($sql);
            if ($stmt->execute($params)) {
                $this->redirect('/SECON/public/admin/dashboard?msg=School updated successfully');
            } else {
                $this->redirect('/SECON/public/admin/dashboard?msg=Failed to update school');
            }
        }
    }

    public function storeSchool() {
        $this->checkAdmin();
        $db = Database::getInstance()->getConnection();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $capacity = $_POST['capacity'];
            $cutoff = $_POST['cutoff_mark'];
            $requirements = $_POST['requirements'];
            $deadline = !empty($_POST['deadline']) ? $_POST['deadline'] : null;
            $catchment = 'General';

            // Handle Logo Upload
            $logoPath = null;
            if (isset($_FILES['school_logo']) && $_FILES['school_logo']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public/uploads/logos/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                
                $ext = pathinfo($_FILES['school_logo']['name'], PATHINFO_EXTENSION);
                $filename = 'school_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['school_logo']['tmp_name'], $uploadDir . $filename)) {
                    $logoPath = 'uploads/logos/' . $filename;
                }
            }

            // Generate Credentials
            $username = 'SCH-' . strtoupper(substr(uniqid(), -5));
            $password = substr(str_shuffle('abcdefDEF123456!@#'), 0, 8);
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Create User Account (School Admin)
            try {
                $userStmt = $db->prepare("INSERT INTO users (username, password, plain_password, role) VALUES (?, ?, ?, 'school_admin')");
                $userStmt->execute([$username, $hashed_password, $password]);
                $userId = $db->lastInsertId();

                // Create School linked to User
                $stmt = $db->prepare("INSERT INTO schools (name, capacity, cutoff_mark, requirements, catchment_lga, address, application_deadline, logo, user_id) VALUES (?, ?, ?, ?, ?, 'Unknown Address', ?, ?, ?)");
                
                if ($stmt->execute([$name, $capacity, $cutoff, $requirements, $catchment, $deadline, $logoPath, $userId])) {
                     $msg = "School created! CREDENTIALS: Username: <b>$username</b> | Password: <b>$password</b>";
                    $this->redirect(BASE_URL . '/admin/dashboard?msg=' . urlencode($msg));
                } else {
                     // Rollback user if school fails
                     $db->prepare("DELETE FROM users WHERE id = ?")->execute([$userId]);
                    $this->redirect(BASE_URL . '/admin/dashboard?msg=Failed to create school');
                }
            } catch (PDOException $e) {
                 $this->redirect(BASE_URL . '/admin/dashboard?msg=Error creating credentials' . $e->getMessage());
            }
        }
    }

    public function admitApplication() {
        $this->checkAdmin();
        $db = Database::getInstance()->getConnection();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $applicationId = $_POST['application_id'];
            
            // Check current status
            $stmt = $db->prepare("SELECT status FROM applications WHERE id = ?");
            $stmt->execute([$applicationId]);
            $current = $stmt->fetchColumn();

            if ($current !== 'admitted') {
                $db->prepare("UPDATE applications SET status = 'admitted' WHERE id = ?")->execute([$applicationId]);
                // Add to admissions
                try {
                    $db->prepare("INSERT INTO admissions (application_id) VALUES (?)")->execute([$applicationId]);
                } catch (PDOException $e) { /* Ignore duplicate */ }
            }
            // Ideally also check if they are admitted elsewhere and clear that? For now simple switch.
            
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/admin/dashboard?msg=Application Admitted');
        }
    }

    public function rejectApplication() {
        $this->checkAdmin();
        $db = Database::getInstance()->getConnection();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $applicationId = $_POST['application_id'];
            
            // Allow rejection
            $db->prepare("UPDATE applications SET status = 'rejected' WHERE id = ?")->execute([$applicationId]);
            
            // Remove from admissions if present
            $db->prepare("DELETE FROM admissions WHERE application_id = ?")->execute([$applicationId]);
            
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/admin/dashboard?msg=Application Rejected. Student can re-apply/update.');
    }
    }
    public function exportReport() {
        $this->checkAdmin();
        $db = Database::getInstance()->getConnection();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = $_POST['status'];
            $sortBy = $_POST['sort_by'];
            $schoolId = $_POST['school_id'];
            $lga = trim($_POST['lga']);

            // Base Query
            $sql = "
                SELECT 
                    a.id as App_ID,
                    CONCAT(app.first_name, ' ', app.last_name) as Student_Name,
                    app.phone as Phone,
                    app.lga as LGA,
                    s.name as School_Applied,
                    a.choice_level as Choice,
                    COALESCE(r.score, 0) as Score,
                    a.status as Status,
                    a.applied_at as Date_Applied
                FROM applications a
                JOIN schools s ON a.school_id = s.id
                JOIN applicants app ON a.applicant_id = app.id
                LEFT JOIN results r ON r.applicant_id = app.id
                WHERE 1=1
            ";
            $params = [];

            // Filter: Status
            if ($status !== 'all') {
                $sql .= " AND a.status = ?";
                $params[] = $status;
            }

            // Filter: School
            if ($schoolId !== 'all') {
                $sql .= " AND a.school_id = ?";
                $params[] = $schoolId;
            }

            // Filter: LGA
            if (!empty($lga)) {
                $sql .= " AND app.lga LIKE ?";
                $params[] = "%$lga%";
            }

            // Sorting
            switch ($sortBy) {
                case 'score_desc': $sql .= " ORDER BY r.score DESC"; break;
                case 'score_asc': $sql .= " ORDER BY r.score ASC"; break;
                case 'name_asc': $sql .= " ORDER BY Student_Name ASC"; break;
                case 'school_name': $sql .= " ORDER BY s.name ASC"; break;
                case 'date_desc': $sql .= " ORDER BY a.applied_at DESC"; break;
                default: $sql .= " ORDER BY a.applied_at DESC";
            }

            // Fetch Data
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Export CSV
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="secon_report_' . date('Y-m-d_H-i') . '.csv"');
            
            $output = fopen('php://output', 'w');
            if (count($data) > 0) {
                // Add Header
                fputcsv($output, array_keys($data[0]));
                // Add Rows
                foreach ($data as $row) {
                    fputcsv($output, $row);
                }
            } else {
                fputcsv($output, ['No records found for selected criteria']);
            }
            fclose($output);
            exit();
        }
    }

    public function exportReportPdf() {
        $this->checkAdmin();
        $db = Database::getInstance()->getConnection();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = $_POST['status'];
            $sortBy = $_POST['sort_by'];
            $schoolId = $_POST['school_id'];
            $lga = trim($_POST['lga']);

            // Fetch School Info if filtered
            $schoolInfo = null;
            if ($schoolId !== 'all') {
                $stmt = $db->prepare("SELECT * FROM schools WHERE id = ?");
                $stmt->execute([$schoolId]);
                $schoolInfo = $stmt->fetch(PDO::FETCH_ASSOC);
            }

            // Report Data Query (reuse logic or refactor, copying for safety)
            $sql = "
                SELECT 
                    CONCAT(app.first_name, ' ', app.last_name) as Student_Name,
                    app.phone as Phone,
                    app.lga as LGA,
                    s.name as School_Applied,
                    a.choice_level as Choice,
                    COALESCE(r.score, 0) as Score,
                    a.status as Status,
                    a.applied_at as Date_Applied
                FROM applications a
                JOIN schools s ON a.school_id = s.id
                JOIN applicants app ON a.applicant_id = app.id
                LEFT JOIN results r ON r.applicant_id = app.id
                WHERE 1=1
            ";
            $params = [];

            if ($status !== 'all') { $sql .= " AND a.status = ?"; $params[] = $status; }
            if ($schoolId !== 'all') { $sql .= " AND a.school_id = ?"; $params[] = $schoolId; }
            if (!empty($lga)) { $sql .= " AND app.lga LIKE ?"; $params[] = "%$lga%"; }

            // Sorting
            switch ($sortBy) {
                case 'score_desc': $sql .= " ORDER BY r.score DESC"; break;
                case 'score_asc': $sql .= " ORDER BY r.score ASC"; break;
                case 'name_asc': $sql .= " ORDER BY Student_Name ASC"; break;
                case 'school_name': $sql .= " ORDER BY s.name ASC"; break;
                case 'date_desc': $sql .= " ORDER BY a.applied_at DESC"; break;
                default: $sql .= " ORDER BY r.score DESC";
            }

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Render Print View
            require_once '../app/Views/admin/report_print.php';
        }
    }

    public function suspendSchool() {
        $this->checkAdmin();
        $db = Database::getInstance()->getConnection();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $schoolId = $_POST['school_id'];
            $newStatus = $_POST['status']; // 'active' or 'suspended'

            $stmt = $db->prepare("UPDATE schools SET status = ? WHERE id = ?");
            if ($stmt->execute([$newStatus, $schoolId])) {
                $msg = ($newStatus === 'suspended') ? 'School suspended successfully' : 'School reactivated successfully';
                $this->redirect(BASE_URL . '/admin/dashboard?msg=' . urlencode($msg));
            } else {
                $this->redirect(BASE_URL . '/admin/dashboard?msg=Failed to update school status');
            }
        }
    }

    public function deleteSchool() {
        $this->checkAdmin();
        $db = Database::getInstance()->getConnection();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $schoolId = $_POST['school_id'];
            $userId = $_POST['user_id'];

            // Delete specific school 
            // Note: DB cascades might be needed, or manual cleanup.
            // For now, simple delete. Applications might be orphaned if no FK cascade.
            // Let's assume basic deletion first.
            $stmt = $db->prepare("DELETE FROM schools WHERE id = ?");
            if ($stmt->execute([$schoolId])) {
                if ($userId) {
                    $db->prepare("DELETE FROM users WHERE id = ?")->execute([$userId]);
                }
                $this->redirect(BASE_URL . '/admin/dashboard?msg=School deleted successfully');
            } else {
                $this->redirect(BASE_URL . '/admin/dashboard?msg=Failed to delete school');
            }
        }
    }
}
