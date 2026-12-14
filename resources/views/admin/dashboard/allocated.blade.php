<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgyAid - Allocated Budget</title>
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

    <!-- Sidebar (Dark Theme) -->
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
                <a href="{{ route('admin.document-verification.certi') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-file-shield w-5"></i>
                    <span>Doc Verification</span>
                </a>
                <a href="{{ route('admin.dashboard.interview') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-calendar-days w-5"></i>
                    <span>Interviews</span>
                </a>
                
                 <a href="{{ route('admin.budget.index') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-shield-halved w-5"></i>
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
                <span class="text-slate-900 font-semibold">Allocated Budget</span>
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
                    <span class="text-[10px] font-bold uppercase tracking-widest text-indigo-600">AY 2024-2025 SCHOLARSHIP FUND</span>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight mt-0.5">Jurisdiction budget utilization</h1>
                    <p class="text-xs text-slate-500 mt-1">Track committed, disbursed, and remaining funds for Barangay Taft scholarship awards.</p>
                </div>
                <div class="flex items-center space-x-4 text-xs font-semibold pb-1">
                    <a href="{{ route('admin.dashboard') }}" class="text-indigo-600 hover:text-indigo-700 transition-all">
                        Return To Dashboard
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="#" class="text-indigo-600 hover:text-indigo-700 transition-all flex items-center space-x-1.5">
                        <i class="fa-solid fa-download text-[11px]"></i>
                        <span>Export Budget Ledger</span>
                    </a>
                </div>
            </div>

            <!-- Top Metric Cards Grid (4 columns) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Card 1 -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">TOTAL ALLOCATED</p>
                    <h3 class="text-2xl font-extrabold whitespace-nowrap text-slate-900 mt-2">₱600K</h3>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium">Approved annual fund</p>
                </div>
                <!-- Card 2 -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">DISBURSED</p>
                    <h3 class="text-2xl font-extrabold whitespace-nowrap text-emerald-600 mt-2">₱450K</h3>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium">85 grantees paid</p>
                </div>
                <!-- Card 3 -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">COMMITTED</p>
                    <h3 class="text-2xl font-extrabold whitespace-nowrap text-amber-600 mt-2">₱30K</h3>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium">6 approved awards</p>
                </div>
                <!-- Card 4 -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">AVAILABLE</p>
                    <h3 class="text-2xl font-extrabold whitespace-nowrap text-slate-900 mt-2">₱120K</h3>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium">20.0% uncommitted</p>
                </div>
            </div>

            <!-- Main Content Grid (Left: Fund Utilization & Ledger, Right: Fund Controls & Forecast) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <!-- Left Column (Span 8) -->
                <div class="lg:col-span-8 space-y-6">
                    
                    <!-- Fund Utilization Progress Card -->
                    <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2.5">
                                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-chart-pie"></i>
                                </div>
                                <h2 class="text-sm font-bold text-slate-900">Fund Utilization</h2>
                            </div>
                        </div>

                        <div class="flex items-baseline justify-between pt-1">
                            <div>
                                <span class="text-2xl font-extrabold text-slate-900">₱450,000.00</span>
                                <span class="text-xs text-slate-500 ml-2">disbursed</span>
                            </div>
                            <span class="text-xs font-bold text-amber-600">₱150,000.00 remaining</span>
                        </div>

                        <p class="text-[11px] text-slate-500">75.0% of allocated funds</p>

                        <!-- Multi-segment Progress Bar -->
                        <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden flex">
                            <div class="bg-indigo-600 h-full" style="width: 75%;"></div>
                            <div class="bg-amber-400 h-full" style="width: 5%;"></div>
                            <div class="bg-slate-200 h-full" style="width: 20%;"></div>
                        </div>

                        <!-- Legend -->
                        <div class="flex items-center space-x-6 pt-2 text-xs font-medium text-slate-600">
                            <div class="flex items-center space-x-2">
                                <span class="w-3 h-3 rounded-full bg-indigo-600 inline-block"></span>
                                <span>Disbursed</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="w-3 h-3 rounded-full bg-amber-400 inline-block"></span>
                                <span>Committed</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="w-3 h-3 rounded-full bg-slate-200 inline-block"></span>
                                <span>Available</span>
                            </div>
                        </div>
                    </div>

                    <!-- Disbursement Ledger Section -->
                    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
                        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                            <div class="flex items-center space-x-2.5">
                                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-list-check"></i>
                                </div>
                                <h2 class="text-sm font-bold text-slate-900 tracking-wide">Disbursement Ledger</h2>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-600 text-[11px] font-semibold">
                                05 allocation records
                            </span>
                        </div>

                        <!-- Table -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-200 text-[11px] font-bold text-slate-500 tracking-wider uppercase bg-slate-50/80">
                                        <th class="py-3.5 px-6">BATCH / DATE</th>
                                        <th class="py-3.5 px-6">RECIPIENTS</th>
                                        <th class="py-3.5 px-6">AMOUNT</th>
                                        <th class="py-3.5 px-6">STATUS</th>
                                        <th class="py-3.5 px-6 text-right">REFERENCE</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                                    <!-- Row 1 -->
                                    <tr class="hover:bg-slate-50/80 transition-all">
                                        <td class="py-4 px-6 font-bold text-slate-900">Batch 04 • Aug 23</td>
                                        <td class="py-4 px-6 text-slate-600">18 grantees</td>
                                        <td class="py-4 px-6 font-extrabold text-slate-900">₱90,000.00</td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">
                                                Disbursed
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-right text-slate-400 font-mono text-[11px]">DB-2024-0823</td>
                                    </tr>
                                    <!-- Row 2 -->
                                    <tr class="hover:bg-slate-50/80 transition-all">
                                        <td class="py-4 px-6 font-bold text-slate-900">Batch 03 • Aug 16</td>
                                        <td class="py-4 px-6 text-slate-600">22 grantees</td>
                                        <td class="py-4 px-6 font-extrabold text-slate-900">₱110,000.00</td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">
                                                Disbursed
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-right text-slate-400 font-mono text-[11px]">DB-2024-0816</td>
                                    </tr>
                                    <!-- Row 3 -->
                                    <tr class="hover:bg-slate-50/80 transition-all">
                                        <td class="py-4 px-6 font-bold text-slate-900">Batch 02 • Aug 09</td>
                                        <td class="py-4 px-6 text-slate-600">25 grantees</td>
                                        <td class="py-4 px-6 font-extrabold text-slate-900">₱125,000.00</td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">
                                                Disbursed
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-right text-slate-400 font-mono text-[11px]">DB-2024-0809</td>
                                    </tr>
                                    <!-- Row 4 -->
                                    <tr class="hover:bg-slate-50/80 transition-all">
                                        <td class="py-4 px-6 font-bold text-slate-900">Batch 01 • Aug 02</td>
                                        <td class="py-4 px-6 text-slate-600">20 grantees</td>
                                        <td class="py-4 px-6 font-extrabold text-slate-900">₱100,000.00</td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">
                                                Disbursed
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-right text-slate-400 font-mono text-[11px]">DB-2024-0802</td>
                                    </tr>
                                    <!-- Row 5 -->
                                    <tr class="hover:bg-slate-50/80 transition-all">
                                        <td class="py-4 px-6 font-bold text-slate-900">Next allocation</td>
                                        <td class="py-4 px-6 text-slate-600">6 candidates</td>
                                        <td class="py-4 px-6 font-extrabold text-slate-900">₱30,000.00</td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-semibold">
                                                Committed
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-right text-slate-400 text-[11px]">Pending release</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <!-- Right Column (Span 4) -->
                <div class="lg:col-span-4 space-y-6">
                    
                    <!-- Fund Controls Card -->
                    <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm space-y-4">
                        <div class="flex items-center space-x-2.5 pb-2 border-b border-slate-100">
                            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">
                                <i class="fa-solid fa-sliders"></i>
                            </div>
                            <h2 class="text-sm font-bold text-slate-900">Fund Controls</h2>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Fund Owner</label>
                                <input type="text" value="Barangay Taft" disabled class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Approved Ceiling</label>
                                <input type="text" value="₱600,000.00" disabled class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Grant Amount</label>
                                <input type="text" value="₱5,000 per beneficiary" disabled class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Maximum Capacity</label>
                                <input type="text" value="120 beneficiaries" disabled class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-700 font-medium">
                            </div>
                        </div>

                        <div class="pt-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">
                                Within budget policy
                            </span>
                        </div>
                    </div>

                    <!-- Allocation Forecast Card -->
                    <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm space-y-4">
                        <div class="flex items-center space-x-2.5 pb-2 border-b border-slate-100">
                            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <h2 class="text-sm font-bold text-slate-900">Allocation Forecast</h2>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed">
                            The remaining fund can support 24 additional awards, including 6 already committed to the next batch.
                        </p>

                        <div class="pt-2 flex items-center justify-between p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-xs font-semibold text-slate-500">Available capacity</span>
                            <span class="text-lg font-extrabold text-indigo-600">24 beneficiaries</span>
                        </div>
                    </div>

                </div>

            </div>

        </main>
    </div>

</body>
</html>

