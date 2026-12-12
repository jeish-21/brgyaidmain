<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgyAid - Profile Settings</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            sidebar: '#111422',
                            active: '#1e2439',
                            purple: '#5638d2',
                            purpleHover: '#482cb8',
                            bg: '#f3f5f8',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f5f8;
            color: #1a202c;
        }
    </style>
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => 'profile'])
    <div class="student-main-panel">
        @include('student.partials.topbar')
<main class="flex-1 overflow-y-auto min-h-screen p-4 sm:p-6 lg:p-8 space-y-6">
        
        <!-- Header Title -->
        <header class="pb-2">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                BrgyAid: Profile Settings
            </h1>
        </header>

        <form action="{{ route('student.dashboard') }}" method="GET" class="space-y-6">
            @csrf

            <!-- 1. PERSONAL INFORMATION -->
            <section class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200/80 space-y-5">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">PERSONAL INFORMATION</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                    <!-- Full Name -->
                    <div class="md:col-span-8">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Full Name</label>
                        <input type="text" name="full_name" value="Maria Santos" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Date of Birth -->
                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Date of Birth</label>
                        <input type="text" name="dob" value="10/12/2002" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Gender -->
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Gender</label>
                        <select name="gender" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="Female" selected>Female</option>
                            <option value="Male">Male</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <!-- Contact Number -->
                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Contact Number</label>
                        <input type="text" name="contact_number" value="09171234567" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Email Address -->
                    <div class="md:col-span-5">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Email Address</label>
                        <input type="email" name="email" value="maria.santos@gmail.com" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </section>

            <!-- 2. ADDRESS & BARANGAY DETAILS -->
            <section class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200/80 space-y-5">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">ADDRESS & BARANGAY DETAILS</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Barangay -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Barangay</label>
                        <input type="text" name="barangay" value="Barangay Taft" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Municipality/City -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Municipality/City</label>
                        <input type="text" name="city" value="Surigao City" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Province -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Province</label>
                        <input type="text" name="province" value="Surigao del Norte" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Zip Code -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Zip Code</label>
                        <input type="text" name="zip_code" value="8400" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </section>

            <!-- 3. SCHOLARSHIP & BANKING DETAILS -->
            <section class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200/80 space-y-5">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">SCHOLARSHIP & BANKING DETAILS</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                    <!-- Scholar ID -->
                    <div class="md:col-span-5">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Scholar ID</label>
                        <input type="text" name="scholar_id" value="BT-2024-0847" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Scholarship Program -->
                    <div class="md:col-span-7">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Scholarship Program</label>
                        <input type="text" name="scholarship_program" value="Barangay Taft Educational Grant" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Bank Name -->
                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Bank Name</label>
                        <input type="text" name="bank_name" value="Landbank of the Philippines" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Bank Account Number -->
                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Bank Account Number</label>
                        <input type="text" name="bank_account_number" value="1234-5678-90" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Account Holder Name -->
                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Account Holder Name</label>
                        <input type="text" name="account_holder_name" value="Maria Santos" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </section>

            <!-- Bottom Action Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-2">
                <a href="{{ route('student.dashboard') }}" class="px-6 py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 shadow-sm transition-all">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-3 rounded-xl bg-brand-purple hover:bg-brand-purpleHover text-white text-xs font-bold shadow-md transition-all">
                    Save Changes
                </button>
            </div>

        </form>

    </main>
    </div>

    <!-- JavaScript Handlers -->
    <script>
    </script>
</body>
</html>