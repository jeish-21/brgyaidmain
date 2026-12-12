<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgyAid - Credential Approved</title>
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
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fa-solid fa-house w-5"></i>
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
                <a href="{{ route('admin.interviews.index') }}" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all">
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

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto min-h-screen p-4 sm:p-6 lg:p-8 space-y-6">
        
        <!-- Header -->
        <header class="bg-white rounded-2xl p-4 sm:px-6 shadow-sm border border-slate-200/80 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-3 w-full md:w-auto">
                <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Staff Admin</h1>
                <span class="text-slate-300">/</span>
                <span class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Document Approved</span>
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

        <!-- Top Title & Return Link -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold text-indigo-600 uppercase tracking-wider">SL-2024-8910 • MATEO DELA CRUZ</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">Credential approved</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">The certificate passed all verification checks and is now permanently recorded in the applicant audit trail.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900">Return to Queue</a>
        </div>

        <!-- Success Alert Banner -->
        <div class="bg-emerald-50 border border-emerald-200/80 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-start space-x-3">
                <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">
                    <i class="fa-solid fa-check text-xs"></i>
                </div>
                <div>
                    <div class="font-bold text-emerald-900 text-sm">Approval recorded successfully</div>
                    <div class="text-xs text-emerald-700 mt-0.5">Approved by Robert Tan on Aug 24, 2024 at 10:52 AM • Audit hash 8F2A...9C71</div>
                </div>
            </div>
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition-all whitespace-nowrap">
                Review Next Document
            </button>
        </div>

        <!-- Main Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Side: Certificate Preview Box (Spans 2 columns) -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 sm:p-6 space-y-4">
                
                <!-- Card Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-3">
                    <div class="flex items-center space-x-2.5">
                        <i class="fa-regular fa-file-lines text-slate-700"></i>
                        <h3 class="font-bold text-slate-900 text-base">Certificate of Indigency</h3>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <span class="text-xs text-slate-500 hidden sm:inline">certificate_indigency_mdelacruz.pdf • 1 page • 842 KB</span>
                        <div class="flex items-center bg-slate-50 border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                            <button class="px-3 py-1.5 text-slate-600 hover:bg-slate-100 text-xs font-bold border-r border-slate-200">-</button>
                            <span class="px-3 py-1.5 text-xs font-bold text-slate-700">100%</span>
                            <button class="px-3 py-1.5 text-slate-600 hover:bg-slate-100 text-xs font-bold border-l border-slate-200">+</button>
                        </div>
                        <button class="bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-bold px-3 py-1.5 rounded-xl transition-all flex items-center space-x-1.5 shadow-sm">
                            <i class="fa-solid fa-download text-slate-400"></i>
                            <span>Download</span>
                        </button>
                    </div>
                </div>

                <!-- Document Paper Mockup Preview -->
                <div class="bg-slate-100/80 rounded-2xl p-6 sm:p-10 flex items-center justify-center border border-slate-200/60 min-h-[420px]">
                    <div class="bg-white rounded-xl shadow-md p-8 sm:p-12 max-w-lg w-full text-center space-y-6 border border-slate-200">
                        <div class="space-y-1">
                            <div class="text-[11px] font-bold text-slate-600 tracking-wider">REPUBLIC OF THE PHILIPPINES</div>
                            <div class="text-[10px] text-slate-400 font-medium">BARANGAY TAFT • DISTRICT V</div>
                        </div>
                        
                        <div class="text-base font-extrabold text-slate-900 tracking-wide pt-2">
                            CERTIFICATE OF INDIGENCY
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed text-justify px-2">
                            This is to certify that MATEO DELA CRUZ, of legal age and a bona fide resident of 45 Rizal Street, Barangay Taft, belongs to an indigent household with an annual income below the local scholarship threshold.
                        </p>

                        <p class="text-xs text-slate-600 leading-relaxed text-justify px-2">
                            Issued upon request for the purpose of supporting his BrgyAid scholarship application for Academic Year 2024–2025.
                        </p>

                        <div class="flex items-end justify-between pt-8 text-left text-xs">
                            <div>
                                <span class="text-slate-400 text-[10px] block">Issued: August 19, 2024</span>
                            </div>
                            <div class="text-right">
                                <span class="font-bold text-slate-900 block">HON. ROBERT TAN</span>
                                <span class="text-[10px] text-slate-400 block">Barangay Chairman</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Side: Verification Checklist & Decision (Spans 1 column) -->
            <div class="space-y-6">
                
                <!-- Verification Checklist Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 sm:p-6 space-y-4">
                    <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
                        <i class="fa-solid fa-list-check text-slate-700"></i>
                        <h3 class="font-bold text-slate-900 text-sm">Verification Checklist</h3>
                    </div>

                    <div class="space-y-3.5 text-xs">
                        <div class="flex items-center space-x-3 text-slate-700 font-medium">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                            <span>Applicant name matches profile</span>
                        </div>
                        <div class="flex items-center space-x-3 text-slate-700 font-medium">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                            <span>Barangay and address are valid</span>
                        </div>
                        <div class="flex items-center space-x-3 text-slate-700 font-medium">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                            <span>Issue date within 90 days</span>
                        </div>
                        <div class="flex items-center space-x-3 text-slate-700 font-medium">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                            <span>Authorized signature visible</span>
                        </div>
                    </div>
                </div>

                <!-- Decision Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 sm:p-6 space-y-4">
                    <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
                        <i class="fa-solid fa-shield-halved text-slate-700"></i>
                        <h3 class="font-bold text-slate-900 text-sm">Decision</h3>
                    </div>

                    <div class="space-y-3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                            Verified
                        </span>
                        
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Mateo now has 4 of 4 required credentials verified and can proceed to merit ranking.
                        </p>

                        <button class="w-full border border-indigo-200 hover:bg-indigo-50 text-indigo-600 font-bold text-xs py-3 px-4 rounded-xl shadow-sm transition-all text-center">
                            Open Applicant Profile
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