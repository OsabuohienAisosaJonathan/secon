<?php require_once '../app/Views/layout/header.php'; ?>

<div class="bg-white rounded-lg shadow-lg">
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white p-6 rounded-t-lg">
        <h2 class="text-2xl font-bold mb-2">Super Administrator Portal</h2>
        <p class="text-purple-100">Complete system access and management</p>
    </div>

    <div class="border-b">
        <div class="flex overflow-x-auto">
            <button onclick="switchAdminTab('overview')" id="tab-overview" class="px-6 py-4 font-semibold whitespace-nowrap border-b-2 border-purple-600 text-purple-600">Overview</button>
            <button onclick="switchAdminTab('users')" id="tab-users" class="px-6 py-4 font-semibold whitespace-nowrap text-gray-600">All Users</button>
            <button onclick="switchAdminTab('applications')" id="tab-applications" class="px-6 py-4 font-semibold whitespace-nowrap text-gray-600">All Applications</button>
            <button onclick="switchAdminTab('schools')" id="tab-schools" class="px-6 py-4 font-semibold whitespace-nowrap text-gray-600">Schools</button>
            <button onclick="switchAdminTab('exams')" id="tab-exams" class="px-6 py-4 font-semibold whitespace-nowrap text-gray-600">Exam Results</button>
            <button onclick="switchAdminTab('reports')" id="tab-reports" class="px-6 py-4 font-semibold whitespace-nowrap text-gray-600">Reports</button>
            <button onclick="switchAdminTab('access')" id="tab-access" class="px-6 py-4 font-semibold whitespace-nowrap text-gray-600">School Access</button>
        </div>
    </div>

    <div class="p-8">
        <!-- Overview Tab -->
        <div id="content-overview" class="block">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">System Overview</h3>
                <form action="<?= BASE_URL ?>/admin/run-admission" method="POST" onsubmit="return confirm('Execute Admission Algorithm?');">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded shadow transition">
                        Run Admission Algorithm
                    </button>
                </form>
            </div>
            
            <?php if (isset($_GET['msg'])): ?>
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm font-semibold">
                    <?php echo htmlspecialchars($_GET['msg']); ?>
                </div>
            <?php endif; ?>

            <div class="grid md:grid-cols-4 gap-4 mb-8">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow">
                    <i data-lucide="user" class="mb-2 w-8 h-8"></i>
                    <p class="text-3xl font-bold"><?php echo $stats['totalUsers']; ?></p>
                    <p class="text-blue-100">Registered Users</p>
                </div>
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-lg shadow">
                    <i data-lucide="file-text" class="mb-2 w-8 h-8"></i>
                    <p class="text-3xl font-bold"><?php echo $stats['totalApplications']; ?></p>
                    <p class="text-purple-100">Total Applications</p>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-lg shadow">
                    <i data-lucide="check-circle" class="mb-2 w-8 h-8"></i>
                    <p class="text-3xl font-bold"><?php echo $stats['admittedStudents']; ?></p>
                    <p class="text-green-100">Admitted Students</p>
                </div>
                <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-6 rounded-lg shadow">
                     <i data-lucide="school" class="mb-2 w-8 h-8"></i>
                    <p class="text-3xl font-bold"><?php echo $stats['totalSchools']; ?></p>
                    <p class="text-orange-100">Registered Schools</p>
                </div>
            </div>

            <!-- Stats Distribution -->
             <div class="grid md:grid-cols-2 gap-6 mb-8">
                <div class="border border-gray-200 rounded-lg p-6">
                    <h4 class="font-semibold text-lg mb-4">Application Status Distribution</h4>
                    <div class="space-y-3">
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm text-gray-600">Admitted</span>
                                <span class="text-sm font-semibold text-green-600"><?php echo $stats['admittedStudents']; ?></span>
                            </div>
                            <div class="bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 rounded-full h-2" style="width: <?php echo ($stats['totalApplications'] > 0) ? ($stats['admittedStudents'] / $stats['totalApplications'] * 100) : 0; ?>%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm text-gray-600">Pending</span>
                                <span class="text-sm font-semibold text-yellow-600"><?php echo $stats['pendingApplications']; ?></span>
                            </div>
                            <div class="bg-gray-200 rounded-full h-2">
                                <div class="bg-yellow-500 rounded-full h-2" style="width: <?php echo ($stats['totalApplications'] > 0) ? ($stats['pendingApplications'] / $stats['totalApplications'] * 100) : 0; ?>%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm text-gray-600">Rejected</span>
                                <span class="text-sm font-semibold text-red-600"><?php echo $stats['rejectedApplications']; ?></span>
                            </div>
                            <div class="bg-gray-200 rounded-full h-2">
                                <div class="bg-red-500 rounded-full h-2" style="width: <?php echo ($stats['totalApplications'] > 0) ? ($stats['rejectedApplications'] / $stats['totalApplications'] * 100) : 0; ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg p-6">
                    <h4 class="font-semibold text-lg mb-4">System Capacity</h4>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total School Capacity</p>
                            <p class="text-3xl font-bold text-indigo-600"><?php echo $stats['totalCapacity']; ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Capacity Utilization</p>
                            <?php $utilization = ($stats['totalCapacity'] > 0) ? round(($stats['admittedStudents'] / $stats['totalCapacity']) * 100) : 0; ?>
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-3">
                                    <div class="bg-indigo-600 rounded-full h-3" style="width: <?php echo $utilization; ?>%"></div>
                                </div>
                                <span class="text-sm font-semibold"><?php echo $utilization; ?>%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Tab -->
        <div id="content-users" class="hidden">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">All Registered Users</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <?php foreach ($allUsers as $user): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm"><?php echo $user['id']; ?></td>
                                <td class="px-4 py-3 text-sm font-medium"><?php echo htmlspecialchars($user['name']); ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo htmlspecialchars($user['email']); ?></td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                        <?php echo $user['role']; ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-500"><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Applications Tab -->
        <div id="content-applications" class="hidden">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">All Applications</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">School Choice</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Area</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Documents</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <?php foreach ($allApplications as $app): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm font-medium"><?php echo htmlspecialchars($app['student_name']); ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo htmlspecialchars($app['school_name']); ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo htmlspecialchars($app['catchment_area']); ?></td>
                                <td class="px-4 py-3 text-sm font-semibold"><?php echo $app['exam_score']; ?></td>
                                <td class="px-4 py-3">
                                    <span class="<?php echo $app['status'] == 'admitted' ? 'bg-green-100 text-green-800' : ($app['status'] === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'); ?> px-2 py-1 rounded text-xs font-semibold">
                                        <?php echo ucfirst($app['status']); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <button onclick="openDocModal('<?php echo htmlspecialchars($app['student_name']); ?>', '<?php echo htmlspecialchars($app['passport_photo'] ?? ''); ?>', '<?php echo htmlspecialchars($app['result_document'] ?? ''); ?>')" class="text-indigo-600 hover:text-indigo-900 text-sm font-semibold">
                                        View Docs
                                    </button>
                                </td>
                                <td class="px-4 py-3 flex gap-2">
                                    <?php if ($app['status'] !== 'admitted'): ?>
                                        <form action="<?= BASE_URL ?>/admin/admit-application" method="POST" onsubmit="return confirm('Admit this student?');">
                                            <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                            <button type="submit" class="text-green-600 hover:text-green-900" title="Admit">
                                                 <i data-lucide="check" class="w-5 h-5"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <?php if ($app['status'] !== 'rejected'): ?>
                                        <form action="<?= BASE_URL ?>/admin/reject-application" method="POST" onsubmit="return confirm('Reject this student? They will be able to re-upload documents.');">
                                            <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                            <button type="submit" class="text-red-600 hover:text-red-900" title="Reject / Request Re-upload">
                                                 <i data-lucide="x" class="w-5 h-5"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Schools Tab -->
        <div id="content-schools" class="hidden">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">School Management</h3>
                <button onclick="document.getElementById('addSchoolModal').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded shadow flex items-center gap-2">
                    <i data-lucide="plus" class="w-4 h-4"></i> Add New School
                </button>
            </div>
            <div class="grid md:grid-cols-2 gap-6">
                <?php foreach ($allSchools as $school): ?>
                    <div class="border-2 border-gray-200 rounded-lg p-6 hover:border-indigo-300 transition relative">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="font-bold text-lg mb-1"><?php echo htmlspecialchars($school['name']); ?></h4>
                                <p class="text-sm text-gray-600">Catchment: <?php echo htmlspecialchars($school['catchment_lga']); ?></p>
                            </div>
                             <i data-lucide="school" class="text-indigo-600 w-8 h-8"></i>
                        </div>
                        <div class="space-y-2 mb-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Capacity:</span>
                                <span class="font-semibold"><?php echo $school['capacity']; ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Cut-off Mark:</span>
                                <span class="font-semibold"><?php echo $school['cutoff_mark']; ?></span>
                            </div>
                            <div class="text-sm">
                                <span class="text-gray-600 block mb-1">Requirements:</span>
                                <p class="text-gray-800 text-xs bg-gray-50 p-2 rounded border border-gray-100 h-16 overflow-y-auto">
                                    <?php echo htmlspecialchars($school['requirements'] ?? 'No specific requirements set.'); ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex flex-col gap-2">
                            <!-- Status Badge -->
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-500">Status:</span>
                                <?php if (($school['status'] ?? 'active') === 'suspended'): ?>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Suspended</span>
                                <?php else: ?>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                <?php endif; ?>
                            </div>

                            <div class="flex gap-2">
                                <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($school)); ?>)" class="flex-1 py-2 bg-indigo-50 text-indigo-700 font-semibold rounded hover:bg-indigo-100 transition text-sm">
                                    Edit
                                </button>
                                
                                <!-- Suspend/Activate Form -->
                                <form action="<?= BASE_URL ?>/admin/suspend-school" method="POST" class="flex-1" onsubmit="return confirm('Change status?');">
                                    <input type="hidden" name="school_id" value="<?php echo $school['id']; ?>">
                                    <?php if (($school['status'] ?? 'active') === 'suspended'): ?>
                                        <input type="hidden" name="status" value="active">
                                        <button type="submit" class="w-full py-2 bg-green-50 text-green-700 font-semibold rounded hover:bg-green-100 transition text-sm">Activate</button>
                                    <?php else: ?>
                                        <input type="hidden" name="status" value="suspended">
                                        <button type="submit" class="w-full py-2 bg-amber-50 text-amber-700 font-semibold rounded hover:bg-amber-100 transition text-sm">Suspend</button>
                                    <?php endif; ?>
                                </form>

                                <!-- Delete Form -->
                                <form action="<?= BASE_URL ?>/admin/delete-school" method="POST" class="flex-1" onsubmit="return confirm('WARNING: Delete this school? This will remove ALL associated applications.');">
                                    <input type="hidden" name="school_id" value="<?php echo $school['id']; ?>">
                                    <input type="hidden" name="user_id" value="<?php echo $school['user_id'] ?? ''; ?>">
                                    <button type="submit" class="w-full py-2 bg-red-50 text-red-700 font-semibold rounded hover:bg-red-100 transition text-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Add School Modal -->
        <div id="addSchoolModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
                <div class="flex justify-between items-center p-6 border-b">
                    <h3 class="text-xl font-bold">Add New School</h3>
                    <button onclick="document.getElementById('addSchoolModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
                <form action="<?= BASE_URL ?>/admin/store-school" method="POST" enctype="multipart/form-data" class="p-6">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">School Name</label>
                        <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. Demonstration Secondary School">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">School Logo (Optional)</label>
                        <input type="file" name="school_logo" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                            <input type="number" name="capacity" required min="1" value="100" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cut-off Mark</label>
                            <input type="number" name="cutoff_mark" required min="0" max="400" step="0.01" value="200" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Requirements</label>
                        <textarea name="requirements" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Enter admission requirements..."></textarea>
                    </div>
                     <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Application Deadline (Optional)</label>
                        <input type="datetime-local" name="deadline" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        <p class="text-xs text-gray-500 mt-1">Leave empty for indefinite application period.</p>
                    </div>
                    <div class="flex gap-3">
                        <button type="button" onclick="document.getElementById('addSchoolModal').classList.add('hidden')" class="flex-1 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold">Cancel</button>
                        <button type="submit" class="flex-1 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">Create School</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit School Modal -->
        <div id="editSchoolModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
                <div class="flex justify-between items-center p-6 border-b">
                    <h3 class="text-xl font-bold">Edit School Details</h3>
                    <button onclick="closeEditModal()" class="text-gray-500 hover:text-gray-700">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
                <form action="<?= BASE_URL ?>/admin/update-school" method="POST" enctype="multipart/form-data" class="p-6">
                    <input type="hidden" name="school_id" id="edit_school_id">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">School Name</label>
                        <input type="text" id="edit_school_name" disabled class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-500">
                    </div>
                     <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Update Logo (Optional)</label>
                        <input type="file" name="school_logo" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                            <input type="number" name="capacity" id="edit_capacity" required min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cut-off Mark</label>
                            <input type="number" name="cutoff_mark" id="edit_cutoff" required min="0" max="400" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Requirements</label>
                        <textarea name="requirements" id="edit_requirements" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Enter admission requirements..."></textarea>
                    </div>
                     <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Application Deadline</label>
                        <input type="datetime-local" id="edit_deadline" name="deadline" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        <p class="text-xs text-gray-500 mt-1">Leave empty to remove deadline.</p>
                    </div>
                    <div class="flex gap-3">
                        <button type="button" onclick="closeEditModal()" class="flex-1 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold">Cancel</button>
                        <button type="submit" class="flex-1 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Exams Tab -->
        <div id="content-exams" class="hidden">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">Entrance Examination Results</h3>
             <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                         <?php foreach ($allExamResults as $result): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm font-medium"><?php echo htmlspecialchars($result['student_name']); ?></td>
                                <td class="px-4 py-3 text-sm font-bold text-indigo-600"><?php echo $result['total']; ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo $result['exam_date']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
             </div>
        </div>

        <!-- Reports Tab -->
        <div id="content-reports" class="hidden">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">System Reports</h3>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h4 class="font-semibold text-lg mb-4 text-indigo-700">Generate Custom Report</h4>
                <form action="<?= BASE_URL ?>/admin/export-report" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Application Status</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="all">All Applications</option>
                            <option value="admitted">Admitted Students</option>
                            <option value="rejected">Rejected Applications</option>
                            <option value="pending">Pending Applications</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                        <select name="sort_by" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="score_desc">Exam Score (High to Low)</option>
                            <option value="score_asc">Exam Score (Low to High)</option>
                            <option value="name_asc">Student Name (A-Z)</option>
                            <option value="school_name">School Name</option>
                            <option value="date_desc">Application Date (Newest)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Filter by School</label>
                        <select name="school_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="all">All Schools</option>
                            <?php foreach ($allSchools as $school): ?>
                                <option value="<?php echo $school['id']; ?>"><?php echo htmlspecialchars($school['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catchment Area (LGA)</label>
                        <input type="text" name="lga" placeholder="All Areas (Leave Empty)" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div class="md:col-span-3 flex justify-end gap-4">
                         <button type="submit" formaction="<?= BASE_URL ?>/admin/export-report-pdf" formtarget="_blank" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold shadow flex items-center gap-2">
                             <i data-lucide="printer" class="w-5 h-5"></i> Export PDF / Print
                        </button>
                        <button type="submit" formaction="<?= BASE_URL ?>/admin/export-report" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold shadow flex items-center gap-2">
                             <i data-lucide="download" class="w-5 h-5"></i> Export CSV
                        </button>
                    </div>
                </form>
            </div>
        </div>

            </div>
        </div>

        <!-- School Access Tab -->
        <div id="content-access" class="hidden">
             <h3 class="text-2xl font-bold text-gray-800 mb-6">School Access Credentials</h3>
             <div class="bg-white rounded-lg shadow overflow-hidden border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">School Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Password</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($schoolCredentials)): ?>
                            <tr><td colspan="3" class="px-6 py-4 text-center text-gray-500">No school accounts generated yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($schoolCredentials as $cred): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900"><?php echo htmlspecialchars($cred['school_name']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600 font-mono"><?php echo htmlspecialchars($cred['username']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-red-600 font-mono">
                                        <?php echo !empty($cred['plain_password']) ? htmlspecialchars($cred['plain_password']) : '<span class="text-gray-400 text-xs italic">Encrypted (Old Account)</span>'; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
             </div>
             <p class="mt-4 text-gray-500 text-sm"><i data-lucide="info" class="w-4 h-4 inline mr-1"></i> Passwords are visible here to help you distribute credentials to school administrators.</p>
        </div>

    </div>
</div>

        <!-- Document Viewer Modal -->
        <div id="docViewerModal" class="fixed inset-0 bg-gray-900 bg-opacity-75 hidden flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center p-6 border-b">
                    <h3 class="text-xl font-bold" id="doc_student_name">Student Documents</h3>
                    <button onclick="closeDocModal()" class="text-gray-500 hover:text-gray-700">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-700 mb-2">Passport Photograph</h4>
                            <div class="border rounded-lg p-2 bg-gray-50 h-64 flex items-center justify-center">
                                <img id="doc_passport" src="" alt="No Passport Photo" class="max-h-full max-w-full object-contain">
                                <p id="no_passport" class="text-gray-400 hidden">No Passport Uploaded</p>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-700 mb-2">Result Document</h4>
                            <div class="border rounded-lg p-4 bg-gray-50 h-64 flex flex-col items-center justify-center text-center">
                                <i data-lucide="file-text" class="w-16 h-16 text-indigo-300 mb-2"></i>
                                <p id="result_link_container" class="hidden">
                                    <a id="doc_result_link" href="" target="_blank" class="text-indigo-600 font-semibold hover:underline">Download/View Result</a>
                                </p>
                                <p id="no_result" class="text-gray-400">No Result Uploaded</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6 border-t bg-gray-50 flex justify-end">
                    <button onclick="closeDocModal()" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Close</button>
                </div>
            </div>
        </div>

<script>
    function switchAdminTab(tabName) {
        const tabs = ['overview', 'users', 'applications', 'schools', 'exams', 'reports', 'access'];
        
        tabs.forEach(t => {
            const btn = document.getElementById('tab-' + t);
            const content = document.getElementById('content-' + t);
            
            if (t === tabName) {
                btn.className = 'px-6 py-4 font-semibold whitespace-nowrap border-b-2 border-purple-600 text-purple-600 focus:outline-none';
                content.className = 'block';
            } else {
                btn.className = 'px-6 py-4 font-semibold whitespace-nowrap text-gray-600 hover:text-purple-600 focus:outline-none';
                content.className = 'hidden';
            }
        });
         if(window.lucide) lucide.createIcons();
    }

    function openEditModal(school) {
        document.getElementById('edit_school_id').value = school.id;
        document.getElementById('edit_school_name').value = school.name;
        document.getElementById('edit_capacity').value = school.capacity;
        document.getElementById('edit_cutoff').value = school.cutoff_mark || 0;
        document.getElementById('edit_requirements').value = school.requirements || '';
        document.getElementById('edit_deadline').value = school.application_deadline ? school.application_deadline.replace(' ', 'T') : '';
        document.getElementById('editSchoolModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editSchoolModal').classList.add('hidden');
    }

    function openDocModal(name, passport, result) {
        document.getElementById('doc_student_name').innerText = name + "'s Documents";
        
        const passportImg = document.getElementById('doc_passport');
        const noPassport = document.getElementById('no_passport');
        if (passport) {
            passportImg.src = '<?= BASE_URL ?>/' + passport;
            passportImg.classList.remove('hidden');
            noPassport.classList.add('hidden');
        } else {
            passportImg.classList.add('hidden');
            noPassport.classList.remove('hidden');
        }

        const resultLink = document.getElementById('doc_result_link');
        const resultContainer = document.getElementById('result_link_container');
        const noResult = document.getElementById('no_result');
        if (result) {
            resultLink.href = '<?= BASE_URL ?>/' + result;
            resultContainer.classList.remove('hidden');
            noResult.classList.add('hidden');
        } else {
            resultContainer.classList.add('hidden');
            noResult.classList.remove('hidden');
        }

        document.getElementById('docViewerModal').classList.remove('hidden');
    }

    function closeDocModal() {
        document.getElementById('docViewerModal').classList.add('hidden');
    }
</script>

<?php require_once '../app/Views/layout/footer.php'; ?>
