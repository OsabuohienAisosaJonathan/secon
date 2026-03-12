<?php require_once '../app/Views/layout/header.php'; ?>

<div class="text-center">
    <div class="bg-white rounded-lg shadow-lg p-12 max-w-4xl mx-auto">
        <div class="flex justify-center mb-4">
            <i data-lucide="school" class="text-indigo-600 w-16 h-16"></i>
        </div>
        <h2 class="text-4xl font-bold text-gray-800 mb-4">Welcome to the Admission Portal</h2>
        <p class="text-lg text-gray-600 mb-8">
            A web-based automated system for transparent, merit-based secondary school admissions
        </p>

        <?php if (!empty($upcomingDeadlines)): ?>
        <div class="mb-12">
            <h3 class="text-2xl font-bold text-red-600 mb-6 flex items-center justify-center gap-2">
                <i data-lucide="clock" class="w-6 h-6"></i> Hurry! Applications Closing Soon
            </h3>
            <div class="grid md:grid-cols-2 gap-4">
                <?php foreach ($upcomingDeadlines as $school): ?>
                    <div class="bg-red-50 border border-red-100 rounded-lg p-4 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 right-0 bg-red-600 text-white text-xs px-2 py-1 rounded-bl">Closing Soon</div>
                        <h4 class="font-bold text-gray-800 mb-1"><?php echo htmlspecialchars($school['name']); ?></h4>
                        <p class="text-sm text-gray-600 mb-3">Deadline: <?php echo date('M d, Y h:i A', strtotime($school['application_deadline'])); ?></p>
                        
                        <div class="countdown-timer grid grid-cols-4 gap-2 text-center" data-deadline="<?php echo $school['application_deadline']; ?>">
                            <div class="bg-white rounded p-1 shadow-sm">
                                <span class="days font-bold text-red-600 text-lg block leading-none">00</span>
                                <span class="text-[10px] text-gray-500 uppercase">Days</span>
                            </div>
                            <div class="bg-white rounded p-1 shadow-sm">
                                <span class="hours font-bold text-red-600 text-lg block leading-none">00</span>
                                <span class="text-[10px] text-gray-500 uppercase">Hrs</span>
                            </div>
                            <div class="bg-white rounded p-1 shadow-sm">
                                <span class="minutes font-bold text-red-600 text-lg block leading-none">00</span>
                                <span class="text-[10px] text-gray-500 uppercase">Min</span>
                            </div>
                            <div class="bg-white rounded p-1 shadow-sm">
                                <span class="seconds font-bold text-red-600 text-lg block leading-none">00</span>
                                <span class="text-[10px] text-gray-500 uppercase">Sec</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="grid md:grid-cols-3 gap-6 mb-8">
            <div class="p-4 bg-indigo-50 rounded-lg">
                <div class="flex justify-center mb-2">
                    <i data-lucide="file-text" class="text-indigo-600 w-8 h-8"></i>
                </div>
                <h3 class="font-semibold mb-2">Online Registration</h3>
                <p class="text-sm text-gray-600">Submit applications digitally with document upload</p>
            </div>
            <div class="p-4 bg-indigo-50 rounded-lg">
                <div class="flex justify-center mb-2">
                    <i data-lucide="check-circle" class="text-indigo-600 w-8 h-8"></i>
                </div>
                <h3 class="font-semibold mb-2">Result Verification</h3>
                <p class="text-sm text-gray-600">Automated entrance exam validation</p>
            </div>
            <div class="p-4 bg-indigo-50 rounded-lg">
                <div class="flex justify-center mb-2">
                    <i data-lucide="bell" class="text-indigo-600 w-8 h-8"></i>
                </div>
                <h3 class="font-semibold mb-2">Merit Ranking</h3>
                <p class="text-sm text-gray-600">Transparent, algorithm-based admission decisions</p>
            </div>
        </div>

        <div class="flex gap-4 justify-center">
            <a href="<?= BASE_URL ?>/register" class="px-8 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold text-decoration-none">
                Register New Account
            </a>
            <a href="<?= BASE_URL ?>/login" class="px-8 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 font-semibold text-decoration-none">
                Login to Portal
            </a>
        </div>
    </div>
</div>

<script>
    function updateCountdowns() {
        const timers = document.querySelectorAll('.countdown-timer');
        
        timers.forEach(timer => {
            const deadline = new Date(timer.dataset.deadline).getTime();
            const now = new Date().getTime();
            const distance = deadline - now;
            
            if (distance < 0) {
                timer.innerHTML = '<div class="col-span-4 text-red-600 font-bold">Application Closed</div>';
                return;
            }
            
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            timer.querySelector('.days').innerText = String(days).padStart(2, '0');
            timer.querySelector('.hours').innerText = String(hours).padStart(2, '0');
            timer.querySelector('.minutes').innerText = String(minutes).padStart(2, '0');
            timer.querySelector('.seconds').innerText = String(seconds).padStart(2, '0');
        });
    }

    setInterval(updateCountdowns, 1000);
    updateCountdowns(); // Initial call
</script>

<?php require_once '../app/Views/layout/footer.php'; ?>
