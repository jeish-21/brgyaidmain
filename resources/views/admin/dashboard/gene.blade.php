<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgyAid - Post-Audit Report</title>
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
                <span class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Post-Audit Report</span>
                <span class="ml-2 bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-medium px-3 py-1 rounded-full hidden sm:inline-block">
                    Barangay Taft (District V)
                </span>
            </div>

            <div class="flex items-center space-x-4 w-full md:w-auto justify-end">
                <!-- Export Report PDF Top Button -->
                <button class="bg-brand-purple hover:bg-brand-purpleHover text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center space-x-2">
                    <i class="fa-solid fa-file-arrow-down text-sm"></i>
                    <span>Export Report PDF</span>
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
                        <div class="p-4 text-xs text-slate-500 text-center">No new unread messages</div>
                    </div>
                </div>

                <!-- User Profile Info -->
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
                </div>
            </div>
        </header>

        <!-- Report Page Banner Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 px-1">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Scholarship post-audit report</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Evaluation-ready summary of application processing, verification decisions, ranking integrity, and fund utilization for Barangay Taft.</p>
            </div>
            <div class="flex items-center space-x-3 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    Return To Dashboard
                </a>
                <button class="border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    Edit Report Scope
                </button>
                <button class="bg-brand-purple hover:bg-brand-purpleHover text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm flex items-center space-x-2">
                    <i class="fa-solid fa-download text-xs"></i>
                    <span>Download PDF</span>
                </button>
            </div>
        </div>

        <!-- System Integrity Status Alert Box -->
        <div class="bg-emerald-50/70 border border-emerald-200/80 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-emerald-100 border border-emerald-200 text-emerald-600 flex items-center justify-center shrink-0 text-sm">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-emerald-950 text-sm">Report generated and integrity sealed</h4>
                    <p class="text-xs text-emerald-700 mt-0.5">Scope: AY 2024–2025 • Barangay Taft • Aug 1–24, 2024 • 1,284 immutable events analyzed</p>
                </div>
            </div>
            <span class="text-xs font-bold text-emerald-700 bg-emerald-100/80 border border-emerald-200 px-3 py-1 rounded-full self-start sm:self-auto">
                No critical exceptions
            </span>
        </div>

        <!-- Metric Summary Cards Row -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Metric 1 -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-2">
                <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase block">APPLICATIONS</span>
                <div class="text-3xl font-extrabold text-slate-900">30</div>
                <div class="text-[11px] text-slate-400">100% jurisdiction matched</div>
            </div>

            <!-- Metric 2 -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-2">
                <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase block">VERIFIED CREDENTIALS</span>
                <div class="text-3xl font-extrabold text-emerald-600">294</div>
                <div class="text-[11px] text-slate-400">94.2% complete</div>
            </div>

            <!-- Metric 3 -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-2">
                <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase block">QUALIFIED CANDIDATES</span>
                <div class="text-3xl font-extrabold text-slate-900">85</div>
                <div class="text-[11px] text-slate-400">Model v2.4 ranked</div>
            </div>

            <!-- Metric 4 -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-2">
                <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase block">FUNDS RECONCILED</span>
                <div class="text-3xl font-extrabold text-emerald-600">₱450K</div>
                <div class="text-[11px] text-slate-400">0 variance detected</div>
            </div>
        </section>

        <!-- Main Detailed Report Content Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pb-8">
            
            <!-- Left 2 Columns: Audit Findings List -->
            <section class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-6">
                <div class="flex items-center space-x-2.5 border-b border-slate-100 pb-4">
                    <i class="fa-regular fa-clipboard text-slate-700"></i>
                    <h2 class="font-bold text-slate-900 text-sm sm:text-base">Audit Findings</h2>
                </div>

                <div class="divide-y divide-slate-100 space-y-5">
                    <!-- Finding 1 -->
                    <div class="flex items-center justify-between pt-1">
                        <div class="space-y-0.5">
                            <h3 class="font-bold text-slate-900 text-sm">Application jurisdiction</h3>
                            <p class="text-xs text-slate-500">30 of 30 records matched Barangay Taft residency evidence.</p>
                        </div>
                        <span class="bg-emerald-50 text-emerald-600 border border-emerald-200/60 text-xs font-extrabold px-3 py-1 rounded-full">Pass</span>
                    </div>

                    <!-- Finding 2 -->
                    <div class="flex items-center justify-between pt-4">
                        <div class="space-y-0.5">
                            <h3 class="font-bold text-slate-900 text-sm">Document verification</h3>
                            <p class="text-xs text-slate-500">18 credentials remain open; 4 have documented applicant deficiencies.</p>
                        </div>
                        <span class="bg-amber-50 text-amber-600 border border-amber-200/60 text-xs font-extrabold px-3 py-1 rounded-full">Attention</span>
                    </div>

                    <!-- Finding 3 -->
                    <div class="flex items-center justify-between pt-4">
                        <div class="space-y-0.5">
                            <h3 class="font-bold text-slate-900 text-sm">Merit scoring integrity</h3>
                            <p class="text-xs text-slate-500">All 85 qualified candidates were calculated from locked verified inputs.</p>
                        </div>
                        <span class="bg-emerald-50 text-emerald-600 border border-emerald-200/60 text-xs font-extrabold px-3 py-1 rounded-full">Pass</span>
                    </div>

                    <!-- Finding 4 -->
                    <div class="flex items-center justify-between pt-4">
                        <div class="space-y-0.5">
                            <h3 class="font-bold text-slate-900 text-sm">Budget reconciliation</h3>
                            <p class="text-xs text-slate-500">₱450,000 in disbursements matched 85 grantee records with zero variance.</p>
                        </div>
                        <span class="bg-emerald-50 text-emerald-600 border border-emerald-200/60 text-xs font-extrabold px-3 py-1 rounded-full">Pass</span>
                    </div>

                    <!-- Finding 5 -->
                    <div class="flex items-center justify-between pt-4">
                        <div class="space-y-0.5">
                            <h3 class="font-bold text-slate-900 text-sm">Reviewer traceability</h3>
                            <p class="text-xs text-slate-500">Every approval, flag, and upload request has an actor, time, and hash.</p>
                        </div>
                        <span class="bg-emerald-50 text-emerald-600 border border-emerald-200/60 text-xs font-extrabold px-3 py-1 rounded-full">Pass</span>
                    </div>
                </div>
            </section>

            <!-- Right Column: Report Contents & Integrity Seal -->
            <div class="space-y-6">
                
                <!-- Report Contents Index Card -->
                <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-4">
                    <div class="flex items-center space-x-2.5 border-b border-slate-100 pb-4">
                        <i class="fa-solid fa-list-ul text-slate-700"></i>
                        <h2 class="font-bold text-slate-900 text-sm sm:text-base">Report Contents</h2>
                    </div>

                    <div class="space-y-3.5 text-xs font-medium">
                        <a href="#" class="flex items-center space-x-3 text-indigo-600 hover:text-indigo-800 transition-colors">
                            <span class="font-bold">01</span>
                            <span>Executive summary</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 text-indigo-600 hover:text-indigo-800 transition-colors">
                            <span class="font-bold">02</span>
                            <span>Applicant processing</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 text-indigo-600 hover:text-indigo-800 transition-colors">
                            <span class="font-bold">03</span>
                            <span>Credential exceptions</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 text-indigo-600 hover:text-indigo-800 transition-colors">
                            <span class="font-bold">04</span>
                            <span>Merit ranking controls</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 text-indigo-600 hover:text-indigo-800 transition-colors">
                            <span class="font-bold">05</span>
                            <span>Budget reconciliation</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 text-indigo-600 hover:text-indigo-800 transition-colors">
                            <span class="font-bold">06</span>
                            <span>Immutable event appendix</span>
                        </a>
                    </div>
                </section>

                <!-- Integrity Seal Verification Card -->
                <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-4">
                    <div class="flex items-center space-x-2.5 border-b border-slate-100 pb-4">
                        <i class="fa-solid fa-shield-halved text-slate-700"></i>
                        <h2 class="font-bold text-slate-900 text-sm sm:text-base">Integrity Seal</h2>
                    </div>

                    <p class="text-xs text-slate-500 leading-relaxed">
                        Signed by Hon. Robert Tan and generated from read-only audit events.
                    </p>

                    <div class="space-y-1 pt-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">REPORT HASH</span>
                        <div class="text-xs font-mono font-semibold text-slate-800 bg-slate-50 border border-slate-200 p-3 rounded-xl break-all">
                            A91F-4C26-88DB-721E
                        </div>
                    </div>

                    <div class="pt-1">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200/60">
                            Signature valid
                        </span>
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

        // Dropdown toggling logic
        function toggleNotifications(event) {
            event.stopPropagation();
            document.getElementById('notificationMenu').classList.toggle('hidden');
        }

        function toggleProfile(event) {
            event.stopPropagation();
        }

        window.addEventListener('click', function(e) {
            const notifMenu = document.getElementById('notificationMenu');
            if (notifMenu && !notifMenu.contains(e.target)) {
                notifMenu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>