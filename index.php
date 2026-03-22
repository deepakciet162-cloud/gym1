<?php include 'includes/header.php'; ?>
<?php 
// Fake login state check just so navbar links appropriately
$isLoggedIn = isset($_SESSION['user_id']);
?>

<!-- Minimal Navbar Integration -->
<nav id="navbar" class="fixed w-full z-50 transition-all duration-300 bg-transparent py-4 text-white">
    <div class="container mx-auto px-6 lg:px-12 flex justify-between items-center">
        <!-- Logo -->
        <a href="index.php" class="flex items-center gap-2 group">
            <span class="text-2xl font-head font-black tracking-widest text-[#D4AF37]">AME</span>
        </a>

        <!-- Desktop Links -->
        <div class="hidden md:flex items-center space-x-8">
             <a href="#about" class="text-sm font-semibold hover:text-[#D4AF37] transition-colors uppercase tracking-wider">About Us</a>
             <a href="#courses" class="text-sm font-semibold hover:text-[#D4AF37] transition-colors uppercase tracking-wider">Courses</a>
             <a href="#solutions" class="text-sm font-semibold hover:text-[#D4AF37] transition-colors uppercase tracking-wider">Solutions</a>
             <a href="#verify" class="text-sm font-semibold hover:text-[#D4AF37] transition-colors uppercase tracking-wider">Verify Cert</a>
        </div>

        <!-- Auth Actions -->
        <div class="hidden md:flex items-center gap-4">
             <button id="themeToggle" class="w-10 h-10 rounded-full flex items-center justify-center bg-white/10 hover:bg-white/20 transition-all border border-white/20">
                 <i id="themeIcon" class="fa-solid fa-moon text-sm"></i>
             </button>
             <?php if($isLoggedIn): ?>
                <a href="dashboard-user.php" class="bg-gradient-to-r from-[#D4AF37] to-[#B8860B] text-darkBg text-xs font-bold py-2.5 px-6 rounded-md uppercase tracking-wider hover:shadow-neon transition-all hover:scale-105">Dashboard</a>
             <?php else: ?>
                <a href="auth.php?action=login" class="text-xs font-bold py-2.5 px-6 rounded-md border border-[#D4AF37] text-[#D4AF37] uppercase tracking-wider hover:bg-[#D4AF37]/10 transition-colors">Sign In</a>
             <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center pb-20 pt-32 overflow-hidden bg-darkBg text-white">
    <!-- Background Gradient Setup based on Image -->
    <div class="absolute inset-0 bg-gradient-to-b from-[#0F0F0F] via-[#1A1813] to-[#0A0A0A] z-0"></div>
    <!-- Glows -->
    <div class="absolute top-[20%] left-[10%] w-[600px] h-[600px] bg-[#D4AF37]/10 blur-[120px] rounded-full pointer-events-none z-0 mix-blend-screen"></div>
    <div class="absolute top-[40%] right-[-10%] w-[800px] h-[800px] bg-[#B8860B]/5 blur-[150px] rounded-full pointer-events-none z-0"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10 flex flex-col md:flex-row items-center pt-10">
        
        <!-- Hero Text -->
        <div class="md:w-3/5" data-aos="fade-right" data-aos-duration="1000">
            <h1 class="text-5xl md:text-7xl font-head font-bold mb-4 leading-[1.1]">
                <span class="text-gray-200">Transitioning from Fitness Trainer</span><br>
                <span class="text-gradient font-black italic">to Movement Engineer</span>
            </h1>
            <p class="text-gray-400 text-lg md:text-xl mb-10 max-w-xl font-light">
                Elevate your coaching career with science-backed education, practical biomechanics, and premium certifications.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="auth.php?action=register" class="bg-gradient-to-r from-[#D4AF37] to-[#B8860B] text-darkBg font-bold py-4 px-10 rounded-sm hover:shadow-neon transition-all hover:-translate-y-1 text-center text-sm uppercase tracking-widest">
                    Join Now
                </a>
                <a href="#courses" class="bg-transparent border border-gray-600 text-white font-bold py-4 px-10 rounded-sm hover:border-[#D4AF37] hover:text-[#D4AF37] transition-all hover:-translate-y-1 text-center text-sm uppercase tracking-widest hover:bg-white/5">
                    Explore Courses
                </a>
            </div>
        </div>

        <!-- Hero Image (Trainer adjusting client) -->
        <div class="md:w-2/5 mt-12 md:mt-0 relative" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
            <div class="absolute inset-0 bg-gradient-to-t from-darkBg to-transparent z-10 h-full w-full pointer-events-none"></div>
            <img src="https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?q=80&w=800&auto=format&fit=crop" class="w-full object-cover rounded-xl shadow-2xl relative z-0 border border-white/5" alt="Trainer assisting client">
            
            <div class="absolute bottom-10 -left-10 glass-card p-4 rounded-xl z-20 border-l-4 border-[#D4AF37] hidden sm:flex items-center gap-3 animate-bounce shadow-neon bg-[#111111]">
                <div class="w-10 h-10 bg-[#D4AF37]/20 rounded-full flex items-center justify-center text-[#D4AF37]">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h4 class="font-bold text-white text-sm font-head leading-none">Certified Excellence</h4>
                    <p class="text-xs text-gray-400">Join elite AME Alumni</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Separator Golden Line -->
