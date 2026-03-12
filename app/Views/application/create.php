<?php require_once '../app/Views/layout/header.php'; ?>

<div class="container">
    <div class="form-container" style="max-width: 800px;">
        <h2>School Admission Application</h2>
        <p>Please fill out your details and select a school.</p>
        
        <form action="<?= BASE_URL ?>/apply" method="POST">
            
            <h3 style="margin-top: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Personal Information</h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" class="form-control" value="<?php echo $profile['first_name'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" class="form-control" value="<?php echo $profile['last_name'] ?? ''; ?>" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" class="form-control" value="<?php echo $profile['date_of_birth'] ?? ''; ?>" required>
                </div>
                <!-- Simulated Exam Score for Prototype -->
                <div class="form-group">
                    <label>Entrance Exam Score (0-100)</label>
                    <input type="number" name="exam_score" class="form-control" min="0" max="100" required placeholder="Enter obtained score">
                </div>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" class="form-control" required><?php echo $profile['address'] ?? ''; ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>State of Origin</label>
                    <input type="text" name="state" class="form-control" value="<?php echo $profile['state_of_origin'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>LGA (Local Government Area)</label>
                    <input type="text" name="lga" class="form-control" value="<?php echo $profile['lga'] ?? ''; ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?php echo $profile['phone'] ?? ''; ?>" required>
            </div>

            <h3 style="margin-top: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">School Selection</h3>

            <div class="form-group">
                <label>Select School</label>
                <select name="school_id" id="schoolSelect" class="form-control" onchange="toggleOtherSchool()" required>
                    <option value="">-- Select a School --</option>
                    <?php foreach ($schools as $school): ?>
                        <option value="<?php echo $school['id']; ?>">
                            <?php echo htmlspecialchars($school['name']); ?> (Catchment: <?php echo htmlspecialchars($school['catchment_lga']); ?>)
                        </option>
                    <?php endforeach; ?>
                    <option value="others">Others (Enter Name)</option>
                </select>
            </div>

            <div class="form-group" id="otherSchoolGroup" style="display: none;">
                <label>Enter School Name</label>
                <input type="text" name="other_school_name" class="form-control" placeholder="Type the name of the school">
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 20px;">Submit Application</button>
        </form>
    </div>
</div>

<script>
function toggleOtherSchool() {
    var select = document.getElementById('schoolSelect');
    var otherGroup = document.getElementById('otherSchoolGroup');
    if (select.value === 'others') {
        otherGroup.style.display = 'block';
    } else {
        otherGroup.style.display = 'none';
    }
}
</script>

<?php require_once '../app/Views/layout/footer.php'; ?>
