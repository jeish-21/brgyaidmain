
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Details | BrgyAid</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-52 bg-[#111827] text-white flex flex-col shrink-0">

        <!-- Logo -->
        <div class="h-16 flex items-center px-5 border-b border-slate-700/60">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-indigo-600 flex items-center justify-center font-bold">
                    B
                </div>
                <span class="font-bold text-base tracking-tight">BrgyAid</span>
            </div>
        </div>

        <!-- Staff Jurisdiction -->
        <div class="px-4 pt-5 pb-4">
            <div class="bg-white/10 rounded-xl px-3 py-2 text-center">
                <p class="text-[9px] text-slate-300 font-bold uppercase">
                    Staff Jurisdiction
                </p>
                <p class="text-[10px] text-amber-400 font-extrabold uppercase">
                    Barangay Taft
                </p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="px-3 space-y-1 text-xs font-medium">

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ route('admin.applications.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                <span>▤</span> Applications
            </a>

            <a href="#"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                <span>▧</span> Doc Verification
            </a>

            <a href="{{ route('admin.dashboard.interview') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-slate-700 text-white">
                <span>♧</span> Interviews
            </a>

            <a href="#"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                <span>▣</span> Budget
            </a>

            <a href="#"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                <span>◷</span> Audit Logs
            </a>

            <a href="#"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                <span>▤</span> Reports
            </a>

            <a href="#"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                <span>⚙</span> Settings
            </a>

        </nav>

        <!-- Logout -->
        <div class="mt-auto p-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full border border-slate-600 rounded-lg py-2 text-xs font-semibold hover:bg-slate-700 transition">
                    Logout
                </button>
            </form>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- TOP NAVIGATION -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-5 lg:px-7">

            <div class="text-xs font-semibold text-slate-700">
                Staff Admin
                <span class="text-slate-300 mx-1">/</span>
                <span class="text-slate-900">Interview Details</span>

                <span class="ml-2 text-[9px] bg-blue-50 text-blue-700 px-2 py-1 rounded-full font-bold">
                    Barangay Taft (District V)
                </span>
            </div>

            <div class="flex items-center gap-4">

                <button type="button"
                    onclick="window.print()"
                    class="bg-indigo-700 hover:bg-indigo-800 text-white text-[10px] font-bold px-4 py-2 rounded-lg shadow-sm transition">
                    ▣ &nbsp; Generate Post-Audit Report
                </button>

                <button type="button"
                    class="relative w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center">
                    ♧
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>

                <div class="flex items-center gap-2">
                    <div class="text-right">
                        <p class="text-[10px] font-bold text-slate-800">
                            Hon. Robert Tan
                        </p>
                        <p class="text-[8px] text-slate-500">
                            Barangay Taft Chairman
                        </p>
                    </div>

                    <div class="w-7 h-7 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-bold">
                        RT
                    </div>
                </div>

            </div>
        </header>


        <!-- PAGE CONTENT -->
        <div class="p-5 lg:p-7">

            <!-- PAGE HEADING -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">

                <div>
                    <p class="text-[9px] uppercase font-extrabold tracking-wide text-indigo-600 mb-1">
                        Confirmed Panel Interview
                    </p>

                    <h1 class="text-xl font-extrabold text-slate-900">
                        Mateo Dela Cruz <span class="text-slate-400">•</span> Aug 28, 2024
                    </h1>

                    <p class="text-[10px] text-slate-500 mt-1">
                        Session brief and evaluation workspace for the Barangay Taft scholarship committee.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">

                    <a href="{{ route('admin.dashboard') }}"
                       class="text-[9px] font-semibold text-slate-700 hover:text-indigo-700 px-2 py-2">
                        Return To Dashboard
                    </a>

                    <a href="{{ route('admin.dashboard.editsched') }}"
                       class="text-[9px] font-bold text-slate-700 bg-white border border-slate-200 rounded-lg px-3 py-2 hover:bg-slate-50">
                        Reschedule
                    </a>

                    <button type="button"
                       class="text-[9px] font-bold text-white bg-indigo-700 hover:bg-indigo-800 rounded-lg px-3 py-2">
                        Open Applicant Profile
                    </button>

                </div>
            </div>


            <!-- CONTENT GRID -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">

                <!-- LEFT COLUMN -->
                <div class="xl:col-span-2 space-y-4">

                    <!-- SESSION INFORMATION -->
                    <section class="bg-white rounded-xl border border-slate-200 p-5">

                        <h2 class="text-xs font-extrabold text-slate-900 flex items-center gap-2 mb-4">
                            <span>▣</span> Session Information
                        </h2>

                        <!-- Session Details -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">

                            <div>
                                <p class="text-[8px] font-extrabold text-slate-500 uppercase mb-2">
                                    Date
                                </p>
                                <div class="border border-slate-200 bg-slate-50 rounded-lg p-2 text-[9px] flex items-center gap-2">
                                    <span>▣</span>
                                    Wednesday, Aug 28, 2024
                                </div>
                            </div>

                            <div>
                                <p class="text-[8px] font-extrabold text-slate-500 uppercase mb-2">
                                    Time
                                </p>
                                <div class="border border-slate-200 bg-slate-50 rounded-lg p-2 text-[9px] flex items-center gap-2">
                                    <span>◷</span>
                                    10:00–10:30 AM
                                </div>
                            </div>

                            <div>
                                <p class="text-[8px] font-extrabold text-slate-500 uppercase mb-2">
                                    Location
                                </p>
                                <div class="border border-slate-200 bg-slate-50 rounded-lg p-2 text-[9px] flex items-center gap-2">
                                    <span>⌖</span>
                                    Panel Room A
                                </div>
                            </div>

                        </div>

                        <!-- Applicant Information -->
                        <div class="bg-emerald-50/70 border border-emerald-100 rounded-xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs">
                                    MD
                                </div>

                                <div>
                                    <p class="text-[11px] font-extrabold text-slate-900">
                                        Mateo Dela Cruz
                                    </p>

                                    <p class="text-[9px] text-slate-500 mt-1">
                                        BS Civil Engineering • GWA 1.30 • Household income ₱18,000
                                    </p>
                                </div>

                            </div>

                            <span class="text-[8px] font-extrabold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full whitespace-nowrap">
                                All documents verified
                            </span>

                        </div>

                    </section>


                    <!-- PANEL EVALUATION FORM -->
                    <section class="bg-white rounded-xl border border-slate-200 p-5">

                        <h2 class="text-xs font-extrabold text-slate-900 flex items-center gap-2 mb-4">
                            <span>▤</span> Panel Evaluation Form
                        </h2>

                        <div class="space-y-4">

                            <!-- Academic Motivation -->
                            <div class="border-b border-slate-200 pb-3">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <h3 class="text-[10px] font-extrabold text-slate-800">
                                            Academic motivation
                                        </h3>
                                        <p class="text-[8px] text-slate-400 mt-1">
                                            0–10 points
                                        </p>
                                    </div>

                                    <span class="text-[8px] font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                                        Not scored
                                    </span>
                                </div>
                            </div>

                            <!-- Community Involvement -->
                            <div class="border-b border-slate-200 pb-3">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <h3 class="text-[10px] font-extrabold text-slate-800">
                                            Community involvement
                                        </h3>
                                        <p class="text-[8px] text-slate-400 mt-1">
                                            0–10 points
                                        </p>
                                    </div>

                                    <span class="text-[8px] font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                                        Not scored
                                    </span>
                                </div>
                            </div>

                            <!-- Financial Need -->
                            <div class="border-b border-slate-200 pb-3">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <h3 class="text-[10px] font-extrabold text-slate-800">
                                            Financial need context
                                        </h3>
                                        <p class="text-[8px] text-slate-400 mt-1">
                                            0–10 points
                                        </p>
                                    </div>

                                    <span class="text-[8px] font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                                        Not scored
                                    </span>
                                </div>
                            </div>

                            <!-- Communication -->
                            <div class="pb-1">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <h3 class="text-[10px] font-extrabold text-slate-800">
                                            Communication and readiness
                                        </h3>
                                        <p class="text-[8px] text-slate-400 mt-1">
                                            0–10 points
                                        </p>
                                    </div>

                                    <span class="text-[8px] font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                                        Not scored
                                    </span>
                                </div>
                            </div>

                        </div>

                    </section>

                </div>


                <!-- RIGHT COLUMN -->
                <div class="space-y-4">

                    <!-- PANEL MEMBERS -->
                    <section class="bg-white rounded-xl border border-slate-200 p-5">

                        <h2 class="text-xs font-extrabold text-slate-900 flex items-center gap-2 mb-4">
                            <span>♙</span> Panel Members
                        </h2>

                        <div class="space-y-4">

                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full bg-slate-300"></div>
                                    <span class="text-[9px] text-slate-600">
                                        Hon. Robert Tan • Chair
                                    </span>
                                </div>
                                <span class="text-emerald-500 text-xs font-bold">✓</span>
                            </div>

                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full bg-slate-300"></div>
                                    <span class="text-[9px] text-slate-600">
                                        Dr. Elena Reyes • Education
                                    </span>
                                </div>
                                <span class="text-emerald-500 text-xs font-bold">✓</span>
                            </div>

                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full bg-slate-300"></div>
                                    <span class="text-[9px] text-slate-600">
                                        Ms. Grace Villanueva • Social Welfare
                                    </span>
                                </div>
                                <span class="text-emerald-500 text-xs font-bold">✓</span>
                            </div>

                        </div>

                    </section>


                    <!-- APPLICANT PREPARATION -->
                    <section class="bg-white rounded-xl border border-slate-200 p-5">

                        <h2 class="text-xs font-extrabold text-slate-900 flex items-center gap-2 mb-3">
                            <span>▣</span> Applicant Preparation
                        </h2>

                        <p class="text-[9px] text-slate-500 leading-relaxed mb-4">
                            Focus on Mateo's transition from senior high school to Civil Engineering and verify his plan to maintain scholarship standing.
                        </p>

                        <button type="button"
                            onclick="window.print()"
                            class="flex items-center gap-2 text-[9px] font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg px-3 py-2 mb-3 transition">
                            ♧ &nbsp; Print Interview Packet
                        </button>

                        <button type="button"
                            onclick="alert('Evaluation interface is for frontend demonstration only.')"
                            class="flex items-center gap-2 text-[9px] font-bold text-white bg-indigo-700 hover:bg-indigo-800 rounded-lg px-3 py-2 transition">
                            ▶ &nbsp; Start Evaluation
                        </button>

                    </section>

                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>
