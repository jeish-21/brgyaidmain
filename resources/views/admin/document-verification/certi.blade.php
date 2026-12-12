<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgyAid - Staff Admin Dashboard</title>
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
                <a href="{{ route('admin.applications.index') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-regular fa-file-lines w-5"></i>
                    <span>Applications</span>
                </a>
           <a href="{{ route('admin.document-verification.certi') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-white bg-brand-active border border-slate-700/50 shadow-sm transition-all">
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


    <!-- Main Content Area -->
    <main class="flex-1 overflow-y-auto min-h-screen p-4 sm:p-6 lg:p-8 space-y-6">
        
        <!-- Top Navigation Header -->
        <header class="bg-white rounded-2xl p-4 sm:px-6 shadow-sm border border-slate-200/80 flex items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Staff Admin</h1>
                <span class="text-slate-300">/</span>
                <span class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Doc Verification Workspace</span>
                <span class="ml-2 bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-medium px-3 py-1 rounded-full hidden sm:inline-block">
                    Barangay Taft (District V)
                </span>
            </div>

            <div class="flex items-center space-x-4">
                <button class="relative p-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-600">
                    <i class="fa-regular fa-bell text-sm"></i>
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

        <!-- Workspace Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Column 1: Verification Queue (4 Cols) -->
            <div class="lg:col-span-4 bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="font-bold text-slate-900 text-sm">Verification Queue</h2>
                    <p class="text-xs text-slate-400">Barangay Taft Jurisdiction</p>
                </div>

                <!-- Search box -->
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                    <input type="text" placeholder="Search Applicant..." class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-indigo-500">
                </div>

                <div class="flex justify-between items-center text-xs pt-1">
                    <span class="text-slate-500 font-medium">Applicants (3 Awaiting)</span>
                    <span class="text-rose-600 font-bold">Urgent Action</span>
                </div>

                <!-- Queue Items -->
                <div class="space-y-3">
                    <!-- Active Item -->
                    <div class="p-3.5 rounded-xl border-2 border-indigo-600 bg-indigo-50/20 space-y-1.5 cursor-pointer">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-900 text-xs">Mateo Dela Cruz</span>
                            <span class="text-[10px] font-bold bg-amber-100 text-amber-700 px-2 py-0.5 rounded-md">Under Review</span>
                        </div>
                        <div class="text-[11px] text-slate-400">Ref: #SL-2024-8910</div>
                        <div class="text-[11px] text-slate-600 font-medium">Doc: Certificate of Indigency</div>
                    </div>

                    <!-- Item 2 -->
                    <div class="p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition-all space-y-1.5 cursor-pointer">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-900 text-xs">Jose Rizal Aquino</span>
                            <span class="text-[10px] font-bold bg-rose-100 text-rose-700 px-2 py-0.5 rounded-md">Flagged</span>
                        </div>
                        <div class="text-[11px] text-slate-400">Ref: #SL-2024-8935</div>
                        <div class="text-[11px] text-slate-600 font-medium">Doc: Barangay Clearance (Blurry)</div>
                    </div>

                    <!-- Item 3 -->
                    <div class="p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition-all space-y-1.5 cursor-pointer">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-900 text-xs">Ma. Clarissa Santos</span>
                            <span class="text-[10px] font-bold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-md">Verified</span>
                        </div>
                        <div class="text-[11px] text-slate-400">Ref: #SL-2024-8924</div>
                        <div class="text-[11px] text-slate-600 font-medium">Doc: Transcript of Records</div>
                    </div>
                </div>
            </div>

            <!-- Column 2: Document Preview & Compliance (5 Cols) -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Submitted Credential Verification Card -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-4">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                        <h3 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                            <i class="fa-regular fa-file-lines text-indigo-600"></i> Submitted Credential Verification
                        </h3>
                        <span class="text-xs text-indigo-600 font-medium">Active File (1 of 3)</span>
                    </div>

                    <!-- Routed Tabs -->
                    <div class="flex gap-2 text-xs font-semibold">
                        <a href="{{ route('admin.document-verification.certi') }}" class="bg-indigo-900 text-white px-3 py-1.5 rounded-lg">Certificate of Indigency</a>
                        <a href="{{ route('admin.document-verification.brg') }}" class="bg-slate-100 text-slate-600 hover:bg-slate-200 px-3 py-1.5 rounded-lg">Barangay Clearance</a>
                        <a href="{{ route('admin.document-verification.report') }}" class="bg-slate-100 text-slate-600 hover:bg-slate-200 px-3 py-1.5 rounded-lg">Report Card (GWA)</a>
                    </div>

                    <!-- Document Mockup Box -->
                    <div class="border border-slate-200 rounded-xl p-6 bg-slate-50/50 text-center space-y-4 relative">
                        <div class="text-[10px] text-slate-400 uppercase tracking-widest">Republic of the Philippines</div>
                        <div class="font-bold text-xs">OFFICE OF THE BARANGAY CHAIRMAN</div>
                        <div class="text-[10px] text-slate-500">Barangay Taft, District V, Manila</div>
                        
                        <div class="py-3 font-serif font-bold text-indigo-900 text-base tracking-wide underline">CERTIFICATE OF INDIGENCY</div>

                        <div class="text-[11px] text-left text-slate-700 leading-relaxed font-serif px-4">
                            <strong>TO WHOM IT MAY CONCERN:</strong><br><br>
                            This is to certify that <strong>MATEO DELA CRUZ</strong>, of legal age, Filipino, is a bona fide resident of Barangay Taft, District V, City of Manila. Under oath, our records confirm that this family falls within the low-income threshold, with a declared monthly household income of <strong>₱12,000.00</strong>.<br><br>
                            This certification is issued upon the request of the above-named student in support of his application for the Barangay Taft Scholarship Program.
                        </div>

                        <div class="flex justify-between items-end pt-6 text-[10px] text-slate-500 px-4">
                            <div>
                                Issued on: Aug 20, 2024<br>
                                <span class="text-emerald-600 font-bold">STATUS: VERIFIED LOCAL FILE</span>
                            </div>
                            <div class="text-right">
                                <span class="font-bold text-slate-800">HON. ROBERT TAN</span><br>
                                Barangay Chairman
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Compliance Determination -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-4">
                    <h3 class="font-bold text-slate-900 text-sm">Compliance Determination</h3>
                    
                    <div class="grid grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block mb-1">DEFICIENCY FLAG</span>
                            <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl font-medium text-slate-700 flex justify-between items-center">
                                None (Document fully compliant) <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </div>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block mb-1">AUDITOR INTERNAL NOTES</span>
                            <input type="text" value="Seal matches Manila Brgy Taft template. Signed." class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-700 focus:outline-none">
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-2">
                        <div class="flex gap-2">
                            <button class="border border-rose-200 text-rose-600 hover:bg-rose-50 px-3 py-2 rounded-xl text-xs font-bold transition-all">Flag Deficiency</button>
                            <button class="border border-slate-200 text-slate-700 hover:bg-slate-50 px-3 py-2 rounded-xl text-xs font-bold transition-all">Re-request Upload</button>
                        </div>
                        <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition-all">Verify & Approve Document</button>
                    </div>
                </div>
            </div>

            <!-- Column 3: Applicant & Schedule Info (3 Cols) -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Applicant Info Card -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-4">
                    <div class="flex items-center space-x-3 border-b border-slate-100 pb-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-sm">
                            MC
                        </div>
                        <div>
                            <div class="font-bold text-slate-900 text-sm">Mateo Dela Cruz</div>
                            <div class="text-[11px] text-slate-400">Applicant ID: APP-2024-8910</div>
                        </div>
                    </div>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Scholarship Type</span>
                            <span class="font-semibold text-slate-700">Tertiary Assistance</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Institution</span>
                            <span class="font-semibold text-slate-700">DLSU Manila</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Year Level</span>
                            <span class="font-semibold text-slate-700">College Freshman</span>
                        </div>
                    </div>
                </div>

                <!-- Priority Scoring Model -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-3">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                        <h4 class="font-bold text-slate-900 text-xs">Priority Scoring Model</h4>
                        <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded">Rank #02</span>
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Grades Score (60%)</span>
                            <span class="font-semibold">55.80 / 60 (GWA: 1.30)</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Income Score (40%)</span>
                            <span class="font-semibold">39.00 / 40 (₱12K/mo)</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-slate-100 font-bold">
                            <span class="text-slate-900">Total Priority Score</span>
                            <span class="text-indigo-600 text-sm">94.80 / 100</span>
                        </div>
                    </div>
                    <div class="text-[10px] text-emerald-600 font-semibold pt-1">
                        ✓ Currently within Taft allocated slots (Top 5 of 18)
                    </div>
                </div>

                <!-- Panel Interview Schedule -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-3">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                        <h4 class="font-bold text-slate-900 text-xs">Panel Interview Schedule</h4>
                        <button class="border border-slate-200 hover:bg-slate-50 text-slate-700 text-[10px] font-bold px-2.5 py-1 rounded-lg">Edit</button>
                    </div>

                    <div class="flex justify-between items-center text-xs">
                        <span class="font-bold text-slate-800">Aug 28, 2024</span>
                        <span class="font-bold text-amber-600">10:00 AM - 10:30 AM</span>
                    </div>
                    <div class="text-[11px] text-slate-500 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                        Room Location: Panel Room A (Taft Brgy. Hall)
                    </div>
                </div>

                <!-- Immutable Audit Log -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-3">
                    <h4 class="font-bold text-slate-900 text-xs border-b border-slate-100 pb-2">Immutable Audit Log</h4>
                    
                    <div class="space-y-2.5 text-[11px]">
                        <div>
                            <div class="flex items-center space-x-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span class="font-bold text-slate-800">Hon. Robert Tan</span> <span class="text-slate-600">uploaded local verification record.</span>
                            </div>
                            <div class="text-[9px] text-slate-400 pl-3">Aug 22, 2024 • 10:15 AM</div>
                        </div>
                        <div>
                            <div class="flex items-center space-x-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                <span class="font-bold text-slate-800">SYSTEM</span> <span class="text-slate-600">calculated Merit Score: 94.80</span>
                            </div>
                            <div class="text-[9px] text-slate-400 pl-3">Aug 21, 2024 • 11:32 AM</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>
</html>