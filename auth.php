<?php 
require_once 'app/utils/Security.php';
$action = isset($_GET['action']) ? $_GET['action'] : 'login';
include 'includes/header.php'; 
?>

<!-- Minimal Navbar for Auth Pages -->
<nav class="fixed w-full z-50 bg-darkBg/90 backdrop-blur-md py-4 text-white border-b border-darkBorder">
    <div class="container mx-auto px-6 lg:px-12 flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-2 group">
            <i class="fa-solid fa-bolt text-3xl text-neonGreen group-hover:text-electricBlue transition-colors duration-300 drop-shadow-neon"></i>
            <span class="text-2xl font-head font-black tracking-widest">AME</span>
        </a>
        <div class="flex items-center gap-4">
            <button id="themeToggle" class="w-10 h-10 rounded-full flex items-center justify-center bg-white/10 hover:bg-white/20 transition-all border border-white/20">
                <i id="themeIcon" class="fa-solid fa-moon"></i>
            </button>
            <a href="index.php" class="text-gray-300 hover:text-white transition-colors text-sm font-medium"><i class="fa-solid fa-arrow-left mr-2"></i>Back to Home</a>
        </div>
    </div>
</nav>

<section class="min-h-screen py-32 bg-slate-50 dark:bg-darkBg transition-colors relative flex items-center justify-center overflow-hidden">
    <!-- Glow Effects -->
    <div class="absolute top-1/2 left-1/4 w-[500px] h-[500px] bg-neonGreen/10 blur-[150px] rounded-full pointer-events-none transform -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute top-1/2 right-1/4 w-[500px] h-[500px] bg-electricBlue/10 blur-[150px] rounded-full pointer-events-none transform translate-x-1/2 -translate-y-1/2"></div>

    <div class="container mx-auto px-6 relative z-10 w-full max-w-md">
        
        <?php if ($action == 'login'): ?>
        <!-- Login Form -->
        <div class="glass-card rounded-3xl p-8 sm:p-10 shadow-2xl relative" data-aos="zoom-in" data-aos-duration="500">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-head font-bold text-gray-900 dark:text-white mb-2">Welcome Back</h2>
                <p class="text-gray-500 dark:text-gray-400">Enter your core to access your training.</p>
            </div>
            
            <form action="api/auth.php" method="POST" class="space-y-6">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                <div class="relative group">
                    <input type="email" name="email" id="loginEmail" class="float-label-input w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-neonGreen dark:focus:border-neonGreen transition-colors peer" placeholder=" " required>
                    <label for="loginEmail" class="float-label absolute left-0 top-3 text-gray-500 dark:text-gray-400 cursor-text peer-focus:text-neonGreen transition-all duration-300">Email Address</label>
                </div>
                
                <div class="relative group">
                    <input type="password" name="password" id="loginPass" class="float-label-input w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-neonGreen dark:focus:border-neonGreen transition-colors peer pr-10" placeholder=" " required>
                    <label for="loginPass" class="float-label absolute left-0 top-3 text-gray-500 dark:text-gray-400 cursor-text peer-focus:text-neonGreen transition-all duration-300">Password</label>
                    <button type="button" onclick="togglePassword('loginPass', this)" class="absolute right-0 top-4 text-gray-400 hover:text-neonGreen transition-colors">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" class="w-4 h-4 rounded bg-gray-100 border-gray-300 text-neonGreen focus:ring-neonGreen focus:ring-2 accent-neonGreen cursor-pointer">
                        <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Remember me</span>
                    </label>
                    <a href="auth.php?action=forgot" class="text-sm text-neonGreen hover:text-green-400 transition-colors font-medium">Forgot Password?</a>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-neonGreen to-green-500 text-darkBg font-bold py-3 rounded-xl hover:shadow-neon transition-all hover:scale-[1.02] flex items-center justify-center gap-2 group">
                    Sign In <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </button>
            </form>

            <div class="mt-8 text-center border-t border-gray-200 dark:border-white/10 pt-6">
                <p class="text-gray-600 dark:text-gray-400 text-sm">Don't have an account? 
                    <a href="auth.php?action=register" class="text-electricBlue hover:text-blue-400 font-bold transition-colors">Join Academy</a>
                </p>
            </div>
            <!-- Mock Admin Login Link -->
            <div class="text-center mt-4">
               <a href="dashboard-admin.php" class="text-xs text-gray-400 hover:text-neonGreen">(Debug: Try Admin Dashboard)</a>
            </div>
        </div>
        
        <?php elseif ($action == 'register'): ?>
        <!-- Register Form -->
        <div class="glass-card rounded-3xl p-8 sm:p-10 shadow-2xl relative" data-aos="zoom-in" data-aos-duration="500">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-head font-bold text-gray-900 dark:text-white mb-2">Join AME</h2>
                <p class="text-gray-500 dark:text-gray-400">Start your transformation today.</p>
            </div>
            
            <form action="api/auth.php" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="register">
                <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="relative group">
                        <input type="text" name="name" id="regName" class="float-label-input w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-[#D4AF37] transition-colors peer" placeholder=" " required>
                        <label for="regName" class="float-label absolute left-0 top-3 text-gray-500 dark:text-gray-400 cursor-text peer-focus:text-[#D4AF37] transition-all duration-300">Full Name</label>
                    </div>

                    <div class="relative group">
                        <input type="text" name="phone" id="regPhone" class="float-label-input w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-[#D4AF37] transition-colors peer" placeholder=" " required>
                        <label for="regPhone" class="float-label absolute left-0 top-3 text-gray-500 dark:text-gray-400 cursor-text peer-focus:text-[#D4AF37] transition-all duration-300">Phone Number</label>
                    </div>
                </div>

                <div class="relative group">
                    <input type="email" name="email" id="regEmail" class="float-label-input w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-[#D4AF37] transition-colors peer" placeholder=" " required>
                    <label for="regEmail" class="float-label absolute left-0 top-3 text-gray-500 dark:text-gray-400 cursor-text peer-focus:text-[#D4AF37] transition-all duration-300">Email Address</label>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="relative group">
                        <select name="education" class="w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-[#D4AF37] transition-colors appearance-none cursor-pointer" required>
                            <option value="" disabled selected class="text-gray-900">Education</option>
                            <option value="10th" class="text-gray-900">10th</option>
                            <option value="12th" class="text-gray-900">12th</option>
                            <option value="Graduation" class="text-gray-900">Graduation</option>
                            <option value="Post Graduation" class="text-gray-900">Post Graduation</option>
                        </select>
                    </div>

                    <div class="relative group">
                        <select name="course_selection" class="w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-[#D4AF37] transition-colors appearance-none cursor-pointer" required>
                            <option value="" disabled selected class="text-gray-900">Course Selection</option>
                            <option value="AME-CPT" class="text-gray-900">AME-CPT</option>
                            <option value="AME-DPT" class="text-gray-900">AME-DPT</option>
                        </select>
                    </div>
                </div>

                <div class="relative group">
                    <select name="source" id="regSource" onchange="toggleReferral(this.value)" class="w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-[#D4AF37] transition-colors appearance-none cursor-pointer" required>
                        <option value="" disabled selected class="text-gray-900">How did you hear about us?</option>
                        <option value="Friend" class="text-gray-900">Friend</option>
                        <option value="Google" class="text-gray-900">Google</option>
                        <option value="Instagram" class="text-gray-900">Instagram</option>
                        <option value="Other" class="text-gray-900">Other</option>
                    </select>
                </div>

                <div class="relative group hidden" id="referralBox">
                    <input type="text" name="referral_details" id="regReferral" class="float-label-input w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-[#D4AF37] transition-colors peer" placeholder=" ">
                    <label for="regReferral" class="float-label absolute left-0 top-3 text-gray-500 dark:text-gray-400 cursor-text peer-focus:text-[#D4AF37] transition-all duration-300">Referral Details</label>
                </div>
                
                <div class="relative group mt-2 mb-4">
                    <input type="password" name="password" id="regPass" oninput="checkStrength(this.value)" class="float-label-input w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-[#D4AF37] transition-colors peer pr-10" placeholder=" " required>
                    <label for="regPass" class="float-label absolute left-0 top-3 text-gray-500 dark:text-gray-400 cursor-text peer-focus:text-[#D4AF37] transition-all duration-300">Password</label>
                    <button type="button" onclick="togglePassword('regPass', this)" class="absolute right-0 top-4 text-gray-400 hover:text-[#D4AF37] transition-colors">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    <div class="h-1 w-full bg-gray-200 dark:bg-gray-700 mt-2 rounded-full overflow-hidden flex">
                        <div id="strengthBar" class="h-full bg-red-500 w-0 transition-all duration-300"></div>
                    </div>
                </div>

                <script>
                    function toggleReferral(val) {
                        const box = document.getElementById('referralBox');
                        if(val === 'Friend') {
                            box.classList.remove('hidden');
                        } else {
                            box.classList.add('hidden');
                        }
                    }
                </script>

                <button type="submit" class="w-full bg-gradient-to-r from-[#D4AF37] to-[#B8860B] text-darkBg font-bold py-3 mt-4 rounded-xl hover:shadow-neon transition-all hover:scale-[1.02] flex items-center justify-center gap-2 group">
                    Create Account <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </button>
            </form>

            <div class="mt-8 text-center border-t border-gray-200 dark:border-white/10 pt-6">
                <p class="text-gray-600 dark:text-gray-400 text-sm">Already have an account? 
                    <a href="auth.php?action=login" class="text-neonGreen hover:text-green-400 font-bold transition-colors">Sign In</a>
                </p>
            </div>
        </div>

        <?php elseif ($action == 'forgot'): ?>
        <!-- Forgot Password Form -->
        <div class="glass-card rounded-3xl p-8 sm:p-10 shadow-2xl relative" data-aos="zoom-in" data-aos-duration="500">
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-full bg-white/10 text-electricBlue flex items-center justify-center text-3xl mx-auto mb-4 border border-electricBlue/30 shadow-neon-blue">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h2 class="text-3xl font-head font-bold text-gray-900 dark:text-white mb-2">Reset Password</h2>
                <p class="text-gray-500 dark:text-gray-400">Enter your email and we'll send you a recovery link.</p>
            </div>
            
            <form action="api/auth.php" method="POST" class="space-y-6">
                <input type="hidden" name="action" value="forgot">
                <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                <div class="relative group">
                    <input type="email" id="forgotEmail" class="float-label-input w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-electricBlue dark:focus:border-electricBlue transition-colors peer" placeholder=" " required>
                    <label for="forgotEmail" class="float-label absolute left-0 top-3 text-gray-500 dark:text-gray-400 cursor-text peer-focus:text-electricBlue transition-all duration-300">Email Address</label>
                </div>
                
                <button type="submit" class="w-full bg-gradient-to-r from-blue-400 to-electricBlue text-darkBg font-bold py-3 rounded-xl hover:shadow-neon-blue transition-all hover:scale-[1.02] flex items-center justify-center gap-2">
                    Send Recovery Link
                </button>
            </form>

            <div class="mt-8 text-center border-t border-gray-200 dark:border-white/10 pt-6">
                <a href="auth.php?action=login" class="text-gray-500 dark:text-gray-400 hover:text-electricBlue text-sm font-medium transition-colors">
                    <i class="fa-solid fa-arrow-left mr-2"></i>Back to Sign In
                </a>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>

