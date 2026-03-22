<?php 
require_once 'app/utils/Auth.php';
require_once 'app/controllers/AdminController.php';
Auth::requireRole('admin');
$adminCtrl = new AdminController();
$data = $adminCtrl->getDashboardData();

$pageTitle = "Admin Dashboard";
include 'includes/header.php'; 
?>

<!-- Dashboard Layout -->
<div class="flex h-screen bg-slate-50 dark:bg-darkBg transition-colors overflow-hidden">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 border-r border-slate-800 flex-shrink-0 hidden md:flex flex-col z-20">
        <div class="h-20 flex items-center px-6 border-b border-slate-800 bg-slate-950">
            <a href="index.php" class="flex items-center gap-2 group">
                <i class="fa-solid fa-bolt text-2xl text-neonGreen group-hover:text-electricBlue transition-colors drop-shadow-neon"></i>
                <span class="text-xl font-head font-black tracking-tight text-white">FIT<span class="text-neonGreen">Admin</span></span>
            </a>
        </div>
        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-neonGreen/10 text-neonGreen font-semibold">
                <i class="fa-solid fa-chart-line w-5"></i> Overview
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-colors">
                <i class="fa-solid fa-users-gear w-5"></i> Manage Users
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-colors">
                <i class="fa-solid fa-user-tie w-5"></i> Trainers
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-colors">
                <i class="fa-solid fa-dumbbell w-5"></i> Courses
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-colors">
                <i class="fa-solid fa-credit-card w-5"></i> Payments
            </a>
        </div>
        <div class="p-4 border-t border-slate-800 bg-slate-950">
            <a href="auth.php?action=login" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-500/10 transition-colors">
                <i class="fa-solid fa-right-from-bracket w-5"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-50 dark:bg-darkBg transition-colors">
        
        <!-- Top Navbar -->
        <header class="h-20 bg-white/80 dark:bg-darkBg/80 backdrop-blur-md border-b border-gray-200 dark:border-darkBorder flex items-center justify-between px-6 z-10 transition-colors">
            <div class="flex items-center gap-4">
                <button class="md:hidden text-gray-500 dark:text-gray-400 hover:text-neonGreen">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <div class="relative hidden sm:block">
                    <i class="fa-solid fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Search across system..." class="pl-10 pr-4 py-2 bg-gray-100 dark:bg-darkCard border-none rounded-full focus:ring-1 focus:ring-neonGreen text-sm text-gray-900 dark:text-white w-64 outline-none">
                </div>
            </div>
            
            <div class="flex items-center gap-6">
                <!-- Force Dark Mode icon for Admin since Admin usually looks better in dark, but we keep toggle -->
                <button id="themeToggle" class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100 dark:bg-white/10 hover:bg-gray-200 dark:hover:bg-white/20 transition-all text-gray-600 dark:text-gray-300">
                    <i id="themeIcon" class="fa-solid fa-moon"></i>
                </button>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-neonGreen font-bold font-head border border-neonGreen shadow-neon">
                        <?php echo strtoupper(substr($_SESSION['name'], 0, 2)); ?>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Body -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-10 relative">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Metric 1 -->
                <div class="glass-card rounded-2xl p-6 border-b-4 border-neonGreen">
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Total MRR</h4>
                    <h2 class="text-3xl font-head font-bold text-gray-900 dark:text-white mb-2">$<?php echo $data['stats']['total_mrr']; ?></h2>
                    <p class="text-sm text-green-500"><i class="fa-solid fa-arrow-up mr-1"></i> +8.5%</p>
                </div>
                <!-- Metric 2 -->
                <div class="glass-card rounded-2xl p-6 border-b-4 border-electricBlue">
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Active Members</h4>
                    <h2 class="text-3xl font-head font-bold text-gray-900 dark:text-white mb-2"><?php echo $data['stats']['active_members']; ?></h2>
                    <p class="text-sm text-green-500"><i class="fa-solid fa-arrow-up mr-1"></i> +24 new this week</p>
                </div>
                <!-- Metric 3 -->
                <div class="glass-card rounded-2xl p-6 border-b-4 border-purple-500">
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Avg Retention</h4>
                    <h2 class="text-3xl font-head font-bold text-gray-900 dark:text-white mb-2"><?php echo $data['stats']['avg_retention']; ?>%</h2>
                    <p class="text-sm text-green-500"><i class="fa-solid fa-arrow-up mr-1"></i> +1.2%</p>
                </div>
                <!-- Metric 4 -->
                <div class="glass-card rounded-2xl p-6 border-b-4 border-red-500">
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Churn Rate</h4>
                    <h2 class="text-3xl font-head font-bold text-gray-900 dark:text-white mb-2"><?php echo $data['stats']['churn_rate']; ?>%</h2>
                    <p class="text-sm text-red-500"><i class="fa-solid fa-arrow-down mr-1"></i> -0.5% (Good)</p>
                </div>
            </div>

            <!-- Analytics Chart -->
            <div class="glass-card rounded-3xl p-6 mb-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold font-head text-gray-900 dark:text-white">Revenue & Growth</h3>
                </div>
                <div class="w-full h-80">
                    <canvas id="adminChart"></canvas>
                </div>
            </div>

            <!-- Recent Transactions Table -->
            <div class="glass-card rounded-3xl p-6 overflow-hidden">
                <h3 class="text-xl font-bold font-head text-gray-900 dark:text-white mb-6">Recent Transactions</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-white/10 text-gray-500 dark:text-gray-400 text-sm">
                                <th class="py-3 px-4 font-medium uppercase tracking-wider">User</th>
                                <th class="py-3 px-4 font-medium uppercase tracking-wider">Plan</th>
                                <th class="py-3 px-4 font-medium uppercase tracking-wider">Date</th>
                                <th class="py-3 px-4 font-medium uppercase tracking-wider">Amount</th>
                                <th class="py-3 px-4 font-medium uppercase tracking-wider text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-800 dark:text-gray-200 divide-y divide-gray-200 dark:divide-white/5">
                            <?php if(empty($data['transactions'])): ?>
                                <tr><td colspan="5" class="py-4 px-4 text-center">No transactions recorded yet.</td></tr>
                            <?php else: foreach($data['transactions'] as $txn): ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors group">
                                <td class="py-4 px-4 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gray-200 dark:bg-slate-700 flex items-center justify-center text-xs font-bold"><?php echo substr($txn['name'],0,1); ?></div>
                                    <span class="font-medium"><?php echo htmlspecialchars($txn['name']); ?></span>
                                </td>
                                <td class="py-4 px-4"><span class="bg-neonGreen/10 text-green-700 dark:text-neonGreen px-2 py-1 rounded text-xs font-bold uppercase"><?php echo htmlspecialchars($txn['plan'] ?? 'Course'); ?></span></td>
                                <td class="py-4 px-4 text-sm text-gray-500 dark:text-gray-400"><?php echo date('M d', strtotime($txn['payment_date'])); ?></td>
                                <td class="py-4 px-4 font-bold">$<?php echo $txn['amount']; ?></td>
                                <td class="py-4 px-4 text-right">
                                    <?php if($txn['status'] == 'completed'): ?>
                                    <span class="text-green-500 text-sm font-bold"><i class="fa-solid fa-circle text-[8px] mr-1"></i> Paid</span>
                                    <?php else: ?>
                                    <span class="text-red-500 text-sm font-bold"><i class="fa-solid fa-circle text-[8px] mr-1"></i> <?php echo ucfirst($txn['status']); ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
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
    
    // Always force dark for admin portal if we want, or rely on storage
    if (!('theme' in localStorage)) {
         htmlElement.classList.add('dark');
         localStorage.setItem('theme', 'dark');
         if(themeIcon) { themeIcon.classList.remove('fa-moon'); themeIcon.classList.add('fa-sun'); }
    } else if (localStorage.getItem('theme') === 'dark') {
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

    // Chart JS config for Admin Sales
    const ctx = document.getElementById('adminChart').getContext('2d');
    
    // Colors
    const isDark = htmlElement.classList.contains('dark');
    let textColor = isDark ? '#94a3b8' : '#64748b';
    let gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';

    const adminChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Revenue ($)',
                data: <?php echo json_encode($data['annualRevenue']); ?>,
                backgroundColor: '#00F0FF',
                borderRadius: 4,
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
        adminChart.options.scales.x.ticks.color = dark ? '#94a3b8' : '#64748b';
        adminChart.options.scales.y.ticks.color = dark ? '#94a3b8' : '#64748b';
        adminChart.options.scales.y.grid.color = dark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
        adminChart.update();
    }
</script>

</body>
</html>
