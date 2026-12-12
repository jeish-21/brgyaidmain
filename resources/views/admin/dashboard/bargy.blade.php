<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgyAid - Merit Applicant Details</title>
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
                            bg: '#f8fafc',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>
<body class="min-h-screen md:h-screen flex flex-col md:flex-row antialiased bg-brand-bg text-slate-800 md:overflow-hidden">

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

    <!-- Fixed/Sticky Sidebar -->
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

            <!-- Navigation Links -->
            <nav class="space-y-1.5 pt-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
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
                <a href="{{ route('admin.interviews.index')}}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-calendar-days w-5"></i>
                    <span>Interviews</span>
                </a>
                <a href="{{ route('admin.budget.index') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-wallet w-5"></i>
                    <span>Budget</span>
                </a>
                <a href="{{ route('admin.audit.index') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-shield-halved w-5"></i>
                    <span>Audit Logs</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-chart-pie w-5"></i>
                    <span>Reports</span>
                </a>
                <a href="{{ route('admin.settings.config') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-gear w-5"></i>
                    <span>Settings</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer / Logout -->
        <div class="pt-6 border-t border-slate-800/80">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-slate-700/70 hover:border-slate-600 text-xs font-semibold tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition-all text-center uppercase">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Overlay for mobile sidebar -->
    <div id="sidebar-overlay" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden"></div>

    <!-- Main Content Area (Independent Scrollable) -->
    <main class="flex-1 overflow-y-auto md:h-screen p-4 sm:p-6 lg:p-8 space-y-6">
        
        <!-- Top Navigation Header -->
        <header class="bg-white rounded-2xl p-4 sm:px-6 shadow-sm border border-slate-200/80 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-3 w-full md:w-auto">
                <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Staff Admin</h1>
                <span class="text-slate-300">/</span>
                <span class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Merit Applicant Details</span>
                <span class="ml-2 bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-medium px-3 py-1 rounded-full hidden sm:inline-block">
                    Barangay Taft (District V)
                </span>
            </div>

            <div class="flex items-center space-x-4 w-full md:w-auto justify-end">
                <!-- Generate Post-Audit Report Button -->
                <button class="bg-brand-purple hover:bg-brand-purpleHover text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center space-x-2">
                    <i class="fa-solid fa-file-arrow-down text-sm"></i>
                    <span>Generate Post-Audit Report</span>
                </button>

                <!-- Notification Bell Container -->
                <div class="relative">
                    <button id="notificationBtn" onclick="toggleNotifications(event)" class="relative p-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 transition-all focus:outline-none">
                        <i class="fa-regular fa-bell text-sm"></i>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>

                    <!-- Notifications Dropdown Popup -->
                    <div id="notificationMenu" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-100 z-50 overflow-hidden">
                        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <span class="font-bold text-slate-900 text-sm">Notifications</span>
                                <span class="bg-rose-50 text-rose-600 text-[10px] font-bold px-2 py-0.5 rounded-full">3 New</span>
                            </div>
                            <button class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Mark all as read</button>
                        </div>

                        <div class="divide-y divide-slate-100 max-h-[380px] overflow-y-auto">
                            <div class="p-3.5 hover:bg-slate-50 transition-all flex items-start space-x-3 cursor-pointer">
                                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5 text-xs">
                                    <i class="fa-regular fa-file-lines"></i>
                                </div>
                                <div class="flex-1 space-y-1">
                                    <div class="text-xs text-slate-700"><span class="font-bold text-slate-900">Juana Diaz</span> submitted a new application for review.</div>
                                    <div class="text-[10px] font-medium text-slate-400">2 minutes ago</div>
                                </div>
                                <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0 mt-1.5"></span>
                            </div>
                        </div>

                        <div class="p-3.5 bg-slate-50/50 border-t border-slate-100 text-center">
                            <a href="#" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">View all notifications</a>
                        </div>
                    </div>
                </div>

                <!-- User Profile Info & Dropdown Container -->
                <div class="relative pl-2 border-l border-slate-200">
                    <button id="profileBtn" onclick="toggleProfile(event)" class="flex items-center space-x-3 focus:outline-none text-left group">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">Hon. Robert Tan</div>
                            <div class="text-[10px] text-slate-500">Barangay Taft Chairman</div>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-indigo-700 text-white font-bold text-xs flex items-center justify-center shadow-sm group-hover:bg-indigo-800 transition-all">
                            RT
                        </div>
                    </button>

                    <!-- User Profile Dropdown Popup -->
                    <div id="profileMenu" class="hidden absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-2xl border border-slate-100 z-50 p-4 space-y-4">
                        <div class="flex items-center space-x-3 border-b border-slate-100 pb-3">
                            <div class="w-11 h-11 rounded-xl bg-indigo-700 text-white font-bold text-sm flex items-center justify-center shadow-md shrink-0">RT</div>
                            <div class="overflow-hidden">
                                <div class="text-xs font-extrabold text-slate-900 truncate">SK Chairman Robert Tan</div>
                                <div class="text-[10px] text-slate-500 truncate">Barangay Taft Chairman</div>
                                <div class="text-[9px] font-bold tracking-wider text-slate-400 uppercase mt-1">EMAIL ADDRESS</div>
                                <div class="text-[11px] font-medium text-slate-600 truncate">robert.tan@brgyaid.gov.ph</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Applicant Header Profile Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 px-1">
            <div>
                <span class="text-[11px] font-extrabold tracking-wider text-indigo-600 uppercase block">PRIORITY RANK #01</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-0.5">Ma. Clarissa Santos</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Transparent scoring breakdown, eligibility evidence, and allocation readiness for the top-ranked candidate.</p>
            </div>
            <div class="flex items-center space-x-3 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    Back to Ranking
                </a>
                <a href="#" class="bg-brand-purple hover:bg-brand-purpleHover text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    Open Applicant Profile
                </a>
            </div>
        </div>

        <!-- Main Content Split Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left 2 Columns: Merit Score Breakdown & Scoring Evidence -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Merit Score Breakdown Card -->
                <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-6">
                    <div class="flex items-center space-x-2.5 border-b border-slate-100 pb-4">
                        <i class="fa-solid fa-chart-pie text-slate-700"></i>
                        <h2 class="font-bold text-slate-900 text-sm sm:text-base">Merit Score Breakdown</h2>
                    </div>

                    <!-- Top Score Banner Inside Card -->
                    <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">TOTAL MERIT SCORE</span>
                            <div class="flex items-baseline space-x-2 mt-1">
                                <span class="text-3xl sm:text-4xl font-extrabold text-indigo-700">96.70</span>
                                <span class="text-xs text-slate-400 font-medium">out of 100 points</span>
                            </div>
                        </div>
                        <div class="w-full md:w-56 space-y-1.5">
                            <div class="flex justify-between text-xs font-bold">
                                <span class="text-purple-700">99th percentile</span>
                                <span class="text-slate-500">Rank 1 of 85</span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                <div class="bg-brand-purple h-2 rounded-full" style="width: 99%;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Dual Metrics Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="border border-slate-100 bg-slate-50/50 rounded-2xl p-4 space-y-3">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">ACADEMIC PERFORMANCE • 60%</span>
                            <div class="text-2xl font-extrabold text-slate-900">58.20 / 60</div>
                            <div class="space-y-1 pt-1">
                                <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 97%;"></div>
                                </div>
                                <span class="text-[11px] text-slate-400 block">Based on verified GWA of 1.15</span>
                            </div>
                        </div>

                        <div class="border border-slate-100 bg-slate-50/50 rounded-2xl p-4 space-y-3">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">FINANCIAL NEED • 40%</span>
                            <div class="text-2xl font-extrabold text-slate-900">38.50 / 40</div>
                            <div class="space-y-1 pt-1">
                                <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 96%;"></div>
                                </div>
                                <span class="text-[11px] text-slate-400 block">Household income ₱96,000 annually</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Scoring Evidence Section -->
                <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-5">
                    <div class="flex items-center space-x-2.5 border-b border-slate-100 pb-4">
                        <i class="fa-regular fa-folder-open text-slate-700"></i>
                        <h2 class="font-bold text-slate-900 text-sm sm:text-base">Scoring Evidence</h2>
                    </div>

                    <div class="divide-y divide-slate-100 space-y-4">
                        <!-- Evidence Item 1 -->
                        <div class="flex items-center justify-between pt-2">
                            <div class="space-y-0.5">
                                <div class="font-bold text-slate-900 text-sm">Transcript of Records</div>
                                <div class="text-xs text-slate-400">GWA 1.15 • 97% normalized score</div>
                            </div>
                            <span class="bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-xs font-bold px-3 py-1 rounded-full">
                                Verified Aug 22
                            </span>
                        </div>

                        <!-- Evidence Item 2 -->
                        <div class="flex items-center justify-between pt-4">
                            <div class="space-y-0.5">
                                <div class="font-bold text-slate-900 text-sm">Certificate of Indigency</div>
                                <div class="text-xs text-slate-400">Household below poverty threshold</div>
                            </div>
                            <span class="bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-xs font-bold px-3 py-1 rounded-full">
                                Verified Aug 22
                            </span>
                        </div>

                        <!-- Evidence Item 3 -->
                        <div class="flex items-center justify-between pt-4">
                            <div class="space-y-0.5">
                                <div class="font-bold text-slate-900 text-sm">Income Declaration</div>
                                <div class="text-xs text-slate-400">₱96,000 annual household income</div>
                            </div>
                            <span class="bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-xs font-bold px-3 py-1 rounded-full">
                                Verified Aug 23
                            </span>
                        </div>

                        <!-- Evidence Item 4 -->
                        <div class="flex items-center justify-between pt-4">
                            <div class="space-y-0.5">
                                <div class="font-bold text-slate-900 text-sm">Barangay Residency</div>
                                <div class="text-xs text-slate-400">7 years continuous residence</div>
                            </div>
                            <span class="bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-xs font-bold px-3 py-1 rounded-full">
                                Verified Aug 23
                            </span>
                        </div>
                    </div>
                </section>

            </div>

            <!-- Right Column: Allocation Readiness & Model Integrity -->
            <div class="space-y-6 pb-8">
                
                <!-- Allocation Readiness Card -->
                <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center space-x-2.5">
                            <i class="fa-solid fa-circle-check text-slate-700"></i>
                            <h2 class="font-bold text-slate-900 text-sm sm:text-base">Allocation Readiness</h2>
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                            Approved for Allocation
                        </span>
                    </div>

                    <div class="space-y-3 pt-1">
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">RECOMMENDED GRANT</label>
                            <input type="text" readonly value="₱5,000.00" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-bold text-slate-800">
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">BUDGET SOURCE</label>
                            <input type="text" readonly value="Barangay Taft AY24-25" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-bold text-slate-800">
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">FINAL APPROVER</label>
                            <input type="text" readonly value="Hon. Robert Tan" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-bold text-slate-800">
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="#" class="w-full block text-center bg-brand-purple hover:bg-brand-purpleHover text-white text-xs font-bold py-3 rounded-xl transition-all shadow-sm">
                            View Allocation Record
                        </a>
                    </div>
                </section>

                <!-- Model Integrity Card -->
                <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-3">
                    <div class="flex items-center space-x-2.5 border-b border-slate-100 pb-4">
                        <i class="fa-solid fa-shield-halved text-slate-700"></i>
                        <h2 class="font-bold text-slate-900 text-sm sm:text-base">Model Integrity</h2>
                    </div>

                    <p class="text-xs text-slate-500 leading-relaxed">
                        Score calculated by BrgyAid Merit Model v2.4. Inputs are locked to verified evidence and can no longer be edited.
                    </p>

                    <div class="pt-2 space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">CALCULATION HASH</span>
                        <div class="text-xs font-mono font-semibold text-indigo-600 bg-slate-50 border border-slate-100 p-2.5 rounded-xl break-all">
                            F11C-27A9-0E84-96D2
                        </div>
                    </div>
                </section>

            </div>

        </div>
    </main>

    <script>
        // Toggle Mobile Sidebar
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        // Toggle Notifications Menu
        function toggleNotifications(event) {
            event.stopPropagation();
            const notifMenu = document.getElementById('notificationMenu');
            const profileMenu = document.getElementById('profileMenu');
            if (!profileMenu.classList.contains('hidden')) {
                profileMenu.classList.add('hidden');
            }
            notifMenu.classList.toggle('hidden');
        }

        // Toggle Profile Menu
        function toggleProfile(event) {
            event.stopPropagation();
            const profileMenu = document.getElementById('profileMenu');
            const notifMenu = document.getElementById('notificationMenu');
            if (!notifMenu.classList.contains('hidden')) {
                notifMenu.classList.add('hidden');
            }
            profileMenu.classList.toggle('hidden');
        }

        // Close dropdowns when clicking outside
        window.addEventListener('click', function(e) {
            const notifMenu = document.getElementById('notificationMenu');
            const profileMenu = document.getElementById('profileMenu');
            if (notifMenu && !notifMenu.contains(e.target)) {
                notifMenu.classList.add('hidden');
            }
            if (profileMenu && !profileMenu.contains(e.target)) {
                profileMenu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>