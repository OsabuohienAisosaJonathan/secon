<?php require_once '../app/Views/layout/header.php'; ?>

<div class="max-w-md mx-auto bg-white rounded-lg shadow-lg p-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Login to Portal</h2>
    
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <p class="text-sm text-blue-800 font-semibold mb-2">Demo Credentials:</p>
        <p class="text-xs text-blue-700">Super Admin: superadmin@secon.com / super123 (if seeded)</p>
        <p class="text-xs text-blue-700">Admin: admin@secon.com / password (seeded)</p>
        <p class="text-xs text-blue-700">Or register a new account</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo $error; ?></span>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['msg'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo htmlspecialchars($_GET['msg']); ?></span>
        </div>
    <?php endif; ?>

    <form action="<?php echo BASE_URL; ?>/login" method="POST">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address / School Username</label>
            <input
                type="text"
                name="email"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                required
                placeholder="Applicants: Email | Schools: Username (e.g., SCH-123)"
            >
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <input
                type="password"
                name="password"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                required
            >
        </div>
        <button
            type="submit"
            class="w-full py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold transition-colors"
        >
            Login
        </button>
    </form>
    <p class="mt-4 text-center text-sm text-gray-600">
        Don't have an account? 
        <a href="<?php echo BASE_URL; ?>/register" class="text-indigo-600 hover:underline">
            Register here
        </a>
    </p>
</div>

<?php require_once '../app/Views/layout/footer.php'; ?>
