<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Re-requested - BrgyAid Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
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
                    <a href="#" class="flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm text-white bg-brand-active border border-slate-700/50 shadow-sm transition-all">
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

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            
            <!-- Top Navbar -->
            <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <h1 class="text-base font-bold text-slate-800">Staff Admin</h1>
                    <span class="text-slate-400">/</span>
                    <span class="text-sm font-semibold text-slate-600">Upload Re-requested</span>
                    <span class="bg-slate-100 text-sky-700 text-xs px-2.5 py-1 rounded-full font-medium ml-2">Barangay Taft (District V)</span>
                </div>
                
                <div class="flex items-center gap-4">
                    <button class="bg-indigo-900 text-white text-xs font-semibold px-4 py-2 rounded-lg flex items-center gap-2 shadow-sm">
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
                
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-xs text-slate-500 font-medium tracking-wider uppercase">SL-2024-8910 • MATEO DELA CRUZ</p>
                        <h2 class="text-2xl font-bold text-slate-900 mt-0.5">Replacement upload requested</h2>
                        <p class="text-xs text-slate-500 mt-1">Jose Rizal Aquino has been notified to replace the blurry Barangay Clearance before September 2, 2024.</p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-4 py-2 rounded-lg shadow-sm transition">
                        Return to Queue
                    </a>
                </div>

                <!-- Notification Banner -->
                <div class="bg-indigo-50/60 border border-indigo-100 rounded-2xl p-4 mb-6 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm">
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-indigo-900">Re-request sent through BrgyAid and SMS</p>
                            <p class="text-[11px] text-indigo-700/80">Delivery confirmed to +63 917 *** 8935 at 11:06 AM</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-sky-700 bg-white px-3 py-1.5 rounded-xl border border-sky-100 shadow-sm">Awaiting Upload</span>
                </div>

                <!-- Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Left: Document Preview -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <i class="fa-regular fa-file-pdf text-slate-500"></i>
                                <span class="font-bold text-sm text-slate-800">Certificate of Indigency</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-slate-500">certificate_indigency_mdelacruz.pdf • 1 page • 842 KB</span>
                                <div class="flex items-center bg-slate-100 rounded-lg px-2 py-1 text-xs gap-2">
                                    <button class="text-slate-500 hover:text-black">-</button>
                                    <span class="font-medium">100%</span>
                                    <button class="text-slate-500 hover:text-black">+</button>
                                </div>
                                <button class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition">
                                    <i class="fa-solid fa-download"></i>
                                    Download
                                </button>
                            </div>
                        </div>

                        <div class="bg-slate-100 rounded-xl p-8 mt-4 flex items-center justify-center min-h-[500px]">
                            <div class="bg-white w-full max-w-lg shadow-md rounded-lg p-10 border border-slate-200 text-center space-y-6">
                                <p class="text-xs tracking-widest font-bold text-slate-700">REPUBLIC OF THE PHILIPPINES</p>
                                <p class="text-[10px] text-slate-500">BARANGAY TAFT • DISTRICT V</p>
                                <h3 class="font-bold text-base text-slate-900 tracking-wide pt-4">CERTIFICATE OF INDIGENCY</h3>
                                <p class="text-xs text-slate-600 leading-relaxed text-justify px-4">
                                    This is to certify that MATEO DELA CRUZ, of legal age and a bona fide resident of 45 Rizal Street, Barangay Taft, belongs to an indigent household with an annual income below the local scholarship threshold.
                                </p>
                                <p class="text-xs text-slate-600 leading-relaxed text-justify px-4">
                                    Issued upon request for the purpose of supporting his BrgyAid scholarship application for Academic Year 2024–2025.
                                </p>
                                <div class="flex justify-between items-end pt-8 text-xs">
                                    <span class="text-slate-500">Issued: August 19, 2024</span>
                                    <div class="text-right">
                                        <p class="font-bold text-slate-800">HON. ROBERT TAN</p>
                                        <p class="text-[10px] text-slate-500">Barangay Chairman</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Verification & Details Panel -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                            <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2 mb-4">
                                <i class="fa-solid fa-list-check text-slate-600"></i>
                                Verification Checklist
                            </h3>
                            <ul class="space-y-3 text-xs text-slate-700">
                                <li class="flex items-center gap-2.5">
                                    <span class="text-emerald-600 bg-emerald-50 p-1 rounded-full"><i class="fa-solid fa-check text-[10px]"></i></span>
                                    Applicant name matches profile
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="text-emerald-600 bg-emerald-50 p-1 rounded-full"><i class="fa-solid fa-check text-[10px]"></i></span>
                                    Barangay and address are valid
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="text-emerald-600 bg-emerald-50 p-1 rounded-full"><i class="fa-solid fa-check text-[10px]"></i></span>
                                    Issue date within 90 days
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="text-emerald-600 bg-emerald-50 p-1 rounded-full"><i class="fa-solid fa-check text-[10px]"></i></span>
                                    Authorized signature visible
                                </li>
                            </ul>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                            <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2 mb-4">
                                <i class="fa-solid fa-circle-info text-indigo-600"></i>
                                Request Details
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Applicant</label>
                                    <div class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 font-medium">
                                        Jose Rizal Aquino
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Deficiency</label>
                                    <div class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 font-medium">
                                        Blurry Document
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Due Date</label>
                                    <div class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 font-medium">
                                        September 2, 2024
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Reminder Cadence</label>
                                    <div class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 font-medium">
                                        Today, 48h before due date
                                    </div>
                                </div>

                                <div class="pt-2">
                                    <button type="button" class="w-full bg-white hover:bg-slate-50 border border-indigo-200 text-indigo-700 font-semibold text-xs py-2.5 rounded-xl shadow-sm transition flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-link"></i>
                                        Copy Secure Upload Link
                                    </button>
                                </div>

                                <p class="text-[10px] text-slate-400 text-center mt-3">
                                    The prior document remains preserved as Version 1 in the immutable audit record.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </main>
        </div>

    </div>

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