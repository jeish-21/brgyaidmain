<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgyAid - All Applicants</title>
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
                <a href="" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-white bg-brand-active border border-slate-700/50 shadow-sm transition-all">
                    <i class="fa-regular fa-file-lines w-5"></i>
                    <span>Applications</span>
                 </a>
                <a href="#" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-folder-open w-5"></i>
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

    <main class="flex-1 overflow-y-auto min-h-screen p-4 sm:p-6 lg:p-8 space-y-6">
        
        <header class="bg-white rounded-2xl p-4 sm:px-6 shadow-sm border border-slate-200/80 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-3 w-full md:w-auto">
                <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Staff Admin</h1>
                <span class="text-slate-300">/</span>
                <span class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">All Applicants</span>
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

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
            <div>
                <span class="text-[11px] font-bold text-indigo-600 uppercase tracking-wider">AY 2024–2025 APPLICATION CYCLE</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">All scholarship applicants</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Review every application submitted within Barangay Taft and track progress from intake through final allocation.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 px-3 py-2">Return To Dashboard</a>
                <button class="border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-all flex items-center space-x-2">
                    <i class="fa-solid fa-download text-slate-400"></i>
                    <span>Export Applicant List</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">TOTAL APPLICANTS</span>
                <div class="text-2xl font-extrabold text-slate-900">30</div>
                <div class="text-[11px] text-emerald-600 font-medium">+18% from previous cycle</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">IN REVIEW</span>
                <div class="text-2xl font-extrabold text-slate-900">67</div>
                <div class="text-[11px] text-slate-400">21.5% of submissions</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">QUALIFIED</span>
                <div class="text-2xl font-extrabold text-emerald-600">85</div>
                <div class="text-[11px] text-slate-400">Cleared for ranking</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">INCOMPLETE</span>
                <div class="text-2xl font-extrabold text-amber-600">14</div>
                <div class="text-[11px] text-slate-400">Awaiting applicant action</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center space-x-2.5 w-full sm:w-auto">
                    <i class="fa-solid fa-users text-slate-700"></i>
                    <h3 class="font-bold text-slate-900 text-base">Applicant Directory</h3>
                </div>
                
                <div class="flex items-center space-x-3 w-full sm:w-auto justify-between sm:justify-end">
                    <div class="relative w-full sm:w-64">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" placeholder="Search applicant name or BrgyAid ID" class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>
                    <select class="bg-slate-50 border border-slate-200 text-slate-700 text-xs font-medium px-3 py-2 rounded-xl focus:outline-none">
                        <option>All stages</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/50">
                            <th class="py-3.5 px-6">Applicant</th>
                            <th class="py-3.5 px-6">Program</th>
                            <th class="py-3.5 px-6">Submitted</th>
                            <th class="py-3.5 px-6">Current Stage</th>
                            <th class="py-3.5 px-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">Mateo Dela Cruz</div>
                                <div class="text-xs text-slate-400">SL-2024-8910 • Brgy. Taft</div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 text-xs font-medium">BS Civil Engineering</td>
                            <td class="py-4 px-6 text-slate-500 text-xs">Aug 21, 2024</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/60">Document Review</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button class="bg-white hover:bg-indigo-50 border border-indigo-200 text-indigo-600 text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-sm transition-all">View Applicant</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">Ma. Clarissa Santos</div>
                                <div class="text-xs text-slate-400">SL-2024-8924 • Brgy. Taft</div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 text-xs font-medium">BS Accountancy</td>
                            <td class="py-4 px-6 text-slate-500 text-xs">Aug 21, 2024</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">Qualified</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button class="bg-white hover:bg-indigo-50 border border-indigo-200 text-indigo-600 text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-sm transition-all">View Applicant</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">Jose Rizal Aquino</div>
                                <div class="text-xs text-slate-400">SL-2024-8935 • Brgy. Taft</div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 text-xs font-medium">BS Information Systems</td>
                            <td class="py-4 px-6 text-slate-500 text-xs">Aug 22, 2024</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200/60">Flagged</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button class="bg-white hover:bg-indigo-50 border border-indigo-200 text-indigo-600 text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-sm transition-all">View Applicant</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">Patricia Alcaraz</div>
                                <div class="text-xs text-slate-400">SL-2024-8942 • Brgy. Taft</div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 text-xs font-medium">BA Communication</td>
                            <td class="py-4 px-6 text-slate-500 text-xs">Aug 22, 2024</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200/60">Interview Set</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button class="bg-white hover:bg-indigo-50 border border-indigo-200 text-indigo-600 text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-sm transition-all">View Applicant</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">Emilio Aguinaldo II</div>
                                <div class="text-xs text-slate-400">SL-2024-8950 • Brgy. Taft</div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 text-xs font-medium">BS Nursing</td>
                            <td class="py-4 px-6 text-slate-500 text-xs">Aug 23, 2024</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/60">Interview Pending</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button class="bg-white hover:bg-indigo-50 border border-indigo-200 text-indigo-600 text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-sm transition-all">View Applicant</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="p-5 sm:p-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <span class="text-xs text-slate-500">Showing 1–5 of 30 applicants</span>
                <div class="flex items-center space-x-1.5 text-xs font-medium">
                    <button class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-600">Previous</button>
                    <button class="px-3.5 py-1.5 rounded-xl bg-indigo-600 text-white font-bold">1</button>
                    <button class="px-3.5 py-1.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50">2</button>
                    <button class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-600">Next</button>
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
