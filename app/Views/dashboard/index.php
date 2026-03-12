<?php require_once '../app/Views/layout/header.php'; ?>

<div class="bg-white rounded-lg shadow-lg">
    <div class="border-b">
        <div class="flex">
            <button
                onclick="switchTab('apply')"
                id="tab-btn-apply"
                class="px-6 py-4 font-semibold border-b-2 border-indigo-600 text-indigo-600 focus:outline-none"
            >
                New Application
            </button>
            <button
                onclick="switchTab('status')"
                id="tab-btn-status"
                class="px-6 py-4 font-semibold text-gray-600 hover:text-indigo-600 focus:outline-none"
            >
                Application Status
            </button>
        </div>
    </div>

    <div class="p-8">
        <!-- New Application Tab -->
        <div id="tab-content-apply" class="block">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Submit Admission Application</h3>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?php echo htmlspecialchars($_GET['error']); ?></span>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['msg'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?php echo htmlspecialchars($_GET['msg']); ?></span>
                </div>
            <?php endif; ?>

            <?php 
                $hasActiveApp = false;
                $hasRejectedApp = false;
                foreach ($applications as $app) {
                    if ($app['status'] === 'pending' || $app['status'] === 'admitted') {
                        $hasActiveApp = true;
                    }
                    if ($app['status'] === 'rejected') {
                        $hasRejectedApp = true;
                    }
                }
            ?>

            <?php if ($hasActiveApp): ?>
                <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-r-lg mb-6">
                    <div class="flex items-center">
                        <i data-lucide="check-circle" class="text-blue-500 w-8 h-8 mr-4"></i>
                        <div>
                            <p class="font-bold text-blue-900 text-lg">Application Submitted</p>
                            <p class="text-blue-700">You have already submitted your application. You can track your status in the "Application Status" tab.</p>
                        </div>
                    </div>
                    <button onclick="switchTab('status')" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">View Status</button>
                </div>
            <?php else: ?>
                <?php if ($hasRejectedApp): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 p-6 rounded-r-lg mb-6">
                        <div class="flex items-center">
                            <i data-lucide="alert-circle" class="text-red-500 w-8 h-8 mr-4"></i>
                            <div>
                                <p class="font-bold text-red-900 text-lg">Application Rejected</p>
                                <p class="text-red-700">Your previous application was rejected. Please review your details and <b>re-upload the correct Valid Documents</b> below to apply again.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?= BASE_URL ?>/apply" method="POST" enctype="multipart/form-data">
                    <div class="grid md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                            <input type="text" name="first_name" required value="<?php echo htmlspecialchars($profile['first_name'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                            <input type="text" name="last_name" required value="<?php echo htmlspecialchars($profile['last_name'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                    </div>
    
                    <div class="grid md:grid-cols-2 gap-4 mb-4">
                         <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                            <input type="date" name="dob" required value="<?php echo htmlspecialchars($profile['date_of_birth'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                            <input type="tel" name="phone" required value="<?php echo htmlspecialchars($profile['phone'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                    </div>
    
                     <div class="grid md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">State of Origin</label>
                            <input type="text" name="state" required value="<?php echo htmlspecialchars($profile['state_of_origin'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">LGA</label>
                            <input type="text" name="lga" required value="<?php echo htmlspecialchars($profile['lga'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                    </div>
    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                        <textarea name="address" rows="2" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"><?php echo htmlspecialchars($profile['address'] ?? ''); ?></textarea>
                    </div>
    
                    <div class="grid md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Entrance Exam Score</label>
                            <input type="number" name="exam_score" required min="0" max="400" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Enter Score">
                        </div>
                        <div class="col-span-2">
                             <h4 class="font-semibold text-gray-700 mb-2 mt-2">School Selection</h4>
                        </div>
    
                         <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First School Choice</label>
                            <select name="school_id_1" required onchange="toggleOthers(this, 'others_1_container')" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                <option value="">Select First Choice</option>
                                <?php foreach ($schools as $school): ?>
                                    <?php 
                                        $isClosed = !empty($school['application_deadline']) && strtotime($school['application_deadline']) < time();
                                        $deadlineText = $isClosed ? " (Closed)" : "";
                                        $deadlineDate = !empty($school['application_deadline']) ? " - Deadline: " . date('M d, h:i A', strtotime($school['application_deadline'])) : "";
                                    ?>
                                    <option value="<?php echo $school['id']; ?>" <?php echo $isClosed ? 'disabled' : ''; ?>>
                                        <?php echo htmlspecialchars($school['name']) . $deadlineText . ($isClosed ? "" : $deadlineDate); ?>
                                    </option>
                                <?php endforeach; ?>
                                <option value="others">Others (Specify)</option>
                            </select>
                            <div id="others_1_container" class="hidden mt-2">
                                 <input type="text" name="other_school_name_1" placeholder="Enter School Name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none bg-indigo-50">
                            </div>
                        </div>
    
                         <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Second School Choice</label>
                            <select name="school_id_2" required onchange="toggleOthers(this, 'others_2_container')" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                <option value="">Select Second Choice</option>
                                <?php foreach ($schools as $school): ?>
                                    <?php 
                                        $isClosed = !empty($school['application_deadline']) && strtotime($school['application_deadline']) < time();
                                        $deadlineText = $isClosed ? " (Closed)" : "";
                                    ?>
                                    <option value="<?php echo $school['id']; ?>" <?php echo $isClosed ? 'disabled' : ''; ?>>
                                        <?php echo htmlspecialchars($school['name']) . $deadlineText; ?>
                                    </option>
                                <?php endforeach; ?>
                                <option value="others">Others (Specify)</option>
                            </select>
                            <div id="others_2_container" class="hidden mt-2">
                                 <input type="text" name="other_school_name_2" placeholder="Enter School Name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none bg-indigo-50">
                            </div>
                        </div>
                    </div>
    
                     <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Passport Photo</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:bg-gray-50 transition-colors">
                                <i data-lucide="camera" class="mx-auto text-gray-400 mb-2 w-8 h-8"></i>
                                <input type="file" name="passport_photo" accept="image/*" required class="hidden" id="passport_photo" onchange="previewFile(this, 'passport_preview')">
                                <label for="passport_photo" class="cursor-pointer text-indigo-600 hover:underline block">
                                    Upload Passport
                                </label>
                                <p class="text-xs text-gray-500 mt-1">JPG, PNG (Max 2MB)</p>
                                <p id="passport_preview" class="text-xs text-green-600 mt-2 font-semibold"></p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Entrance Exam Result</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:bg-gray-50 transition-colors">
                                <i data-lucide="file-check" class="mx-auto text-gray-400 mb-2 w-8 h-8"></i>
                                <input type="file" name="result_document" accept=".pdf,image/*" required class="hidden" id="result_document" onchange="previewFile(this, 'result_preview')">
                                <label for="result_document" class="cursor-pointer text-indigo-600 hover:underline block">
                                    Upload Result
                                </label>
                                <p class="text-xs text-gray-500 mt-1">PDF, JPG, PNG (Max 5MB)</p>
                                <p id="result_preview" class="text-xs text-green-600 mt-2 font-semibold"></p>
                            </div>
                        </div>
                    </div>
    
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold transition-colors">
                        Submit Application
                    </button>
                </form>
            <?php endif; ?>
        </div>
        </div>

        <!-- Application Status Tab -->
        <div id="tab-content-status" class="hidden">
            <h3 class="text-xl font-bold text-gray-800 mb-6">My Applications</h3>
            <?php if (empty($applications)): ?>
                <div class="text-center py-12 text-gray-500">
                    <i data-lucide="file-text" class="mx-auto mb-4 w-12 h-12"></i>
                    <p>No applications submitted yet</p>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($applications as $app): ?>
                        <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h4 class="font-semibold text-lg"><?php echo htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']); ?></h4>
                                    <p class="text-sm text-gray-800 font-medium">
                                        <?php echo ($app['choice_level'] == '1') ? '1st Choice' : '2nd Choice'; ?>: 
                                        <span class="font-normal text-gray-600"><?php echo htmlspecialchars($app['school_name']); ?></span>
                                    </p>
                                </div>
                                <span class="<?php 
                                    echo $app['status'] === 'admitted' ? 'bg-green-100 text-green-800' : 
                                        ($app['status'] === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'); 
                                    ?> px-3 py-1 rounded-full text-sm font-semibold uppercase">
                                    <?php echo htmlspecialchars($app['status']); ?>
                                </span>
                            </div>
                            <div class="text-sm text-gray-600">
                                <p>Submitted: <?php echo date('M d, Y', strtotime($app['applied_at'])); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function switchTab(tabName) {
        // Tabs
        document.getElementById('tab-btn-apply').className = tabName === 'apply' 
            ? 'px-6 py-4 font-semibold border-b-2 border-indigo-600 text-indigo-600 focus:outline-none'
            : 'px-6 py-4 font-semibold text-gray-600 hover:text-indigo-600 focus:outline-none';
            
        document.getElementById('tab-btn-status').className = tabName === 'status' 
            ? 'px-6 py-4 font-semibold border-b-2 border-indigo-600 text-indigo-600 focus:outline-none'
            : 'px-6 py-4 font-semibold text-gray-600 hover:text-indigo-600 focus:outline-none';

        // Content
        document.getElementById('tab-content-apply').className = tabName === 'apply' ? 'block' : 'hidden';
        document.getElementById('tab-content-status').className = tabName === 'status' ? 'block' : 'hidden';
        
        // Refresh icons if needed (sometimes dynamic display affects svg rendering, but Lucide script runs on load)
        if(window.lucide) lucide.createIcons();
    }
    function toggleOthers(select, containerId) {
        const container = document.getElementById(containerId);
        if (select.value === 'others') {
            container.classList.remove('hidden');
            container.querySelector('input').required = true;
        } else {
            container.classList.add('hidden');
            container.querySelector('input').required = false;
        }
    }

    function previewFile(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            preview.textContent = "Selected: " + input.files[0].name;
        } else {
            preview.textContent = "";
        }
    }
</script>

<?php require_once '../app/Views/layout/footer.php'; ?>
