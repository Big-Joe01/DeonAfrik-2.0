<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo SITE_NAME; ?> - <?php echo SITE_TAGLINE; ?>. Discover exclusive properties, modern villas, and high-end developments across the African continent.">
    
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' | ' . SITE_TAGLINE; ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-': {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#0f1d4a',
                        },
                        dark: {
                            50: '#f8fafc',
                            100: '#e2e8f0',
                            200: '#cbd5e1',
                            300: '#94a3b8',
                            400: '#64748b',
                            500: '#475569',
                            600: '#334155',
                            700: '#1e293b',
                            800: '#0f172a',
                            900: '#0a0f1e',
                            950: '#050810',
                        },
                        luxury: {
                            950: '#030508',
                            900: '#070b12',
                            800: '#0c1420',
                            700: '#111d2e',
                            600: '#16263c',
                            500: '#1e3450',
                            400: '#253a50',
                            300: '#34568a',
                            200: '#4f6dbc',
                            100: '#89a5d0',
                        }
                    },
                    fontFamily: {
                        display: ['Sora', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                        mono: ['Space Grotesk', 'monospace'],
                    }
                }
            }
        }
    </script>
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-dark-950 text-white antialiased">
    <!-- Animated Background -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute top-1/4 -left-32 w-96 h-96 rounded-full animate-float" style="background: radial-gradient(circle, rgba(34,211,238,0.10) 0%, transparent 70%);"></div>
        <div class="absolute top-2/3 -right-32 w-80 h-80 rounded-full animate-float" style="background: radial-gradient(circle, rgba(59,130,246,0.06) 0%, transparent 70%); animation-delay: 2s;"></div>
        <div class="absolute bottom-1/4 left-1/3 w-64 h-64 rounded-full animate-float" style="background: radial-gradient(circle, rgba(34,211,238,0.05) 0%, transparent 70%); animation-delay: 4s;"></div>
        <div class="absolute inset-0 opacity-[0.015]" style="background-image: linear-gradient(rgba(34,211,238,0.22) 1px, transparent 1px), linear-gradient(90deg, rgba(34,211,238,0.22) 1px, transparent 1px); background-size: 80px 80px;"></div>
    </div>

    <!-- Navigation -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <a href="index.php" class="relative flex items-center gap-2 group">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-brand--400 to-brand--700 flex items-center justify-center">
                            <span class="font-display text-dark-950 font-bold text-lg">D</span>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-display text-xl font-bold text-white tracking-wide">
                            Deon<span class="text-brand--400">Afrik</span>
                        </span>
                        <span class="text-[8px] font-mono uppercase tracking-[0.35em] text-white/30 -mt-0.5">
                            Luxury Estates
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center gap-1">
                    <a href="#home" class="nav-link relative px-4 py-2 text-sm font-body text-white/60 hover:text-brand--300 transition-colors duration-300">Home</a>
                    <a href="#about" class="nav-link relative px-4 py-2 text-sm font-body text-white/60 hover:text-brand--300 transition-colors duration-300">About</a>
                    <a href="#properties" class="nav-link relative px-4 py-2 text-sm font-body text-white/60 hover:text-brand--300 transition-colors duration-300">Properties</a>
                    <a href="#services" class="nav-link relative px-4 py-2 text-sm font-body text-white/60 hover:text-brand--300 transition-colors duration-300">Services</a>
                    <a href="#contact" class="nav-link relative px-4 py-2 text-sm font-body text-white/60 hover:text-brand--300 transition-colors duration-300">Contact</a>
                </div>

                <!-- Desktop CTA -->
                <div class="hidden lg:flex items-center gap-4">
                    <a href="#contact" class="btn-outline">Schedule Viewing</a>
                </div>

                <!-- Mobile menu button -->
                <button id="mobile-menu-btn" class="lg:hidden relative w-10 h-10 flex items-center justify-center text-white/70 hover:text-brand--400 transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="fixed inset-0 z-40 lg:hidden hidden">
        <div class="absolute inset-0 bg-dark-950/95 backdrop-blur-xl"></div>
        <div class="relative flex flex-col items-center justify-center h-full gap-8">
            <a href="#home" class="mobile-nav-link font-display text-3xl text-white/70 hover:text-brand--300 transition-colors duration-300">Home</a>
            <a href="#about" class="mobile-nav-link font-display text-3xl text-white/70 hover:text-brand--300 transition-colors duration-300">About</a>
            <a href="#properties" class="mobile-nav-link font-display text-3xl text-white/70 hover:text-brand--300 transition-colors duration-300">Properties</a>
            <a href="#services" class="mobile-nav-link font-display text-3xl text-white/70 hover:text-brand--300 transition-colors duration-300">Services</a>
            <a href="#contact" class="mobile-nav-link font-display text-3xl text-white/70 hover:text-brand--300 transition-colors duration-300">Contact</a>
            <a href="#contact" class="btn-primary mt-4">Schedule Viewing</a>
        </div>
        <button id="mobile-menu-close" class="absolute top-6 right-6 w-10 h-10 flex items-center justify-center text-white/70 hover:text-brand--400">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- Main Content -->
    <main class="relative z-10">
