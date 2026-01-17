<?php

class ApplicationController extends Controller {

    public function create() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/SECON/public/login');
        }

        $db = Database::getInstance()->getConnection();
        
        // Fetch Schools for Dropdown
        $stmt = $db->query("SELECT * FROM schools");
        $schools = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch User Profile if exists
        $stmt = $db->prepare("SELECT * FROM applicants WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $_SESSION['user_id']]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->view('application/create', [
            'title' => 'Apply - SECON',
            'schools' => $schools,
            'profile' => $profile
        ]);
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/SECON/public/login');
        }

        $db = Database::getInstance()->getConnection();
        $userId = $_SESSION['user_id'];

        // 1. Save/Update Profile
        $firstName = $_POST['first_name'];
        $lastName = $_POST['last_name'];
        $dob = $_POST['dob'];
        $address = $_POST['address'];
        $state = $_POST['state'];
        $lga = $_POST['lga'];
        $phone = $_POST['phone'];
        $examScore = $_POST['exam_score'];
        $examScore = $_POST['exam_score'];

        // --- Handle File Uploads ---
        $uploadDirBase = __DIR__ . '/../../public/uploads/';
        if (!is_dir($uploadDirBase)) mkdir($uploadDirBase, 0777, true);
        
        $passportDir = $uploadDirBase . 'passports/';
        if (!is_dir($passportDir)) mkdir($passportDir, 0777, true);

        $resultsDir = $uploadDirBase . 'results/';
        if (!is_dir($resultsDir)) mkdir($resultsDir, 0777, true);

        $passportPath = null;
        if (isset($_FILES['passport_photo']) && $_FILES['passport_photo']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['passport_photo']['name'], PATHINFO_EXTENSION);
            $filename = 'passport_' . $userId . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['passport_photo']['tmp_name'], $passportDir . $filename)) {
                $passportPath = 'uploads/passports/' . $filename;
            }
        }

        $resultPath = null;
        if (isset($_FILES['result_document']) && $_FILES['result_document']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['result_document']['name'], PATHINFO_EXTENSION);
            $filename = 'result_' . $userId . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['result_document']['tmp_name'], $resultsDir . $filename)) {
                $resultPath = 'uploads/results/' . $filename;
            }
        }

        // Check if applicant exists
        $stmt = $db->prepare("SELECT id FROM applicants WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        $applicant = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($applicant) {
            $applicantId = $applicant['id'];
            
            // Check if already submitted a valid application (Prevent Re-application unless rejected)
            $checkApp = $db->prepare("SELECT id, status FROM applications WHERE applicant_id = ? AND status != 'rejected'");
            $checkApp->execute([$applicantId]);
            if ($checkApp->fetch()) {
                 $this->redirect('/SECON/public/dashboard?error=' . urlencode('You have already submitted an application. Re-application is not allowed unless your previous application was rejected.'));
                 return;
            }

            // Update
            $sql = "UPDATE applicants SET first_name=?, last_name=?, date_of_birth=?, address=?, state_of_origin=?, lga=?, phone=?";
            $params = [$firstName, $lastName, $dob, $address, $state, $lga, $phone];
            
            if ($passportPath) {
                $sql .= ", passport_photo=?";
                $params[] = $passportPath;
            }
            
            $sql .= " WHERE id=?";
            $params[] = $applicantId;

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
        } else {
            // Insert
            $sql = "INSERT INTO applicants (user_id, first_name, last_name, date_of_birth, address, state_of_origin, lga, phone, passport_photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$userId, $firstName, $lastName, $dob, $address, $state, $lga, $phone, $passportPath]);
            $applicantId = $db->lastInsertId();
        }

        // 2. Insert Exam Result (Simulated)
        // Check if result exists
        $stmt = $db->prepare("SELECT id FROM results WHERE applicant_id = ?");
        $stmt->execute([$applicantId]);
        if (!$stmt->fetch()) {
             $stmt = $db->prepare("INSERT INTO results (applicant_id, score, exam_date, result_document) VALUES (?, ?, NOW(), ?)");
             $stmt->execute([$applicantId, $examScore, $resultPath]);
        } else {
             // Optional: Update if exists? For now assume one entry
             if ($resultPath) {
                 $stmt = $db->prepare("UPDATE results SET result_document = ? WHERE applicant_id = ?");
                 $stmt->execute([$resultPath, $applicantId]);
             }
        }

        // 3. Create Applications (First and Second Choice)
        $choices = [
            1 => ['id_key' => 'school_id_1', 'other_key' => 'other_school_name_1'],
            2 => ['id_key' => 'school_id_2', 'other_key' => 'other_school_name_2']
        ];

        foreach ($choices as $level => $keys) {
            $schoolId = $_POST[$keys['id_key']];
            $otherName = isset($_POST[$keys['other_key']]) ? trim($_POST[$keys['other_key']]) : '';
            $finalSchoolId = $schoolId;

            // Handle "Others"
            if ($schoolId === 'others') {
                if (!empty($otherName)) {
                    // Check if school already exists by name
                    $stmt = $db->prepare("SELECT id FROM schools WHERE name = ?");
                    $stmt->execute([$otherName]);
                    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($existing) {
                        $finalSchoolId = $existing['id'];
                    } else {
                        // Create new school
                        $stmt = $db->prepare("INSERT INTO schools (name, address, catchment_lga, capacity) VALUES (?, 'Unknown Address', 'General', 50)");
                        $stmt->execute([$otherName]);
                        $finalSchoolId = $db->lastInsertId();
                    }
                } else {
                    $this->redirect('/SECON/public/dashboard?error=' . urlencode('Please specify the school name for Choice ' . $level));
                    return;
                }
            }

            // Check Deadline for the selected school
            $checkSch = $db->prepare("SELECT name, application_deadline FROM schools WHERE id = ?");
            $checkSch->execute([$finalSchoolId]);
            $sch = $checkSch->fetch();
            
            if ($sch && !empty($sch['application_deadline']) && strtotime($sch['application_deadline']) < time()) {
                 $this->redirect('/SECON/public/dashboard?error=' . urlencode("Application for {$sch['name']} is closed. Deadline passed."));
                 return;
            }

            // Delete potential existing choice for this level (Update logic)
            $stmt = $db->prepare("DELETE FROM applications WHERE applicant_id = ? AND choice_level = ?");
            $stmt->execute([$applicantId, (string)$level]);

            // Insert
            $stmt = $db->prepare("INSERT INTO applications (applicant_id, school_id, choice_level) VALUES (?, ?, ?)");
            $stmt->execute([$applicantId, $finalSchoolId, (string)$level]);
        }

        $this->redirect('/SECON/public/dashboard?msg=' . urlencode('Application submitted successfully!'));
    }
}
