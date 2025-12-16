<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nickel's Vehicle Booking System</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(
                135deg,
                #0f172a 0%,
                #1e293b 50%,
                #0f172a 100%
            );
        }

        .text-shadow-lg {
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.4);
        }
    </style>
</head>

<body class="antialiased gradient-bg text-white min-h-screen">

    <!-- Header -->
    <header class="fixed inset-x-0 top-0 z-50 bg-blue-900/90 backdrop-blur-lg">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <!-- Logo -->
                <a href="/" class="flex items-center space-x-2">
                    <span class="text-3xl font-black text-white tracking-tight">Nickel</span>
                    <span class="text-3xl font-black text-blue-400 tracking-tight">VBS</span>
                </a>

                <!-- Navigation -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#about" class="text-sm font-semibold text-blue-200 hover:text-white transition">
                        About
                    </a>
                    <a href="#features" class="text-sm font-semibold text-blue-200 hover:text-white transition">
                        Features
                    </a>
                    <a href="#contact" class="text-sm font-semibold text-blue-200 hover:text-white transition">
                        Contact
                    </a>
                </nav>

                <!-- CTA -->
                <a href="/login"
                   class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-900/50 transition-all duration-300 hover:bg-blue-600 hover:shadow-xl hover:-translate-y-0.5">
                    Login to System
                </a>

            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative min-h-screen pt-32 pb-20 overflow-hidden flex items-center">

        <!-- Decorative Blur -->
        <div class="absolute top-24 right-10 w-72 h-72 bg-blue-700 rounded-full blur-3xl opacity-30 animate-pulse"></div>
        <div class="absolute bottom-24 left-10 w-72 h-72 bg-blue-800 rounded-full blur-3xl opacity-30 animate-pulse" style="animation-delay:2s;"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 text-center">

            <!-- Badge -->
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-800/80 text-blue-200 text-sm font-semibold mb-8">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Trusted Vehicle Management System
            </div>

            <!-- Title -->
            <h1 class="max-w-6xl mx-auto text-6xl md:text-7xl lg:text-8xl font-black tracking-wide leading-tight text-shadow-lg">
                Manage Fleet Bookings
                <span class="block mt-3 bg-gradient-to-r from-blue-400 to-blue-200 bg-clip-text text-transparent">
                    More Efficiently
                </span>
            </h1>

            <!-- Description -->
            <p class="mt-16 max-w-4xl mx-auto text-xl md:text-2xl text-blue-200 font-medium leading-relaxed">
                Nickel Company's Vehicle Booking System (VBS) by Dina Aaliyah.
                An integrated solution for operational efficiency and transparency
                in vehicle usage.
            </p>

            <!-- CTA Button -->
            <div class="mt-14">
                <a href="/login"
                   class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-10 py-4 text-lg font-bold text-white shadow-xl shadow-blue-900/50 transition-all duration-300 hover:bg-blue-600 hover:shadow-2xl hover:-translate-y-1">
                    Access the System Now
                    <svg class="w-5 h-5 ml-2 transition-transform group-hover:translate-x-1"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>

        </div>
    </section>

</body>
</html>
