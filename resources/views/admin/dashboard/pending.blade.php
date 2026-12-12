<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgyAid - Pending Verification</title>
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

            <!-- Navigation Links -->
            <nav class="space-y-1.5 pt-2">
               <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-white bg-brand-active border border-slate-700/50 shadow-sm transition-all">
                    <i class="fa-solid fa-house w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-file-lines w-5"></i>
                    <span>Applications</span>
                </a>
               
                 <a href="#" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-calendar-days w-5"></i>
                    <span>Doc Verification</span>
                </a>
                <a href="#" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-calendar-days w-5"></i>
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

    <!-- Main Content Area -->
    <main class="flex-1 overflow-y-auto min-h-screen p-4 sm:p-6 lg:p-8 space-y-6">
        
        <!-- Top Navigation Header -->
        <header class="bg-white rounded-2xl p-4 sm:px-6 shadow-sm border border-slate-200/80 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-3 w-full md:w-auto">
                <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Staff Admin</h1>
                <span class="text-slate-300">/</span>
                <span class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Pending Verification</span>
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

                <!-- Notification Bell -->
                <button class="relative p-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 transition-all">
                    <i class="fa-regular fa-bell text-sm"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>

                <!-- User Profile Info -->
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

        <!-- Page Sub-Header & Action Row -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-2">
            <div>
                <span class="text-[11px] font-extrabold tracking-wider text-indigo-600 uppercase block mb-1">URGENT STAFF AUDIT</span>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pending document verification</h2>
                <p class="text-xs text-slate-500 mt-0.5">Validate credentials in submission order and resolve deficiencies before candidates enter final merit ranking.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors">Return To Dashboard</a>
                <button class="bg-brand-purple hover:bg-brand-purpleHover text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center space-x-2">
                    <i class="fa-solid fa-user-check text-xs"></i>
                    <span>Assign Review Batch</span>
                </button>
            </div>
        </div>

        <!-- 4 Metric Cards Grid -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: Pending Review -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-3 relative">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-400 tracking-wider uppercase">PENDING REVIEW</span>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-amber-600">18</div>
                    <div class="text-[11px] text-slate-400 mt-1">6 due today</div>
                </div>
            </div>

            <!-- Card 2: Flagged -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-3 relative">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-400 tracking-wider uppercase">FLAGGED</span>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-rose-600">4</div>
                    <div class="text-[11px] text-slate-400 mt-1">Needs applicant action</div>
                </div>
            </div>

            <!-- Card 3: Verified Today -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-3 relative">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-400 tracking-wider uppercase">VERIFIED TODAY</span>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-emerald-600">27</div>
                    <div class="text-[11px] text-slate-400 mt-1">By three reviewers</div>
                </div>
            </div>

            <!-- Card 4: Median Handling -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-3 relative">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-400 tracking-wider uppercase">MEDIAN HANDLING</span>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-slate-900">4m 12s</div>
                    <div class="text-[11px] text-slate-400 mt-1">Within 8-minute target</div>
                </div>
            </div>
        </section>

        <!-- Document Verification Queue Table Section -->
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <!-- Table Header Bar -->
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center space-x-2.5">
                    <i class="fa-regular fa-file-lines text-slate-700"></i>
                    <h2 class="font-bold text-slate-900 text-sm sm:text-base">Document Verification Queue (Barangay Taft)</h2>
                </div>
                <span class="bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-bold px-3 py-1 rounded-xl">18 Unverified documents left</span>
            </div>

            <!-- Search and Filter Filter Bar -->
            <div class="p-4 sm:px-6 bg-slate-50/50 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="relative w-full sm:w-96">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" placeholder="Search applicant name or BrgyAid ID" class="w-full bg-white border border-slate-200 rounded-xl pl-10 pr-4 py-2 text-xs text-slate-700 focus:outline-none focus:border-indigo-500 shadow-sm">
                </div>
                <div class="flex items-center space-x-3 w-full sm:w-auto justify-between sm:justify-end">
                    <select class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 shadow-sm cursor-pointer">
                        <option>All review states</option>
                        <option>Under Review</option>
                        <option>Queued</option>
                        <option>Review Flagged</option>
                    </select>
                    <span class="text-xs font-bold text-slate-400">18 pending</span>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/30">
                            <th class="py-3.5 px-6">Applicant</th>
                            <th class="py-3.5 px-6">Submitted Credential</th>
                            <th class="py-3.5 px-6">Status</th>
                            <th class="py-3.5 px-6">Deficiency Flag</th>
                            <th class="py-3.5 px-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <!-- Row 1 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">Mateo Dela Cruz</div>
                                <div class="text-xs text-slate-400">SL-2024-8910</div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 font-medium">Certificate of Indigency</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                    Under Review
                                </span>
                            </td>
                            <td class="py-4 px-6 text-slate-400 text-xs font-medium">None</td>
                            <td class="py-4 px-6 text-right">
                                <button class="bg-white hover:bg-slate-50 border border-indigo-200 text-indigo-600 text-xs font-bold px-4 py-1.5 rounded-xl shadow-sm transition-all">Review Document</button>
                            </td>
                        </tr>

                        <!-- Row 2 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">Andrea Villanueva</div>
                                <div class="text-xs text-slate-400">SL-2024-8961</div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 font-medium">Income Tax Return</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                    Queued
                                </span>
                            </td>
                            <td class="py-4 px-6 text-slate-400 text-xs font-medium">None</td>
                            <td class="py-4 px-6 text-right">
                                <button class="bg-white hover:bg-slate-50 border border-indigo-200 text-indigo-600 text-xs font-bold px-4 py-1.5 rounded-xl shadow-sm transition-all">Review Document</button>
                            </td>
                        </tr>

                        <!-- Row 3 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">Jose Rizal Aquino</div>
                                <div class="text-xs text-slate-400">SL-2024-8935</div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 font-medium">Barangay Clearance</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200/60">
                                    Review Flagged
                                </span>
                            </td>
                            <td class="py-4 px-6 text-rose-600 font-semibold text-xs">Blurry Document</td>
                            <td class="py-4 px-6 text-right">
                                <button class="bg-white hover:bg-slate-50 border border-indigo-200 text-indigo-600 text-xs font-bold px-4 py-1.5 rounded-xl shadow-sm transition-all">Review Document</button>
                            </td>
                        </tr>

                        <!-- Row 4 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">Lea Garcia</div>
                                <div class="text-xs text-slate-400">SL-2024-8974</div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 font-medium">Transcript of Records</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                    Queued
                                </span>
                            </td>
                            <td class="py-4 px-6 text-rose-600 font-semibold text-xs">Page 2 missing</td>
                            <td class="py-4 px-6 text-right">
                                <button class="bg-white hover:bg-slate-50 border border-indigo-200 text-indigo-600 text-xs font-bold px-4 py-1.5 rounded-xl shadow-sm transition-all">Review Document</button>
                            </td>
                        </tr>

                        <!-- Row 5 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">Carlos Mendoza</div>
                                <div class="text-xs text-slate-400">SL-2024-8980</div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 font-medium">Certificate of Enrollment</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                    Under Review
                                </span>
                            </td>
                            <td class="py-4 px-6 text-slate-400 text-xs font-medium">None</td>
                            <td class="py-4 px-6 text-right">
                                <button class="bg-white hover:bg-slate-50 border border-indigo-200 text-indigo-600 text-xs font-bold px-4 py-1.5 rounded-xl shadow-sm transition-all">Review Document</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- JavaScript Handlers -->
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