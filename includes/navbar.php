<!-- Navbar -->
<nav id="navbar" class="fixed w-full z-50 transition-all duration-300 bg-transparent py-4 text-white">
    <div class="container mx-auto px-6 lg:px-12 flex justify-between items-center">
        <!-- Logo -->
        <a href="index.php" class="flex items-center gap-2 group">
            <i class="fa-solid fa-bolt text-3xl text-neonGreen group-hover:text-electricBlue transition-colors duration-300 drop-shadow-neon"></i>
            <span class="text-2xl font-head font-black tracking-tight relative">FIT<span class="text-neonGreen">ACADEMY</span></span>
        </a>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center space-x-8">
            <a href="index.php" class="font-medium hover:text-neonGreen transition-colors">Home</a>
            <a href="index.php#programs" class="font-medium hover:text-neonGreen transition-colors">Programs</a>
            <a href="index.php#trainers" class="font-medium hover:text-neonGreen transition-colors">Trainers</a>
            <a href="index.php#pricing" class="font-medium hover:text-neonGreen transition-colors">Pricing</a>
            
            <!-- Dark Mode Toggle -->
            <button id="themeToggle" class="w-10 h-10 rounded-full flex items-center justify-center bg-white/10 backdrop-blur-md hover:bg-white/20 transition-all border border-white/20">
                <i id="themeIcon" class="fa-solid fa-moon"></i>
            </button>

            <!-- Auth Buttons -->
            <a href="auth.php" class="font-medium hover:text-electricBlue transition-colors">Login</a>
            <a href="auth.php?action=register" class="bg-gradient-to-r from-neonGreen to-green-500 text-darkBg font-bold py-2 px-6 rounded-full hover:shadow-neon transition-all hover:scale-105">Join Now</a>
        </div>

        <!-- Mobile Menu Tab -->
        <div class="md:hidden flex items-center gap-4">
            <button id="mobileThemeToggle" class="w-10 h-10 rounded-full flex items-center justify-center bg-white/10 backdrop-blur-md hover:bg-white/20 transition-all border border-white/20">
                <i id="mobileThemeIcon" class="fa-solid fa-moon"></i>
            </button>
            <button id="mobileMenuBtn" class="text-2xl focus:outline-none focus:text-neonGreen">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div id="mobileMenu" class="fixed inset-0 bg-darkBg/95 backdrop-blur-xl z-40 transform translate-x-full transition-transform duration-300 pt-24 px-6">
        <div class="flex flex-col space-y-6 text-center text-white">
            <a href="index.php" class="text-2xl font-head font-bold hover:text-neonGreen transition-colors mobile-link">Home</a>
            <a href="index.php#programs" class="text-2xl font-head font-bold hover:text-neonGreen transition-colors mobile-link">Programs</a>
            <a href="index.php#trainers" class="text-2xl font-head font-bold hover:text-neonGreen transition-colors mobile-link">Trainers</a>
            <a href="index.php#pricing" class="text-2xl font-head font-bold hover:text-neonGreen transition-colors mobile-link">Pricing</a>
            
            <div class="h-px bg-white/20 w-1/2 mx-auto my-4"></div>
            
            <a href="auth.php" class="text-xl font-medium hover:text-electricBlue transition-colors mobile-link">Login</a>
            <a href="auth.php?action=register" class="bg-gradient-to-r from-neonGreen to-green-500 text-darkBg font-bold py-3 px-8 rounded-full hover:shadow-neon inline-block mx-auto mobile-link">Join Now</a>
        </div>
        <button id="closeMobileMenuBtn" class="absolute top-6 right-6 text-3xl text-white hover:text-neonGreen focus:outline-none">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</nav>
