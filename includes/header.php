<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FIT | Premium Fitness Academy</title>
    <meta name="description" content="Transform your life with FIT Academy. Premium fitness programs, personal training, and expert guidance.">
    <!-- PWA Manifest -->
    <link rel="manifest" href="manifest.json">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;600;800;900&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <!-- Tailwind CSS (Play CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        head: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        neonGreen: '#D4AF37', // Gold
                        electricBlue: '#B8860B', // Dark Goldenrod
                        darkBg: '#0A0A0A', // Deep Black
                        darkCard: '#141414', // Slightly lighter black
                        darkBorder: '#2A2A2A', // Subtle border
                        bronze: '#CD7F32'
                    },
                    boxShadow: {
                        'neon': '0 0 10px rgba(212, 175, 55, 0.4), 0 0 20px rgba(212, 175, 55, 0.2)',
                        'neon-blue': '0 0 10px rgba(184, 134, 11, 0.4), 0 0 20px rgba(184, 134, 11, 0.2)',
                    }
                }
            }
        }
    </script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-darkBg dark:text-white transition-colors duration-300 font-sans antialiased overflow-x-hidden">

    <!-- Global Loader -->
    <div id="loader" class="fixed inset-0 z-[100] bg-darkBg flex items-center justify-center transition-opacity duration-500">
        <div class="relative w-20 h-20">
            <div class="absolute inset-0 border-4 border-t-neonGreen border-r-transparent border-b-electricBlue border-l-transparent rounded-full animate-spin"></div>
            <div class="absolute inset-2 border-4 border-t-electricBlue border-r-transparent border-b-neonGreen border-l-transparent rounded-full animate-spin-reverse"></div>
            <div class="absolute inset-0 flex items-center justify-center text-white font-head font-bold text-xl">AME</div>
        </div>
    </div>
