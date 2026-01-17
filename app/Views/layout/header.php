<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'SECON - Admission Portal'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex flex-col">

<!-- Header -->
<header class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
        <a href="<?php echo BASE_URL; ?>/" class="flex items-center gap-2 text-decoration-none">
            <i data-lucide="school" class="text-indigo-600 w-8 h-8"></i>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Secondary School Admission Portal</h1>
                <p class="text-xs text-gray-500">Automated Merit-Based Admission System</p>
            </div>
        </a>
        
        <div class="flex items-center gap-4">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="text-sm text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'User'); ?></span>
                
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                     <a href="<?php echo BASE_URL; ?>/admin/dashboard" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Admin Dashboard</a>
                <?php else: ?>
                     <a href="<?php echo BASE_URL; ?>/dashboard" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">My Dashboard</a>
                <?php endif; ?>

                <a href="<?php echo BASE_URL; ?>/logout" class="flex items-center gap-1 px-3 py-2 text-sm bg-red-500 text-white rounded hover:bg-red-600 transition-colors">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    Logout
                </a>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>/login" class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">Login</a>
                <a href="<?php echo BASE_URL; ?>/register" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium transition-colors">Applicant Register</a>
                <a href="<?php echo BASE_URL; ?>/login" class="px-3 py-2 border border-indigo-600 text-indigo-600 rounded-lg hover:bg-indigo-50 font-medium transition-colors text-sm">School Portal</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="flex-grow max-w-7xl mx-auto px-4 py-8 w-full">