<!-- Scripts for Auth Pages -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();

    // Dark Mode init for isolated pages
    const htmlElement = document.documentElement;
    const themeToggleBtn = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        htmlElement.classList.add('dark');
        if(themeIcon) { themeIcon.classList.remove('fa-moon'); themeIcon.classList.add('fa-sun'); }
    } else {
        if (!('theme' in localStorage)) {
             htmlElement.classList.add('dark');
             localStorage.setItem('theme', 'dark');
             if(themeIcon) { themeIcon.classList.remove('fa-moon'); themeIcon.classList.add('fa-sun'); }
        }
    }

    if(themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
             if (htmlElement.classList.contains('dark')) {
                htmlElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            } else {
                htmlElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        });
    }

    // Toggle Password Visibility
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Simple Password Strength Indicator
    function checkStrength(password) {
        let strength = 0;
        if (password.length > 5) strength += 1;
        if (password.length > 8) strength += 1;
        if (/[A-Z]/.test(password)) strength += 1;
        if (/[0-9]/.test(password)) strength += 1;
        if (/[^A-Za-z0-9]/.test(password)) strength += 1;
        
        const bar = document.getElementById('strengthBar');
        if (!bar) return;

        if (password.length === 0) {
            bar.style.width = '0%';
        } else if (strength <= 2) {
            bar.style.width = '33%';
            bar.className = 'h-full transition-all duration-300 bg-red-500';
        } else if (strength <= 4) {
            bar.style.width = '66%';
            bar.className = 'h-full transition-all duration-300 bg-yellow-500';
        } else {
            bar.style.width = '100%';
            bar.className = 'h-full transition-all duration-300 bg-neonGreen';
        }
    }
</script>

</body>
</html>