<div class="w-full h-[1px] bg-gradient-to-r from-transparent via-[#D4AF37]/50 to-transparent"></div>

<!-- About Us Section -->
<section id="about" class="py-20 bg-darkBg text-white relative">
    <div class="container mx-auto px-6 lg:px-12" data-aos="fade-up">
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2">
                <!-- Decorative Image Layout -->
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=800&auto=format&fit=crop" class="rounded-xl shadow-2xl border border-[#D4AF37]/20 w-full" alt="Biomechanics Training">
                    <img src="https://plus.unsplash.com/premium_photo-1661265882672-887e5b20ad96?q=80&w=600&auto=format&fit=crop" class="absolute -bottom-10 -right-10 w-2/3 rounded-xl border-4 border-darkBg shadow-2xl" alt="Scientific Training">
                </div>
            </div>
            <div class="md:w-1/2 mt-16 md:mt-0">
                <h3 class="text-[#D4AF37] text-sm font-bold tracking-widest mb-2 font-head uppercase">We Are Redefining Fitness Education in India</h3>
                <h2 class="text-4xl md:text-5xl font-head font-bold mb-6 text-white leading-tight">About Us</h2>
                <ul class="space-y-4 text-gray-400 text-lg">
                    <li class="flex items-start gap-4">
                        <i class="fa-solid fa-microscope text-[#D4AF37] mt-1 text-xl"></i>
                        <span>Modern fitness education platform focused on advanced biomechanics and scientific principles.</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <i class="fa-solid fa-flask text-[#D4AF37] mt-1 text-xl"></i>
                        <span>Rigorous, science-based training approach avoiding traditional guesswork.</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <i class="fa-solid fa-shield-heart text-[#D4AF37] mt-1 text-xl"></i>
                        <span>Emphasis on injury-free and sustainable long-term fitness.</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <i class="fa-solid fa-clipboard-check text-[#D4AF37] mt-1 text-xl"></i>
                        <span>Personalized program design for varied client needs.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Separator Golden Line -->
<div class="w-full h-[1px] bg-gradient-to-r from-transparent via-[#D4AF37]/50 to-transparent"></div>

<!-- Courses Section -->
<section id="courses" class="py-24 bg-[#0A0A0A] relative text-white">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-head font-bold italic mb-4">Elite <span class="text-[#D4AF37]">Courses</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Topics Covered: Biomechanics, Corrective Exercise, Sports Nutrition, Pre/Post Natal, Rehab.</p>
        </div>

        <div class="flex flex-col md:flex-row items-stretch gap-8">
            
            <!-- AME-CPT -->
            <div class="flex-1 glass-card rounded-2xl p-8 border border-[#1A1A1A] hover:border-[#D4AF37] transition-all bg-[#111111]" data-aos="fade-right">
                <h3 class="text-[#D4AF37] text-xl font-bold tracking-widest mb-1 font-head">AME-CPT</h3>
                <h4 class="text-2xl font-bold mb-6 text-white">Certified Personal Trainer</h4>
                <div class="mb-6 pb-6 border-b border-gray-800 space-y-2">
                    <p class="text-white"><i class="fa-solid fa-clock text-[#D4AF37] w-6"></i> Duration: <span class="font-bold">3 Months</span></p>
                    <p class="text-white"><i class="fa-solid fa-mars text-[#D4AF37] w-6"></i> Male Fee: <span class="font-bold">₹25,000</span></p>
                    <p class="text-white"><i class="fa-solid fa-venus text-[#D4AF37] w-6"></i> Female Fee: <span class="font-bold">₹20,000</span></p>
                </div>
                <a href="auth.php?action=register" class="block w-full text-center bg-transparent border border-[#D4AF37] text-[#D4AF37] font-bold py-3 rounded-md hover:bg-[#D4AF37] hover:text-darkBg transition-all uppercase text-sm tracking-wider">Enroll in CPT</a>
            </div>

            <!-- AME-DPT -->
            <div class="flex-1 glass-card rounded-2xl p-8 border-2 border-[#D4AF37] bg-gradient-to-b from-[#1A1813] to-[#0A0A0A] relative overflow-hidden" data-aos="fade-left">
                <div class="absolute top-4 right-4 bg-[#D4AF37] text-darkBg text-xs font-bold px-3 py-1 rounded-full uppercase tracking-widest">Most Advanced</div>
                <h3 class="text-[#D4AF37] text-xl font-bold tracking-widest mb-1 font-head">AME-DPT</h3>
                <h4 class="text-2xl font-bold mb-6 text-white">Movement Specialist</h4>
                <div class="mb-6 pb-6 border-b border-gray-800 space-y-2">
                    <p class="text-white"><i class="fa-solid fa-clock text-[#D4AF37] w-6"></i> Duration: <span class="font-bold">6 Months</span></p>
                    <p class="text-white"><i class="fa-solid fa-mars text-[#D4AF37] w-6"></i> Male Fee: <span class="font-bold">₹45,000</span></p>
                    <p class="text-white"><i class="fa-solid fa-venus text-[#D4AF37] w-6"></i> Female Fee: <span class="font-bold">₹40,000</span></p>
                </div>
                <a href="auth.php?action=register" class="block w-full text-center bg-gradient-to-r from-[#D4AF37] to-[#B8860B] text-darkBg font-bold py-3 rounded-md hover:shadow-neon transition-all uppercase text-sm tracking-wider">Enroll in DPT</a>
            </div>

        </div>
    </div>
</section>

<!-- Separator Golden Line -->
<div class="w-full h-[1px] bg-gradient-to-r from-transparent via-[#D4AF37]/50 to-transparent"></div>

<!-- Solutions: Online Coaching & Consultations -->
<section id="solutions" class="py-24 bg-[#0F0F0F] relative text-white overflow-hidden">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            
            <!-- Online Coaching -->
            <div data-aos="fade-up">
                <h2 class="text-3xl font-head font-bold mb-8 text-[#D4AF37] drop-shadow-md">Online Coaching</h2>
                <div class="space-y-6">
                    <div class="bg-[#111111] p-6 rounded-xl border border-gray-800 flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#1A1A1A] border border-[#D4AF37]/30 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-dumbbell text-[#D4AF37]"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold">Workout Plan</h4>
                            <p class="text-sm text-gray-400 mt-1">Customized biomechanical programming tailored strictly for your body type and goals.</p>
                        </div>
                    </div>
                    <div class="bg-[#111111] p-6 rounded-xl border border-gray-800 flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#1A1A1A] border border-[#D4AF37]/30 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-apple-whole text-[#D4AF37]"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold">Diet Plan</h4>
                            <p class="text-sm text-gray-400 mt-1">Science-based sports nutrition to fuel performance and recovery optimally.</p>
                        </div>
                    </div>
                    <div class="bg-[#111111] p-6 rounded-xl border border-gray-800 flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#1A1A1A] border border-[#D4AF37]/30 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-fire text-[#D4AF37]"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold">Transformation Program</h4>
                            <p class="text-sm text-gray-400 mt-1">Complete lifestyle and physique overhaul with 1-on-1 tracking and accountability.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Online Consultations -->
            <div data-aos="fade-up" data-aos-delay="200">
                <h2 class="text-3xl font-head font-bold mb-8 text-white drop-shadow-md">Online Consultations</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="bg-[#1A1813] p-6 rounded-xl border border-[#D4AF37]/20 hover:border-[#D4AF37]/50 transition-colors">
                        <i class="fa-solid fa-heart-pulse text-2xl text-[#D4AF37] mb-4"></i>
                        <h4 class="text-md font-bold text-white mb-2">Health & Wellness</h4>
                        <p class="text-xs text-gray-400">Holistic guidance for balanced living and metabolic health.</p>
                    </div>
                    <div class="bg-[#1A1813] p-6 rounded-xl border border-[#D4AF37]/20 hover:border-[#D4AF37]/50 transition-colors">
                        <i class="fa-solid fa-person-dress text-2xl text-[#D4AF37] mb-4"></i>
                        <h4 class="text-md font-bold text-white mb-2">Female Fitness</h4>
                        <p class="text-xs text-gray-400">Specialized Pre & Post Natal training approaches.</p>
                    </div>
                    <div class="bg-[#1A1813] p-6 rounded-xl border border-[#D4AF37]/20 hover:border-[#D4AF37]/50 transition-colors">
                        <i class="fa-solid fa-chair text-2xl text-[#D4AF37] mb-4"></i>
                        <h4 class="text-md font-bold text-white mb-2">Workplace Ergonomics</h4>
                        <p class="text-xs text-gray-400">Posture correction and injury prevention for professionals.</p>
                    </div>
                    <div class="bg-[#1A1813] p-6 rounded-xl border border-[#D4AF37]/20 hover:border-[#D4AF37]/50 transition-colors">
                        <i class="fa-solid fa-compass text-2xl text-[#D4AF37] mb-4"></i>
                        <h4 class="text-md font-bold text-white mb-2">Career Counselling</h4>
                        <p class="text-xs text-gray-400">Guidance for trainers wanting to become Movement Engineers.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Separator Golden Line -->
<div class="w-full h-[1px] bg-gradient-to-r from-transparent via-[#D4AF37]/50 to-transparent"></div>

<!-- Certificate Verification -->
<section id="verify" class="py-24 bg-[#0A0A0A] relative text-white">
    <div class="container mx-auto px-6 lg:px-12 max-w-4xl text-center">
        
        <div data-aos="fade-up">
            <h3 class="text-3xl font-head font-bold mb-4">Verify Your Certificate</h3>
            <p class="text-gray-400 mb-10 max-w-lg mx-auto">Confirm the credentials of an AME Certified Professional using their unique Certificate ID.</p>

            <div class="border border-gray-800 bg-[#111111] p-8 md:p-12 rounded-xl shadow-2xl relative overflow-hidden text-left mx-auto">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#D4AF37]/5 rounded-bl-full pointer-events-none"></div>
                
                <form id="verifyForm" class="flex flex-col sm:flex-row gap-4 mb-10">
                    <input type="text" id="certId" placeholder="Enter Certificate Number (e.g. AME-1029)" class="w-full bg-[#1A1A1A] border border-gray-700 p-4 text-white focus:outline-none focus:border-[#D4AF37] transition-colors rounded-md font-mono text-sm">
                    <button type="button" onclick="showCert()" class="bg-gradient-to-r from-[#D4AF37] to-[#B8860B] text-darkBg font-bold px-10 py-4 sm:py-0 rounded-md hover:shadow-neon transition-all hover:bg-white text-sm whitespace-nowrap">Verify Now</button>
                </form>

                <!-- Verified Result Block -->
                <div id="certResult" class="hidden border border-[#D4AF37]/30 bg-gradient-to-br from-[#111111] to-[#1A1A1A] p-8 rounded-lg relative overflow-hidden">
                    <!-- Overlay Badge -->
                    <div class="absolute -right-12 -top-12 opacity-10">
                        <i class="fa-solid fa-certificate text-[150px] text-[#D4AF37]"></i>
                    </div>

                    <div class="flex items-center gap-2 mb-6 border-b border-gray-800 pb-4">
                        <div class="w-3 h-3 rounded-full bg-green-500 animate-pulse shadow-[0_0_10px_#22c55e]"></div>
                        <h4 class="text-sm font-bold text-[#D4AF37] uppercase tracking-widest">Verified Result</h4>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-8 items-center sm:items-start relative z-10">
                        <img src="https://i.pravatar.cc/150?img=11" class="w-32 h-32 object-cover rounded-lg border-2 border-[#D4AF37] shadow-lg" alt="Student Photo">
                        <div class="space-y-3 text-sm flex-1 text-center sm:text-left">
                            <p class="flex justify-between border-b border-gray-800 pb-1"><span class="text-gray-500">Student Name:</span> <strong class="text-white text-base">Rahul Sharma</strong></p>
                            <p class="flex justify-between border-b border-gray-800 pb-1"><span class="text-gray-500">Unique ID:</span> <strong class="text-white font-mono">AME-102947</strong></p>
                            <p class="flex justify-between border-b border-gray-800 pb-1"><span class="text-gray-500">Course:</span> <strong class="text-[#D4AF37]">AME-CPT (Certified Personal Trainer)</strong></p>
                            <p class="flex justify-between border-b border-gray-800 pb-1"><span class="text-gray-500">Issue Date:</span> <strong class="text-gray-300">12th August 2024</strong></p>
                            <p class="flex justify-between border-b border-gray-800 pb-1"><span class="text-gray-500">Valid Till:</span> <strong class="text-gray-300">Lifetime Validity</strong></p>
                            <p class="flex justify-between pt-2"><span class="text-gray-500">Status:</span> <span class="bg-green-500/20 text-green-500 px-3 py-1 rounded text-xs font-bold border border-green-500/50 uppercase tracking-widest inline-block">Authentic & Active</span></p>
                        </div>
                    </div>
                </div>

                <script>
                    function showCert() {
                        const val = document.getElementById('certId').value;
                        if(val.length > 3) {
                            document.getElementById('certResult').classList.remove('hidden');
                        }
                    }
                </script>
            </div>
        </div>

    </div>
</section>

<!-- Include Footer -->
<?php include 'includes/footer.php'; ?>
