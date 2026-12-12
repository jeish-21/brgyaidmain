<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgyAid - Qualified Candidates</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#0B0F19',
                            sidebar: '#0B0F19',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>
<body class="bg-[#F8FAFC] text-slate-800 font-sans antialiased flex h-screen overflow-hidden">

    <!-- Sidebar (Dark Theme as in design) -->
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
            <nav class="space-y-1.5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-white bg-brand-active border border-slate-700/50 shadow-sm transition-all">
                    <i class="fa-solid fa-house w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.applications.index') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-file-lines w-5"></i>
                    <span>Applications</span>
                </a>
                <a href="#" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-file-shield w-5"></i>
                    <span>Doc Verification</span>
                </a>
                <a href="{{ route('admin.dashboard.interview') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-calendar-days w-5"></i>
                    <span>Interviews</span>
                </a>
                <a href="{{ route('admin.scholarships.index') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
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
        <div class="pt-4 border-t border-slate-800/80">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-slate-700/70 hover:border-slate-600 text-xs font-semibold tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition-all text-center uppercase">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col overflow-hidden bg-[#F8FAFC]">
        
        <!-- Top Navbar -->
        <header class="h-16 border-b border-slate-200 px-8 flex items-center justify-between bg-white z-10">
            <div class="flex items-center space-x-3 text-sm">
                <span class="text-slate-500 font-medium">Staff Admin</span>
                <span class="text-slate-300">/</span>
                <span class="text-slate-900 font-semibold">Qualified Candidates</span>
                <span class="ml-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-600 text-xs font-medium">
                    Barangay Taft (District V)
                </span>
            </div>

            <div class="flex items-center space-x-4">
                <button class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold shadow-sm transition-all flex items-center space-x-2">
                    <i class="fa-solid fa-file-arrow-down text-xs"></i>
                    <span>Generate Post-Audit Report</span>
                </button>
                <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 hover:text-slate-900 cursor-pointer transition-all relative">
                    <i class="fa-regular fa-bell text-sm"></i>
                    <span class="absolute top-2.5 right-2.5 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
                </div>
                <div class="flex items-center space-x-3 pl-3 border-l border-slate-200">
                    <div class="text-right">
                        <p class="text-xs font-semibold text-slate-900">Hon. Robert Tan</p>
                        <p class="text-[10px] text-slate-500">Barangay Taft Chairman</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center text-xs font-bold">
                        RT
                    </div>
                </div>
            </div>
        </header>

        <!-- Scrollable Dashboard Content -->
        <main class="flex-1 overflow-y-auto p-8 space-y-6">
            
            <!-- Page Header Title & Actions -->
            <div class="flex items-end justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-indigo-600">VERIFIED MERIT POOL</span>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight mt-0.5">Qualified candidates</h1>
                    <p class="text-xs text-slate-500 mt-1">Review the 85 candidates cleared for final ranking under the Barangay Taft scholarship scoring model.</p>
                </div>
                <div class="flex items-center space-x-4 text-xs font-semibold pb-1">
                    <a href="{{ route('admin.dashboard') }}" class="text-indigo-600 hover:text-indigo-700 transition-all">
                        Return To Dashboard
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="#" class="text-indigo-600 hover:text-indigo-700 transition-all flex items-center space-x-1.5">
                        <i class="fa-solid fa-download text-[11px]"></i>
                        <span>Download Rank list (.CSV)</span>
                    </a>
                </div>
            </div>

            <!-- Top Metric Cards Grid -->
            <div class="grid grid-cols-4 gap-4">
                <!-- Card 1 -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">QUALIFIED</p>
                    <h3 class="text-3xl font-extrabold text-slate-900 mt-2">85</h3>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium">All credentials verified</p>
                </div>
                <!-- Card 2 -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">ALLOCATION LINE</p>
                    <h3 class="text-3xl font-extrabold text-slate-900 mt-2">75</h3>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium">Current budget capacity</p>
                </div>
                <!-- Card 3 -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">INTERVIEW PENDING</p>
                    <h3 class="text-3xl font-extrabold text-slate-900 mt-2">8</h3>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium">Final scores incomplete</p>
                </div>
                <!-- Card 4 -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">AVERAGE MERIT</p>
                    <h3 class="text-3xl font-extrabold text-slate-900 mt-2">84.6</h3>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium">Across qualified pool</p>
                </div>
            </div>

            <!-- Table Card Section -->
            <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
                <!-- Table Header Controls -->
                <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-ribbon"></i>
                        </div>
                        <h2 class="text-sm font-bold text-slate-900 tracking-wide">Barangay Taft Scholarship Merit Scoring & Priority Ranking</h2>
                    </div>
                    <span class="text-xs text-slate-500">Sorted by priority scoring model</span>
                </div>

                <!-- Search and Filters Bar -->
                <div class="p-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="relative w-80">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="text" placeholder="Search applicant name or BrgyAid ID" class="w-full bg-white border border-slate-200 rounded-xl pl-10 pr-4 py-2 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-600 transition-all">
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <select class="bg-white border border-slate-200 text-slate-700 text-xs rounded-xl px-3.5 py-2 pr-8 appearance-none focus:outline-none focus:border-indigo-600 cursor-pointer">
                                <option>All eligibility states</option>
                                <option>Approved for Allocation</option>
                                <option>Interview Pending</option>
                                <option>Qualified</option>
                            </select>
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400 text-[10px]">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </div>
                        <span class="text-xs font-semibold text-slate-500">85 candidates</span>
                    </div>
                </div>

                <!-- Candidates Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-[11px] font-bold text-slate-500 tracking-wider uppercase bg-slate-50/80">
                                <th class="py-3.5 px-6">RANK</th>
                                <th class="py-3.5 px-6">CANDIDATE</th>
                                <th class="py-3.5 px-6">GRADES (50%)</th>
                                <th class="py-3.5 px-6">INCOME (40%)</th>
                                <th class="py-3.5 px-6">TOTAL SCORE</th>
                                <th class="py-3.5 px-6 text-right">ELIGIBILITY STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs font-medium">
                            <!-- Row 1 -->
                            <tr class="hover:bg-slate-50/80 transition-all">
                                <td class="py-4 px-6 font-bold text-indigo-600">#01</td>
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900">Ma. Clarissa Santos</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">GWA 1.15 • Brgy. Taft</p>
                                </td>
                                <td class="py-4 px-6 text-slate-700 font-semibold">58.20 / 60</td>
                                <td class="py-4 px-6 text-slate-700 font-semibold">38.50 / 40</td>
                                <td class="py-4 px-6 text-emerald-600 font-extrabold text-sm">96.70 / 100</td>
                                <td class="py-4 px-6 text-right">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">
                                        Approved for Allocation
                                    </span>
                                </td>
                            </tr>
                            <!-- Row 2 -->
                            <tr class="hover:bg-slate-50/80 transition-all">
                                <td class="py-4 px-6 font-bold text-indigo-600">#02</td>
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900">Mateo Dela Cruz</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">GWA 1.30 • Brgy. Taft</p>
                                </td>
                                <td class="py-4 px-6 text-slate-700 font-semibold">55.80 / 60</td>
                                <td class="py-4 px-6 text-slate-700 font-semibold">39.00 / 40</td>
                                <td class="py-4 px-6 text-emerald-600 font-extrabold text-sm">94.80 / 100</td>
                                <td class="py-4 px-6 text-right">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">
                                        Approved for Allocation
                                    </span>
                                </td>
                            </tr>
                            <!-- Row 3 -->
                            <tr class="hover:bg-slate-50/80 transition-all">
                                <td class="py-4 px-6 font-bold text-indigo-600">#03</td>
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900">Emilio Aguinaldo II</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">GWA 1.45 • Brgy. Taft</p>
                                </td>
                                <td class="py-4 px-6 text-slate-700 font-semibold">52.20 / 60</td>
                                <td class="py-4 px-6 text-slate-700 font-semibold">36.00 / 40</td>
                                <td class="py-4 px-6 text-slate-900 font-extrabold text-sm">88.20 / 100</td>
                                <td class="py-4 px-6 text-right">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-semibold">
                                        Interview Pending
                                    </span>
                                </td>
                            </tr>
                            <!-- Row 4 -->
                            <tr class="hover:bg-slate-50/80 transition-all">
                                <td class="py-4 px-6 font-bold text-indigo-600">#04</td>
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900">Patricia Alcaraz</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">GWA 1.48 • Brgy. Taft</p>
                                </td>
                                <td class="py-4 px-6 text-slate-700 font-semibold">51.90 / 60</td>
                                <td class="py-4 px-6 text-slate-700 font-semibold">35.50 / 40</td>
                                <td class="py-4 px-6 text-slate-900 font-extrabold text-sm">87.40 / 100</td>
                                <td class="py-4 px-6 text-right">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-700 text-[11px] font-semibold">
                                        Qualified
                                    </span>
                                </td>
                            </tr>
                            <!-- Row 5 -->
                            <tr class="hover:bg-slate-50/80 transition-all">
                                <td class="py-4 px-6 font-bold text-indigo-600">#05</td>
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900">Lea Garcia</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">GWA 1.52 • Brgy. Taft</p>
                                </td>
                                <td class="py-4 px-6 text-slate-700 font-semibold">50.70 / 60</td>
                                <td class="py-4 px-6 text-slate-700 font-semibold">35.80 / 40</td>
                                <td class="py-4 px-6 text-slate-900 font-extrabold text-sm">86.50 / 100</td>
                                <td class="py-4 px-6 text-right">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-700 text-[11px] font-semibold">
                                        Qualified
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>