<?php 
require_once 'app/utils/Auth.php';
require_once 'app/models/User.php';
Auth::requireRole('user');
$userModel = new User();
$stats = $userModel->getUserStats($_SESSION['user_id']);

$pageTitle = "User Dashboard";
include 'includes/header.php'; 
?>

<!-- Dashboard Layout -->
<div class="flex h-screen bg-slate-50 dark:bg-darkBg transition-colors overflow-hidden">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-white dark:bg-darkCard border-r border-gray-200 dark:border-darkBorder flex-shrink-0 hidden md:flex flex-col transition-colors z-20">
        <div class="h-20 flex items-center px-6 border-b border-gray-200 dark:border-darkBorder">
            <a href="index.php" class="flex items-center gap-2 group">
                <i class="fa-solid fa-bolt text-2xl text-neonGreen group-hover:text-electricBlue transition-colors drop-shadow-neon"></i>
                <span class="text-xl font-head font-black tracking-tight text-gray-900 dark:text-white">FIT<span class="text-neonGreen">App</span></span>
            </a>
        </div>
        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-neonGreen/10 text-neonGreen font-semibold">
                <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                <i class="fa-solid fa-dumbbell w-5"></i> My Programs
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                <i class="fa-solid fa-calendar-check w-5"></i> Schedule
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                <i class="fa-solid fa-apple-whole w-5"></i> Nutrition Plan
            </a>
        </div>
        <div class="p-4 border-t border-gray-200 dark:border-darkBorder">
            <a href="auth.php?action=login" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors">
                <i class="fa-solid fa-right-from-bracket w-5"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Top Navbar -->
        <header class="h-20 bg-white/80 dark:bg-darkBg/80 backdrop-blur-md border-b border-gray-200 dark:border-darkBorder flex items-center justify-between px-6 z-10 transition-colors">
            <div class="flex items-center gap-4">
                <button class="md:hidden text-gray-500 dark:text-gray-400 hover:text-neonGreen">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h1 class="text-xl font-head font-bold text-gray-900 dark:text-white hidden sm:block">Welcome back, <?php echo htmlspecialchars(explode(' ', $_SESSION['name'])[0]); ?></h1>
            </div>
            
            <div class="flex items-center gap-6">
                <button id="themeToggle" class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100 dark:bg-white/10 hover:bg-gray-200 dark:hover:bg-white/20 transition-all text-gray-600 dark:text-gray-300">
                    <i id="themeIcon" class="fa-solid fa-moon"></i>
                </button>
                <div class="relative cursor-pointer group">
                    <i class="fa-solid fa-bell text-gray-600 dark:text-gray-300 text-xl group-hover:text-neonGreen transition-colors"></i>
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full border-2 border-white dark:border-darkBg"></span>
                </div>
                <div class="flex items-center gap-3 cursor-pointer">
                    <img src="https://i.pravatar.cc/150?u=a042581f4e29026024d" class="w-10 h-10 rounded-full border-2 border-neonGreen object-cover" alt="Profile">
                    <div class="hidden sm:block">
                        <p class="text-sm font-bold text-gray-900 dark:text-white font-head leading-none mb-1"><?php echo htmlspecialchars($_SESSION['name']); ?></p>
                        <p class="text-xs text-neonGreen font-medium leading-none">Pro Member</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Body -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-10 relative">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-5 pointer-events-none dark:opacity-20 z-0"></div>
            
            <div class="relative z-10">
                <!-- Stats Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Stat Card 1 -->
                    <div class="glass-card rounded-2xl p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-1">Workouts Completed</p>
                                <h3 class="text-3xl font-head font-bold text-gray-900 dark:text-white"><?php echo $stats['workouts']; ?></h3>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-neonGreen/10 text-neonGreen flex items-center justify-center text-xl">
                                <i class="fa-solid fa-dumbbell"></i>
                            </div>
                        </div>
                        <p class="text-sm text-green-500"><i class="fa-solid fa-arrow-up mr-1"></i> 12% from last month</p>
                    </div>

                    <!-- Stat Card 2 -->
                    <div class="glass-card rounded-2xl p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-1">Active Calories</p>
                                <h3 class="text-3xl font-head font-bold text-gray-900 dark:text-white"><?php echo number_format($stats['workouts'] * 450); ?></h3>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-electricBlue/10 text-electricBlue flex items-center justify-center text-xl">
                                <i class="fa-solid fa-fire"></i>
                            </div>
                        </div>
                        <p class="text-sm text-green-500"><i class="fa-solid fa-arrow-up mr-1"></i> 5% from last month</p>
                    </div>

                    <!-- Stat Card 3 -->
                    <div class="glass-card rounded-2xl p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-1">Current Weight</p>
                                <h3 class="text-3xl font-head font-bold text-gray-900 dark:text-white"><?php echo $stats['weight']; ?> lbs</h3>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-purple-500/10 text-purple-500 flex items-center justify-center text-xl">
                                <i class="fa-solid fa-weight-scale"></i>
                            </div>
                        </div>
                        <p class="text-sm text-green-500"><i class="fa-solid fa-arrow-down mr-1"></i> 2 lbs from last week</p>
                    </div>

                    <!-- Stat Card 4 -->
                    <div class="glass-card rounded-2xl p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-1">Training Streak</p>
                                <h3 class="text-3xl font-head font-bold text-gray-900 dark:text-white"><?php echo $stats['streak']; ?> Days</h3>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-yellow-500/10 text-yellow-500 flex items-center justify-center text-xl">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                        </div>
                        <p class="text-sm text-yellow-500"><i class="fa-solid fa-star mr-1"></i> Personal Best!</p>
                    </div>
                </div>

                <!-- Charts & Activity Row -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Chart Section -->
                    <div class="lg:col-span-2 glass-card rounded-3xl p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold font-head text-gray-900 dark:text-white">Weight Progress</h3>
                            <select class="bg-gray-100 dark:bg-darkBg text-sm text-gray-600 dark:text-gray-400 p-2 rounded-lg border-none focus:ring-0 outline-none">
                                <option>Last 6 Months</option>
                                <option>Last 30 Days</option>
                            </select>
                        </div>
                        <div class="w-full h-72">
                            <canvas id="progressChart"></canvas>
                        </div>
                    </div>

                    <!-- Next Workout Section -->
                    <div class="glass-card rounded-3xl p-6 flex flex-col">
                        <h3 class="text-xl font-bold font-head text-gray-900 dark:text-white mb-6">Next Workout</h3>
                        
                        <div class="bg-gray-100 dark:bg-darkBg rounded-2xl p-5 mb-4 border border-gray-200 dark:border-white/5 relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-24 h-24 bg-neonGreen/5 rounded-bl-full pointer-events-none"></div>
                            <div class="flex justify-between items-start mb-2">
                                <span class="bg-neonGreen/20 text-green-700 dark:text-neonGreen text-xs font-bold px-3 py-1 rounded-full uppercase">Today, 5:00 PM</span>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-1">Upper Body Power</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Strength Mastery Program • 60 min</p>
                            
                            <div class="flex items-center gap-3">
                                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=150&auto=format&fit=crop" class="w-8 h-8 rounded-full object-cover" alt="Coach">
                                <span class="text-sm text-gray-600 dark:text-gray-300">Coach Marcus</span>
                            </div>
                        </div>

                        <button class="w-full bg-gradient-to-r from-neonGreen to-green-500 text-darkBg font-bold py-3 mt-auto rounded-xl hover:shadow-neon transition-all hover:scale-[1.02]">
                            Start Session
                        </button>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<!-- Chart.js & Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Theme Toggle Logic
    const htmlElement = document.documentElement;
    const themeToggleBtn = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    
    // Default config logic from auth / main
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        htmlElement.classList.add('dark');
        if(themeIcon) { themeIcon.classList.remove('fa-moon'); themeIcon.classList.add('fa-sun'); }
    }

    if(themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
             if (htmlElement.classList.contains('dark')) {
                htmlElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
                updateChartTheme(false);
            } else {
                htmlElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
                updateChartTheme(true);
            }
        });
    }

    // Chart JS config
    const ctx = document.getElementById('progressChart').getContext('2d');
    
    // Colors
    const isDark = htmlElement.classList.contains('dark');
    let textColor = isDark ? '#94a3b8' : '#64748b';
    let gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';

    const gradientFill = ctx.createLinearGradient(0, 0, 0, 300);
    gradientFill.addColorStop(0, 'rgba(57, 255, 20, 0.5)'); // neonGreen
    gradientFill.addColorStop(1, 'rgba(57, 255, 20, 0)');

    const myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Weight (lbs)',
                data: [210, 205, 198, 192, 188, 185],
                borderColor: '#39FF14',
                backgroundColor: gradientFill,
                borderWidth: 3,
                pointBackgroundColor: '#0F172A',
                pointBorderColor: '#39FF14',
                pointBorderWidth: 2,
                pointRadius: 4,
                fill: true,
                tension: 0.4 // Smooth curve
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    grid: { color: gridColor, drawBorder: false },
                    ticks: { color: textColor }
                },
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { color: textColor }
                }
            }
        }
    });

    function updateChartTheme(dark) {
        myChart.options.scales.x.ticks.color = dark ? '#94a3b8' : '#64748b';
        myChart.options.scales.y.ticks.color = dark ? '#94a3b8' : '#64748b';
        myChart.options.scales.y.grid.color = dark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
        myChart.update();
    }
</script>

</body>
</html>
