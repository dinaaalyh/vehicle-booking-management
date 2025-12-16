<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Nickel's Vehicle Booking System</title>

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

        .glass-effect {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(59, 130, 246, 0.2);
        }
    </style>
</head>

<body class="antialiased gradient-bg text-white min-h-screen flex items-center justify-center p-6">

    <!-- Decorative Blur -->
    <div class="absolute top-24 right-10 w-72 h-72 bg-blue-700 rounded-full blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-24 left-10 w-72 h-72 bg-blue-800 rounded-full blur-3xl opacity-30 animate-pulse" style="animation-delay:2s;"></div>

    <!-- Login Card -->
    <div class="relative w-full max-w-md">
        
        <!-- Logo Section -->
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center space-x-2 mb-6">
                <span class="text-4xl font-black text-white tracking-tight">Nickel</span>
                <span class="text-4xl font-black text-blue-400 tracking-tight">VBS</span>
            </a>
            <p class="text-blue-200 text-sm font-medium">Vehicle Booking System</p>
        </div>

        <!-- Login Form Card -->
        <div class="glass-effect rounded-2xl shadow-2xl p-8">
            
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-white mb-2">Welcome Back!</h1>
                <p class="text-blue-200 text-sm">Please login to access the system</p>
            </div>

            <form method="POST" action="/login">
                 @csrf
                <!-- Username Field -->
                <div class="mb-6">
                    <label for="username" class="block text-sm font-semibold text-blue-100 mb-2">
                        Username *
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required
                        autofocus
                        placeholder="Enter your username"
                        class="w-full px-4 py-3 bg-slate-800/50 border-2 border-blue-900/50 rounded-lg text-white placeholder-blue-300/50 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                    >
                </div>

                <!-- Password Field -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-semibold text-blue-100 mb-2">
                        Password *
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        placeholder="••••••••"
                        class="w-full px-4 py-3 bg-slate-800/50 border-2 border-blue-900/50 rounded-lg text-white placeholder-blue-300/50 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                    >
                </div>

                <!-- Login Button -->
                <button 
                    type="submit"
                    class="w-full bg-blue-700 text-white text-base font-bold px-6 py-3.5 rounded-xl shadow-lg shadow-blue-900/50 transition-all duration-300 hover:bg-blue-600 hover:shadow-xl hover:-translate-y-0.5">
                    Login to System
                </button>

            </form>

            <!-- Warning Notice -->
            <div class="mt-8 pt-6 border-t border-blue-900/30">
                <div class="bg-blue-900/30 border border-blue-700/30 p-4 rounded-lg">
                    <p class="text-blue-200 text-sm text-center leading-relaxed">
                        <span class="font-semibold text-blue-100">Warning:</span> Only authorized stakeholders may access this system. 
                        Violations will be subject to penalties in accordance with applicable laws.
                    </p>
                </div>
            </div>

        </div>

        <!-- Footer -->
        <div class="text-center mt-6">
            <p class="text-blue-300/60 text-sm">
                © 2025 Nickel Company. Developed by Dina Aaliyah
            </p>
        </div>

    </div>

</body>
</html>