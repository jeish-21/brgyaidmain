<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Interview Schedule - BrgyAid Admin</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Custom Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-sidebar': '#0f172a',
                        'brand-active': '#1e293b',
                    }
                }
            }
        }
    </script>
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased">

    <div class="flex h-screen overflow-hidden">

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
            
        <!-- Fixed Sidebar -->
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
                    <a href="{{ route('admin.interviews.index') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-white bg-brand-active border border-slate-700/50 shadow-sm transition-all">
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
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            
            <!-- Top Navbar -->
            <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <h1 class="text-base font-bold text-slate-800">Staff Admin</h1>
                    <span class="text-slate-400">/</span>
                    <span class="text-sm font-semibold text-slate-600">Edit Interview Schedule</span>
                    <span class="bg-indigo-50 text-indigo-700 text-xs px-2.5 py-1 rounded-full font-medium ml-2">Barangay Taft (District V)</span>
                </div>
                
                <div class="flex items-center gap-4">
                    <button class="bg-indigo-900 text-white text-xs font-semibold px-4 py-2 rounded-lg flex items-center gap-2 shadow-sm hover:bg-indigo-950 transition">
                        <i class="fa-regular fa-file-lines"></i>
                        Generate Post-Audit Report
                    </button>
                    <div class="w-px h-6 bg-slate-200"></div>
                    <div class="text-right">
                        <p class="text-xs font-bold text-slate-800">Hon. Robert Tan</p>
                        <p class="text-[10px] text-slate-500">Barangay Taft Chairman</p>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-slate-200 flex items-center justify-center font-bold text-xs text-slate-700">RT</div>
                </div>
            </header>

            <!-- Page Body -->
            <main class="p-8">
                
                <!-- Page Title Header -->
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-[11px] text-indigo-600 font-bold tracking-wider uppercase">WEEK OF AUG 26–30, 2024</p>
                        <h2 class="text-2xl font-bold text-slate-900 mt-0.5">Edit panel schedule</h2>
                        <p class="text-xs text-slate-500 mt-1">Reassign sessions while preserving panel availability, room capacity, and applicant notification history.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-4 py-2 rounded-lg shadow-sm transition">
                            Discard Changes
                        </a>
                        <button type="button" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-lg shadow-sm transition flex items-center gap-2">
                            <i class="fa-solid fa-paper-plane text-[11px]"></i>
                            Publish Schedule
                        </button>
                    </div>
                </div>

                <!-- Main Grid Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Left: Schedule Table Canvas (2 Columns) -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <div class="flex items-center gap-2 pb-5 border-b border-slate-100">
                            <i class="fa-regular fa-calendar-check text-slate-700"></i>
                            <h3 class="font-bold text-sm text-slate-900">Thursday, Aug 29</h3>
                        </div>

                        <!-- Panel Slots Table -->
                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full text-left text-xs border-separate border-spacing-y-3">
                                <thead>
                                    <tr class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                                        <th class="pb-2 w-24">TIME</th>
                                        <th class="pb-2">PANEL ROOM A</th>
                                        <th class="pb-2">PANEL ROOM B</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    
                                    <!-- 1:30 PM -->
                                    <tr class="align-middle">
                                        <td class="font-semibold text-slate-500 py-2">1:30 PM</td>
                                        <td class="pr-2">
                                            <div class="bg-slate-50/80 text-slate-400 rounded-xl p-3 font-medium text-center border border-slate-100">
                                                Available
                                            </div>
                                        </td>
                                        <td>
                                            <div class="bg-slate-50/80 text-slate-400 rounded-xl p-3 font-medium text-center border border-slate-100">
                                                Available
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- 2:00 PM -->
                                    <tr class="align-middle">
                                        <td class="font-semibold text-slate-500 py-2">2:00 PM</td>
                                        <td class="pr-2">
                                            <div class="bg-slate-50/80 text-slate-400 rounded-xl p-3 font-medium text-center border border-slate-100">
                                                Available
                                            </div>
                                        </td>
                                        <td>
                                            <div class="bg-indigo-50 border border-indigo-200 text-indigo-900 rounded-xl p-3 font-bold flex items-center justify-between shadow-xs">
                                                <span>Emilio Aguinaldo II</span>
                                                <i class="fa-solid fa-grip-vertical text-indigo-300 cursor-move"></i>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- 2:30 PM -->
                                    <tr class="align-middle">
                                        <td class="font-semibold text-slate-500 py-2">2:30 PM</td>
                                        <td class="pr-2">
                                            <div class="bg-slate-50/80 text-slate-400 rounded-xl p-3 font-medium text-center border border-slate-100">
                                                Available
                                            </div>
                                        </td>
                                        <td>
                                            <div class="bg-sky-50 text-sky-700 rounded-xl p-3 font-medium border border-sky-100">
                                                Buffer / notes
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- 2:45 PM -->
                                    <tr class="align-middle">
                                        <td class="font-semibold text-slate-500 py-2">2:45 PM</td>
                                        <td class="pr-2">
                                            <div class="bg-amber-50 text-amber-700 rounded-xl p-3 font-medium border border-amber-100">
                                                Panel prep
                                            </div>
                                        </td>
                                        <td>
                                            <div class="bg-slate-100 text-slate-700 rounded-xl p-3 font-medium border border-slate-200">
                                                Lea Garcia
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- 3:15 PM -->
                                    <tr class="align-middle">
                                        <td class="font-semibold text-slate-500 py-2">3:15 PM</td>
                                        <td class="pr-2">
                                            <div class="bg-slate-50/80 text-slate-400 rounded-xl p-3 font-medium text-center border border-slate-100">
                                                Available
                                            </div>
                                        </td>
                                        <td>
                                            <div class="bg-slate-50/80 text-slate-400 rounded-xl p-3 font-medium text-center border border-slate-100">
                                                Available
                                            </div>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>

                        <!-- Unpublished Changes Notice -->
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 mt-6 flex items-center gap-2.5 text-xs text-amber-800">
                            <i class="fa-regular fa-clock text-amber-600 text-sm"></i>
                            <span><strong>1 unpublished change:</strong> Emilio Aguinaldo II moved from 2:00 PM to 2:30 PM.</span>
                        </div>
                    </div>

                    <!-- Right Sidebar: Form Details & Panel Status (1 Column) -->
                    <div class="space-y-6">
                        
                        <!-- Selected Interview Card -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                            <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2 mb-4">
                                <i class="fa-regular fa-user text-slate-700"></i>
                                Selected Interview
                            </h3>

                            <form action="#" method="POST" class="space-y-4">
                                @csrf
                                
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Applicant</label>
                                    <input type="text" value="Emilio Aguinaldo II" readonly class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 font-semibold focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Date</label>
                                    <div class="relative">
                                        <input type="text" value="Thursday, Aug 29, 2024" readonly class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs text-slate-800 font-medium focus:outline-none">
                                        <i class="fa-regular fa-calendar absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Start Time</label>
                                    <div class="relative">
                                        <input type="text" value="2:30 PM" readonly class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs text-slate-800 font-medium focus:outline-none">
                                        <i class="fa-regular fa-clock absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Room</label>
                                    <div class="relative">
                                        <input type="text" value="Panel Room B" readonly class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs text-slate-800 font-medium focus:outline-none">
                                        <i class="fa-solid fa-location-dot absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                                    </div>
                                </div>

                                <div class="pt-1">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Conflict-free
                                    </span>
                                </div>
                            </form>
                        </div>

                        <!-- Panel Availability Card -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                            <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2 mb-4">
                                <i class="fa-solid fa-users text-slate-700"></i>
                                Panel Availability
                            </h3>

                            <ul class="space-y-3.5 text-xs">
                                <li class="flex items-center justify-between text-slate-700 font-medium">
                                    <span>Hon. Robert Tan</span>
                                    <i class="fa-regular fa-circle-check text-emerald-500 text-sm"></i>
                                </li>
                                <li class="flex items-center justify-between text-slate-700 font-medium">
                                    <span>Dr. Elena Reyes</span>
                                    <i class="fa-regular fa-circle-check text-emerald-500 text-sm"></i>
                                </li>
                                <li class="flex items-center justify-between text-slate-700 font-medium">
                                    <span>Ms. Grace Villamor</span>
                                    <i class="fa-regular fa-circle-check text-emerald-500 text-sm"></i>
                                </li>
                            </ul>
                        </div>

                    </div>

                </div>

            </main>
        </div>

    </div>

    <!-- Mobile Sidebar JavaScript Toggle -->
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