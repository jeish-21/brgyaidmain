<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgyAid - Interview Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                            bg: '#f8fafc',
                        }
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>
<body class="min-h-screen flex flex-col md:flex-row antialiased bg-brand-bg text-slate-800">

    <!-- Mobile Header -->
    <div class="md:hidden flex items-center justify-between bg-brand-sidebar text-white px-5 py-4 border-b border-gray-800 z-30 sticky top-0">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white text-sm shadow">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <span class="font-bold text-lg tracking-tight">BrgyAid</span>
        </div>
        <button onclick="toggleMobileSidebar()" class="text-gray-300 hover:text-white focus:outline-none text-xl p-1">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <!-- Sidebar -->
   <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-brand-sidebar text-gray-300 flex flex-col justify-between p-5 transform -translate-x-full md:translate-x-0 md:sticky md:top-0 md:h-screen transition-transform duration-300 ease-in-out shadow-xl md:shadow-none shrink-0 overflow-y-auto">
        <div class="space-y-6">
            <!-- Logo -->
            <div class="flex items-center space-x-3 px-2 pt-1">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white text-lg shadow-md">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <span class="font-bold text-xl text-white tracking-wide">BrgyAid</span>
            </div>

            <!-- Staff Jurisdiction Badge -->
            <div class="bg-slate-800/80 border border-slate-700/60 rounded-2xl p-3 text-center space-y-1">
                <span class="text-[10px] font-bold tracking-wider text-slate-400 uppercase block">STAFF JURISDICTION</span>
                <span class="text-xs font-extrabold tracking-wider text-amber-400 block">BARANGAY TAFT</span>
            </div>

            <nav class="space-y-1.5 pt-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-white bg-brand-active border border-slate-700/50 shadow-sm transition-all">
                    <i class="fa-solid fa-house w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.applications.index') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-file-lines w-5"></i>
                    <span>Applications</span>
                </a>
                <a href="{{ route('admin.document-verification.certi') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-folder-open w-5"></i>
                    <span>Doc Verification</span>
                </a>
              
                <a href="#" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-wallet w-5"></i>
                    <span>Interviews</span>
                </a>
                <a href="#" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-wallet w-5"></i>
                    <span>Budget</span>
                </a>
                <a href="#" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-shield-halved w-5"></i>
                    <span>Audit Logs</span>
                </a>
                <a href="#" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-chart-pie w-5"></i>
                    <span>Reports</span>
                </a>
                <a href="#" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-gear w-5"></i>
                    <span>Settings</span>
                </a>
            </nav>
        </div>

        <div class="pt-6 border-t border-slate-800/80">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-slate-700/70 hover:border-slate-600 text-xs font-semibold tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition-all text-center uppercase">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div id="sidebar-overlay" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden"></div>

    <!-- Main Content Area -->
    <main class="flex-1 overflow-y-auto min-h-screen p-4 sm:p-6 lg:p-8 space-y-6">
        
        <!-- Header -->
        <header class="bg-white rounded-2xl p-4 sm:px-6 shadow-sm border border-slate-200/80 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-3 w-full md:w-auto">
                <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Staff Admin</h1>
                <span class="text-slate-300">/</span>
                <span class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Interview Details</span>
                <span class="ml-2 bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-medium px-3 py-1 rounded-full hidden sm:inline-block">
                    Barangay Taft (District V)
                </span>
            </div>

            <div class="flex items-center space-x-4 w-full md:w-auto justify-end">
                <button class="bg-brand-purple hover:bg-brand-purpleHover text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center space-x-2">
                    <i class="fa-solid fa-file-arrow-down text-sm"></i>
                    <span>Generate Post-Audit Report</span>
                </button>

                <button class="relative p-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 transition-all">
                    <i class="fa-regular fa-bell text-sm"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>

                <div class="flex items-center space-x-3 pl-2 border-l border-slate-200">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-bold text-slate-900">Hon. Robert Tan</div>
                        <div class="text-[10px] text-slate-500">Barangay Taft Chairman</div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-white font-bold text-xs flex items-center justify-center shadow-sm">
                        RT
                    </div>
                </div>
            </div>
        </header>

        <!-- Session Banner & Main Actions -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-extrabold text-brand-purple uppercase tracking-wider block mb-1">CONFIRMED PANEL INTERVIEW</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Mateo Dela Cruz • Aug 28, 2024</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Session brief and evaluation workspace for the Barangay Taft scholarship committee.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 px-3 py-2 transition-colors">
                    Return To Dashboard
                </a>
                <button class="border border-slate-200 hover:bg-slate-100 bg-white text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    Reschedule
                </button>
                <a href="#" class="bg-brand-purple hover:bg-brand-purpleHover text-white text-xs font-bold px-5 py-2.5 rounded-xl transition-all shadow-sm">
                    Open Applicant Profile
                </a>
            </div>
        </div>

        <!-- Two-Column Workspace Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Column: Session Info & Evaluation Form -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Session Information Card -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-5">
                    <div class="flex items-center space-x-2.5">
                        <i class="fa-regular fa-calendar-check text-slate-700 text-base"></i>
                        <h3 class="font-bold text-slate-900 text-base">Session Information</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="space-y-1">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">DATE</span>
                            <div class="flex items-center space-x-2.5 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-semibold">
                                <i class="fa-regular fa-calendar text-slate-400"></i>
                                <span>Wednesday, Aug 28, 2024</span>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">TIME</span>
                            <div class="flex items-center space-x-2.5 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-semibold">
                                <i class="fa-regular fa-clock text-slate-400"></i>
                                <span>10:00–10:30 AM</span>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">LOCATION</span>
                            <div class="flex items-center space-x-2.5 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-semibold">
                                <i class="fa-solid fa-location-dot text-slate-400"></i>
                                <span>Panel Room A</span>
                            </div>
                        </div>
                    </div>

                    <!-- Applicant Subcard -->
                    <div class="bg-slate-50/70 border border-slate-200/60 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center space-x-3.5">
                            <div class="w-11 h-11 rounded-xl bg-indigo-100 text-brand-purple font-extrabold text-sm flex items-center justify-center shadow-xs">
                                MD
                            </div>
                            <div>
                                <div class="font-bold text-slate-900 text-sm">Mateo Dela Cruz</div>
                                <div class="text-xs text-slate-500 font-medium mt-0.5">
                                    BS Civil Engineering • GWA 1.30 • Household income ₱118,000
                                </div>
                            </div>
                        </div>
                        <span class="inline-flex items-center self-start sm:self-center px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                            All documents verified
                        </span>
                    </div>
                </div>

                <!-- Panel Evaluation Form Card -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-5">
                    <div class="flex items-center space-x-2.5 border-b border-slate-100 pb-4">
                        <i class="fa-regular fa-clipboard text-slate-700 text-base"></i>
                        <h3 class="font-bold text-slate-900 text-base">Panel Evaluation Form</h3>
                    </div>

                    <div class="space-y-4 divide-y divide-slate-100">
                        <div class="pt-2 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-slate-900 text-xs sm:text-sm">Academic motivation</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">0–10 points</div>
                            </div>
                            <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-3 py-1.5 rounded-xl">Not scored</span>
                        </div>

                        <div class="pt-4 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-slate-900 text-xs sm:text-sm">Community involvement</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">0–10 points</div>
                            </div>
                            <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-3 py-1.5 rounded-xl">Not scored</span>
                        </div>

                        <div class="pt-4 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-slate-900 text-xs sm:text-sm">Financial need context</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">0–10 points</div>
                            </div>
                            <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-3 py-1.5 rounded-xl">Not scored</span>
                        </div>

                        <div class="pt-4 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-slate-900 text-xs sm:text-sm">Communication and readiness</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">0–10 points</div>
                            </div>
                            <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-3 py-1.5 rounded-xl">Not scored</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Panel Members & Applicant Preparation -->
            <div class="space-y-6">
                
                <!-- Panel Members Card -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-4">
                    <div class="flex items-center space-x-2.5 border-b border-slate-100 pb-3">
                        <i class="fa-solid fa-users text-slate-700 text-sm"></i>
                        <h3 class="font-bold text-slate-900 text-base">Panel Members</h3>
                    </div>

                    <div class="space-y-3.5">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-slate-200"></div>
                                <span class="text-xs font-bold text-slate-800">Hon. Robert Tan • Chair</span>
                            </div>
                            <i class="fa-solid fa-check text-emerald-500 text-xs"></i>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-slate-200"></div>
                                <span class="text-xs font-bold text-slate-800">Dr. Elena Reyes • Education</span>
                            </div>
                            <i class="fa-solid fa-check text-emerald-500 text-xs"></i>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-slate-200"></div>
                                <span class="text-xs font-bold text-slate-800">Ms. Grace Villamor • Social Welfare</span>
                            </div>
                            <i class="fa-solid fa-check text-emerald-500 text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Applicant Preparation Card -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-4">
                    <div class="flex items-center space-x-2.5">
                        <i class="fa-solid fa-book-open text-slate-700 text-sm"></i>
                        <h3 class="font-bold text-slate-900 text-base">Applicant Preparation</h3>
                    </div>

                    <p class="text-xs text-slate-500 leading-relaxed">
                        Focus on Mateo's transition from senior high school to Civil Engineering and verify his plan to maintain scholarship standing.
                    </p>

                    <div class="space-y-2.5 pt-2">
                        <button class="w-full py-2.5 px-4 bg-slate-50 hover:bg-slate-100 border border-slate-200/80 rounded-xl text-xs font-bold text-slate-700 transition-all flex items-center justify-center space-x-2">
                            <i class="fa-solid fa-print text-slate-500"></i>
                            <span>Print Interview Packet</span>
                        </button>

                        <button class="w-full py-2.5 px-4 bg-brand-purple hover:bg-brand-purpleHover text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center space-x-2 shadow-sm">
                            <i class="fa-solid fa-play text-[10px]"></i>
                            <span>Start Evaluation</span>
                        </button>
                    </div>
                </div>

            </div>

        </div>

    </main>

    <script>
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>