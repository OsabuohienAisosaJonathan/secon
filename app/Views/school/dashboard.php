<?php require_once '../app/Views/layout/header.php'; ?>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #print-area, #print-area * {
            visibility: visible;
        }
        #print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        /* Hide navbar and footer/buttons explicitly if they leak */
        header, footer, button, .no-print {
            display: none !important;
        }
        
        /* Ensure table prints nicely */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        thead {
            background-color: #f3f4f6 !important;
            -webkit-print-color-adjust: exact;
        }
        
        /* Official Stamp */
        .stamp-container {
            display: flex !important;
            justify-content: flex-end;
            margin-top: 50px;
            page-break-inside: avoid;
        }
        .stamp-box {
            border: 3px double #1e3a8a; /* Dark Blue */
            color: #1e3a8a;
            padding: 10px 20px;
            text-align: center;
            transform: rotate(-5deg);
            display: inline-block;
            opacity: 0.8;
        }
        .stamp-text {
            font-size: 1.2rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 1px solid #1e3a8a;
            margin-bottom: 5px;
            display: inline-block;
        }
        .stamp-sub {
            font-size: 0.7rem;
            font-weight: 500;
        }
    }
</style>

<div class="max-w-7xl mx-auto py-10 px-4" id="print-area">
    <!-- Header for Print (Official) -->
    <div class="hidden print:flex flex-row justify-between items-center mb-8 border-b-2 border-gray-800 pb-4">
        <div class="flex items-center gap-4">
             <!-- Generic or System Logo for official look -->
            <div class="text-center">
                 <h1 class="text-2xl font-bold uppercase tracking-wide text-gray-900">Ministry of Education</h1>
                 <p class="text-xs uppercase text-gray-600">Official Admission List</p>
            </div>
        </div>
        <div class="text-right">
             <h2 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($school['name']); ?></h2>
             <p class="text-sm text-gray-600">Generated on: <?php echo date('F j, Y'); ?></p>
        </div>
    </div>

    <!-- Web Header -->
    <?php if (isset($_GET['msg'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 no-print" role="alert">
            <span class="block sm:inline"><?php echo htmlspecialchars($_GET['msg']); ?></span>
        </div>
    <?php endif; ?>

    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4 no-print">
        <div class="flex items-center gap-4">
            <?php if (!empty($school['logo'])): ?>
                <img src="<?= BASE_URL ?>/<?php echo htmlspecialchars($school['logo']); ?>" alt="Logo" class="w-16 h-16 object-contain bg-white rounded-lg shadow-sm border p-1">
            <?php else: ?>
                <div class="w-16 h-16 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 font-bold text-2xl">
                    <?php echo substr($school['name'], 0, 1); ?>
                </div>
            <?php endif; ?>
            <div>
                <h1 class="text-3xl font-bold text-gray-800"><?php echo htmlspecialchars($school['name']); ?></h1>
                <p class="text-gray-500">School Admission Portal</p>
            </div>
        </div>
        <div class="bg-indigo-600 text-white px-6 py-3 rounded-lg shadow">
            <p class="text-sm opacity-90">Total Admitted</p>
            <p class="text-3xl font-bold"><?php echo count($students); ?></p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50 no-print">
            <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="users" class="w-5 h-5 text-indigo-500"></i>
                Admitted Students List
            </h2>
            <button onclick="window.print()" class="text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i> Print List
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Photo</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Student Name</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Exam Score</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Phone</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">LGA</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Choice</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <i data-lucide="user-x" class="w-12 h-12 mx-auto mb-3 text-gray-300"></i>
                                <p>No students have been admitted yet.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $student): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if (!empty($student['passport_photo'])): ?>
                                    <img src="<?= BASE_URL ?>/<?php echo htmlspecialchars($student['passport_photo']); ?>" alt="Photo" class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs font-bold">
                                        <?php echo substr($student['student_name'], 0, 1); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                <?php echo htmlspecialchars($student['student_name']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold no-print">
                                    <?php echo $student['score']; ?>
                                </span>
                                <!-- Print friendly version -->
                                <span class="hidden print:inline font-bold">
                                    <?php echo $student['score']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                <?php echo htmlspecialchars($student['phone']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                <?php echo htmlspecialchars($student['lga']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                <?php echo ($student['choice_level'] == '1') ? '1st Choice' : '2nd Choice'; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Official Stamp Footer -->
    <div class="stamp-container hidden">
        <div class="stamp-box">
            <div class="stamp-text">AUTHORIZED</div>
            <div class="stamp-sub">Ministry of Education</div>
            <div class="stamp-sub" style="font-size: 0.6rem; color: #555;"><?php echo date('Y-m-d H:i'); ?></div>
        </div>
    </div>
</div>

<?php require_once '../app/Views/layout/footer.php'; ?>
