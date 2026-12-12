<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgyScholar - Applications Management</title>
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
                            blue: '#0284c7',
                            blueHover: '#0369a1',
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
            <div class="w-8 h-8 rounded-lg bg-sky-500 flex items-center justify-center text-white text-sm shadow">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <span class="font-bold text-lg tracking-tight">BrgyScholar</span>
        </div>
        <button onclick="toggleMobileSidebar()" class="text-gray-300 hover:text-white focus:outline-none text-xl p-1">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
 <!-- Sidebar -->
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
                    <i class="fa-regular fa-calendar-days w-5"></i>
                    <span>Dashboard</span>
                </a>
                 <a href="{{ route('admin.applications.index') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-white bg-brand-active border border-slate-700/50 shadow-sm transition-all">
                    <i class="fa-regular fa-folder-open w-5"></i>
                    <span>Applications</span>
                </a>
                <a href="{{ route('admin.document-verification.certi') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-file-lines w-5"></i>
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
                <a href= "{{ route('admin.audit.index') }}"class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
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

    <div id="sidebar-overlay" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden"></div>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto min-h-screen p-4 sm:p-6 lg:p-8 space-y-6">
        
        <!-- Header -->
        <header class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs font-semibold text-slate-400 mb-1">
                    <span>Portal</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    <span class="text-sky-600">Applications</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Applications Management</h1>
            </div>

            <div class="flex items-center space-x-3 self-end md:self-auto">
                <button class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center space-x-2">
                    <i class="fa-solid fa-file-arrow-down text-slate-400"></i>
                    <span>Export Report</span>
                </button>

                <a href="{{ route('admin.applications.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center space-x-2">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>New Application</span>
                </a>

                <div class="flex items-center space-x-3 pl-3 border-l border-slate-200">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-bold text-slate-900">Hon. Robert Tan</div>
                        <div class="text-[10px] text-slate-400">Barangay Taft Chairman</div>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-slate-300 text-slate-700 font-bold text-xs flex items-center justify-center shadow-sm">
                        RT
                    </div>
                </div>
            </div>
        </header>

        <!-- Metric Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-3 relative">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">TOTAL APPLICATIONS</span>
                    <div class="w-7 h-7 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-xs">
                        <i class="fa-regular fa-folder-open"></i>
                    </div>
                </div>
                <div class="text-3xl font-extrabold text-slate-900">248</div>
                <div class="text-[11px] text-slate-400">Received in active cycle</div>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-3 relative">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">PENDING REVIEW</span>
                    <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center text-xs">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                </div>
                <div class="text-3xl font-extrabold text-slate-900">56</div>
                <div class="text-[11px] text-slate-400">Awaiting staff evaluation</div>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-3 relative">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">VERIFIED</span>
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                </div>
                <div class="text-3xl font-extrabold text-slate-900">142</div>
                <div class="text-[11px] text-slate-400">Passed preliminary screening</div>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-3 relative">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">SHORTLISTED</span>
                    <div class="w-7 h-7 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-xs">
                        <i class="fa-regular fa-circle-check"></i>
                    </div>
                </div>
                <div class="text-3xl font-extrabold text-slate-900">50</div>
                <div class="text-[11px] text-slate-400">Passed cutoff ranking criteria</div>
            </div>
        </div>

        <!-- Filter & Search Bar with Interactive Popover Dropdowns -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
            <div class="relative flex-1 min-w-[240px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" placeholder="Search applicant or ID..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20">
            </div>

            <div class="flex flex-wrap items-center gap-2">
                
                <!-- Status Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown('statusDropdown')" class="flex items-center space-x-3 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3.5 py-2 rounded-xl text-xs text-slate-700 transition-all focus:outline-none">
                        <span class="text-slate-400 font-medium">Status:</span>
                        <span class="font-bold text-slate-900">All Statuses</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500"></i>
                    </button>
                    <div id="statusDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-2xl shadow-xl py-2 z-50">
                        <a href="#" class="flex items-center justify-between px-4 py-2 text-xs font-bold text-sky-600 bg-sky-50/50">All Statuses <i class="fa-solid fa-check text-[10px]"></i></a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Verified</a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Shortlisted</a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Under Review</a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Pending Review</a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Incomplete Docs</a>
                    </div>
                </div>

                <!-- Scholarship Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown('scholarshipDropdown')" class="flex items-center space-x-3 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3.5 py-2 rounded-xl text-xs text-slate-700 transition-all focus:outline-none">
                        <span class="text-slate-400 font-medium">Scholarship:</span>
                        <span class="font-bold text-slate-900">All Types</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500"></i>
                    </button>
                    <div id="scholarshipDropdown" class="hidden absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-2xl shadow-xl py-2 z-50">
                        <a href="#" class="flex items-center justify-between px-4 py-2 text-xs font-bold text-sky-600 bg-sky-50/50">All Types <i class="fa-solid fa-check text-[10px]"></i></a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Tertiary Assistance</a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Barangay Educational Aid</a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Senior High School Aid</a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">TVET Skills Grant</a>
                    </div>
                </div>

                <!-- Jurisdiction Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown('jurisdictionDropdown')" class="flex items-center space-x-3 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3.5 py-2 rounded-xl text-xs text-slate-700 transition-all focus:outline-none">
                        <span class="text-slate-400 font-medium">Jurisdiction:</span>
                        <span class="font-bold text-slate-900">Brgy. San Juan</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500"></i>
                    </button>
                    <div id="jurisdictionDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-2xl shadow-xl py-2 z-50">
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">All Barangays</a>
                        <a href="#" class="flex items-center justify-between px-4 py-2 text-xs font-bold text-sky-600 bg-sky-50/50">Brgy. San Juan <i class="fa-solid fa-check text-[10px]"></i></a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Brgy. Taft</a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Brgy. Malate</a>
                        <a href="#" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Brgy. San Andres</a>
                    </div>
                </div>

                <!-- Date Submitted Dropdown with Calendar -->
                <div class="relative">
                    <button onclick="toggleDropdown('dateDropdown')" class="flex items-center space-x-3 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3.5 py-2 rounded-xl text-xs text-slate-700 transition-all focus:outline-none">
                        <span class="text-slate-400 font-medium">Date Submitted:</span>
                        <span class="font-bold text-slate-900">This Month</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500"></i>
                    </button>
                    <div id="dateDropdown" class="hidden absolute right-0 mt-2 w-72 bg-white border border-slate-200 rounded-2xl shadow-xl p-4 z-50 space-y-3">
                        <div class="flex items-center justify-between bg-slate-100 p-1 rounded-xl text-[11px] font-bold text-slate-600">
                            <button class="px-2.5 py-1 rounded-lg bg-white shadow-sm text-slate-900">Today</button>
                            <button class="px-2.5 py-1 rounded-lg hover:text-slate-900">Yesterday</button>
                            <button class="px-2.5 py-1 rounded-lg hover:text-slate-900">This Week</button>
                        </div>
                        <div class="bg-sky-50 text-sky-700 px-3 py-1.5 rounded-xl text-xs font-bold text-center">This Month</div>
                        <div class="text-center text-xs font-bold text-slate-800 pt-1">October 2024</div>
                        <div class="grid grid-cols-7 gap-1 text-center text-[10px] text-slate-400 font-bold">
                            <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                        </div>
                        <div class="grid grid-cols-7 gap-1 text-center text-xs text-slate-700">
                            <span class="text-slate-300 py-1">29</span><span class="text-slate-300 py-1">30</span><span class="py-1">1</span><span class="py-1">2</span><span class="py-1">3</span><span class="py-1">4</span><span class="py-1">5</span>
                            <span class="py-1">6</span><span class="py-1">7</span><span class="py-1">8</span><span class="py-1">9</span><span class="py-1">10</span><span class="py-1">11</span><span class="py-1 font-bold bg-sky-600 text-white rounded-lg">12</span>
                            <span class="py-1">13</span><span class="py-1">14</span><span class="py-1">15</span><span class="py-1">16</span><span class="py-1">17</span><span class="py-1">18</span><span class="py-1">19</span>
                            <span class="py-1 font-bold bg-sky-100 text-sky-700 rounded-lg">20</span><span class="py-1">21</span><span class="py-1">22</span><span class="py-1">23</span><span class="py-1">24</span><span class="py-1">25</span><span class="py-1">26</span>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                            <button class="text-xs font-bold text-slate-500 hover:text-slate-800 px-3 py-1.5">Reset</button>
                            <button class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-4 py-1.5 rounded-xl transition-all">Apply</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/50">
                            <th class="py-3.5 px-6">Applicant Name</th>
                            <th class="py-3.5 px-4">App ID</th>
                            <th class="py-3.5 px-4">Scholarship Type</th>
                            <th class="py-3.5 px-4">Date Submitted</th>
                            <th class="py-3.5 px-4">Merit Score</th>
                            <th class="py-3.5 px-4">Doc Status</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        
                        <!-- Row 1 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-slate-900">John Loyd Pascual</div>
                                <div class="text-[10px] text-slate-400">Brgy. San Juan</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">APP-2024-001</td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">Tertiary Assistance</td>
                            <td class="py-3.5 px-4 text-slate-500">Oct 12, 2024</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">88 <span class="text-slate-400 font-normal">/100</span></td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center space-x-1.5 font-medium text-slate-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Complete</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">Verified</span>
                            </td>
                            <td class="py-3.5 px-6 text-right space-x-1">
                                <button class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition-all"><i class="fa-regular fa-eye"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-emerald-600 hover:bg-emerald-50 transition-all"><i class="fa-solid fa-check"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-sky-600 hover:bg-sky-50 transition-all"><i class="fa-solid fa-pen"></i></button>
                            </td>
                        </tr>

                        <!-- Row 2 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-slate-900">Maria Kristina dela Cruz</div>
                                <div class="text-[10px] text-slate-400">Brgy. San Juan</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">APP-2024-002</td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">Barangay Educational Aid</td>
                            <td class="py-3.5 px-4 text-slate-500">Oct 14, 2024</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">92 <span class="text-slate-400 font-normal">/100</span></td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center space-x-1.5 font-medium text-slate-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Complete</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-purple-50 text-purple-700 border border-purple-200/60">Shortlisted</span>
                            </td>
                            <td class="py-3.5 px-6 text-right space-x-1">
                                <button class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition-all"><i class="fa-regular fa-eye"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-emerald-600 hover:bg-emerald-50 transition-all"><i class="fa-solid fa-check"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-sky-600 hover:bg-sky-50 transition-all"><i class="fa-solid fa-pen"></i></button>
                            </td>
                        </tr>

                        <!-- Row 3 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-slate-900">Mark Anthony Santos</div>
                                <div class="text-[10px] text-slate-400">Brgy. San Juan</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">APP-2024-003</td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">Senior High School Aid</td>
                            <td class="py-3.5 px-4 text-slate-500">Oct 15, 2024</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">74 <span class="text-slate-400 font-normal">/100</span></td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center space-x-1.5 font-medium text-slate-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    <span>Incomplete</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-rose-50 text-rose-700 border border-rose-200/60">Incomplete Docs</span>
                            </td>
                            <td class="py-3.5 px-6 text-right space-x-1">
                                <button class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition-all"><i class="fa-regular fa-eye"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-emerald-600 hover:bg-emerald-50 transition-all"><i class="fa-solid fa-check"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-sky-600 hover:bg-sky-50 transition-all"><i class="fa-solid fa-pen"></i></button>
                            </td>
                        </tr>

                        <!-- Row 4 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-slate-900">Danica Mae Ramos</div>
                                <div class="text-[10px] text-slate-400">Brgy. San Juan</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">APP-2024-004</td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">Tertiary Assistance</td>
                            <td class="py-3.5 px-4 text-slate-500">Oct 15, 2024</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">85 <span class="text-slate-400 font-normal">/100</span></td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center space-x-1.5 font-medium text-slate-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Complete</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-amber-50 text-amber-700 border border-amber-200/60">Pending Review</span>
                            </td>
                            <td class="py-3.5 px-6 text-right space-x-1">
                                <button class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition-all"><i class="fa-regular fa-eye"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-emerald-600 hover:bg-emerald-50 transition-all"><i class="fa-solid fa-check"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-sky-600 hover:bg-sky-50 transition-all"><i class="fa-solid fa-pen"></i></button>
                            </td>
                        </tr>

                        <!-- Row 5 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-slate-900">Joshua Alcantara</div>
                                <div class="text-[10px] text-slate-400">Brgy. San Juan</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">APP-2024-005</td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">TVET Skills Grant</td>
                            <td class="py-3.5 px-4 text-slate-500">Oct 16, 2024</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">79 <span class="text-slate-400 font-normal">/100</span></td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center space-x-1.5 font-medium text-slate-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Complete</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-sky-50 text-sky-700 border border-sky-200/60">Under Review</span>
                            </td>
                            <td class="py-3.5 px-6 text-right space-x-1">
                                <button class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition-all"><i class="fa-regular fa-eye"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-emerald-600 hover:bg-emerald-50 transition-all"><i class="fa-solid fa-check"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-sky-600 hover:bg-sky-50 transition-all"><i class="fa-solid fa-pen"></i></button>
                            </td>
                        </tr>

                        <!-- Row 6 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-slate-900">Princess Nicole Castro</div>
                                <div class="text-[10px] text-slate-400">Brgy. San Juan</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">APP-2024-006</td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">Barangay Educational Aid</td>
                            <td class="py-3.5 px-4 text-slate-500">Oct 18, 2024</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">95 <span class="text-slate-400 font-normal">/100</span></td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center space-x-1.5 font-medium text-slate-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Complete</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-purple-50 text-purple-700 border border-purple-200/60">Shortlisted</span>
                            </td>
                            <td class="py-3.5 px-6 text-right space-x-1">
                                <button class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition-all"><i class="fa-regular fa-eye"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-emerald-600 hover:bg-emerald-50 transition-all"><i class="fa-solid fa-check"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-sky-600 hover:bg-sky-50 transition-all"><i class="fa-solid fa-pen"></i></button>
                            </td>
                        </tr>

                        <!-- Row 7 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-slate-900">Angelo Gabriel Bautista</div>
                                <div class="text-[10px] text-slate-400">Brgy. San Juan</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">APP-2024-007</td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">Senior High School Aid</td>
                            <td class="py-3.5 px-4 text-slate-500">Oct 19, 2024</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">68 <span class="text-slate-400 font-normal">/100</span></td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center space-x-1.5 font-medium text-slate-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    <span>Incomplete</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-amber-50 text-amber-700 border border-amber-200/60">Pending Review</span>
                            </td>
                            <td class="py-3.5 px-6 text-right space-x-1">
                                <button class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition-all"><i class="fa-regular fa-eye"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-emerald-600 hover:bg-emerald-50 transition-all"><i class="fa-solid fa-check"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-sky-600 hover:bg-sky-50 transition-all"><i class="fa-solid fa-pen"></i></button>
                            </td>
                        </tr>

                        <!-- Row 8 -->
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-slate-900">Samantha Nicole Reyes</div>
                                <div class="text-[10px] text-slate-400">Brgy. San Juan</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">APP-2024-008</td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">Tertiary Assistance</td>
                            <td class="py-3.5 px-4 text-slate-500">Oct 20, 2024</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">81 <span class="text-slate-400 font-normal">/100</span></td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center space-x-1.5 font-medium text-slate-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Complete</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">Verified</span>
                            </td>
                            <td class="py-3.5 px-6 text-right space-x-1">
                                <button class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition-all"><i class="fa-regular fa-eye"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-emerald-600 hover:bg-emerald-50 transition-all"><i class="fa-solid fa-check"></i></button>
                                <button class="p-1.5 rounded-lg border border-slate-200 text-sky-600 hover:bg-sky-50 transition-all"><i class="fa-solid fa-pen"></i></button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            <div class="p-5 sm:p-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <span class="text-xs text-slate-500">Showing <span class="font-bold text-slate-700">1-10</span> of <span class="font-bold text-slate-700">248</span> applications</span>
                <div class="flex items-center space-x-1.5 text-xs font-medium">
                    <button class="w-8 h-8 rounded-xl border border-slate-200 bg-slate-50 text-slate-400 flex items-center justify-center"><i class="fa-solid fa-chevron-left text-[10px]"></i></button>
                    <button class="w-8 h-8 rounded-xl bg-sky-600 text-white font-bold flex items-center justify-center">1</button>
                    <button class="w-8 h-8 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center">2</button>
                    <button class="w-8 h-8 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center">3</button>
                    <span class="text-slate-400 px-1">..</span>
                    <button class="w-8 h-8 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center">25</button>
                    <button class="w-8 h-8 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 flex items-center justify-center"><i class="fa-solid fa-chevron-right text-[10px]"></i></button>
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

        function toggleDropdown(dropdownId) {
            const dropdowns = ['statusDropdown', 'scholarshipDropdown', 'jurisdictionDropdown', 'dateDropdown'];
            dropdowns.forEach(id => {
                if (id !== dropdownId) {
                    document.getElementById(id).classList.add('hidden');
                }
            });
            document.getElementById(dropdownId).classList.toggle('hidden');
        }

        window.onclick = function(event) {
            if (!event.target.closest('.relative')) {
                const dropdowns = ['statusDropdown', 'scholarshipDropdown', 'jurisdictionDropdown', 'dateDropdown'];
                dropdowns.forEach(id => {
                    document.getElementById(id).classList.add('hidden');
                });
            }
        }
    </script>
</body>
</html>