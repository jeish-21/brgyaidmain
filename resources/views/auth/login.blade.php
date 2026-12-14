<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRGYAID - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    @vite('resources/css/auth.css')
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>
<body class="auth-page">

    <div class="container">
        <div class="row align-items-center justify-content-center min-vh-100">
            
            <div class="col-lg-6 col-md-10 text-center mb-5 mb-lg-0">
                <div class="mb-3">
                    <svg width="220" height="220" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M100 30L20 70L100 110L180 70L100 30Z" fill="#1e293b" stroke="#334155" stroke-width="4"/>
                        <path d="M45 92.5V135C45 135 70 155 100 155C130 155 155 135 155 135V92.5" fill="#1e293b" stroke="#334155" stroke-width="4"/>
                        <path d="M100 45L135 85H115V125H85V85H65L100 45Z" fill="#ff7800" stroke="#ffffff" stroke-width="3"/>
                        <path d="M165 75V120" stroke="#334155" stroke-width="4" stroke-linecap="round"/>
                        <circle cx="165" cy="123" r="5" fill="#334155"/>
                    </svg>
                </div>
                <div class="welcome-text">WELCOME TO</div>
                <div class="brand-title">BRGYAID</div>
            </div>

            <div class="col-lg-6 col-md-8 col-sm-10 d-flex justify-content-center">
                <div class="auth-card login-card">
                    
                    <h4 class="text-center fw-bold mb-4" id="form-title">USER LOGIN</h4>

                    @if(session('status') || session('success'))
                        <div class="alert alert-success py-2 small rounded-3 mb-3 text-center">
                            {{ session('status') ?? session('success') }}
                        </div>
                    @endif
                    @if(session('session_expired'))
                        <div class="alert alert-warning py-2 small rounded-3 mb-3 text-center" role="alert">
                            {{ session('session_expired') }}
                        </div>
                    @endif

                    <div class="role-switch-container">
                        <button type="button" class="role-btn active" id="btn-user" onclick="switchRole('student')">User</button>
                        <button type="button" class="role-btn" id="btn-admin" onclick="switchRole('admin')">Admin</button>
                        <button type="button" class="role-btn" id="btn-superadmin" onclick="switchRole('superadmin')">Super Admin</button>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger bg-danger text-white border-0 py-2 small rounded-3 mb-3 text-center">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <input type="hidden" name="role" id="role-input" value="student">

                        <div class="custom-input-group">
                            <i class="bi bi-person"></i>
                            <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="custom-input-group">
                            <i class="bi bi-lock"></i>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>

                        <button type="submit" class="btn auth-submit" id="submit-btn">SIGN IN AS USER</button>
                    </form>

                    <div class="text-center mt-4 auth-links">
                        <p class="mb-2 signup-prompt" id="student-signup-container">
                            Don't have an account? <a href="{{ route('register') }}" class="signup-link">Sign Up</a>
                        </p>
                        <p class="mb-2 signup-prompt" id="admin-request-container" style="display: none;">
                            Need an Admin account? <a href="{{ route('staff.request.create') }}" class="signup-link">Request Admin access</a>
                        </p>
                        <div><a href="{{ route('password.request') }}">Forgot Password</a></div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function switchRole(role) {
        const btnUser = document.getElementById('btn-user');
        const btnAdmin = document.getElementById('btn-admin');
        const btnSuperAdmin = document.getElementById('btn-superadmin');
        const formTitle = document.getElementById('form-title');
        const submitBtn = document.getElementById('submit-btn');
        const roleInput = document.getElementById('role-input');
        const studentSignupContainer = document.getElementById('student-signup-container');
        const adminRequestContainer = document.getElementById('admin-request-container');

        // Set the active value in hidden role input
        roleInput.value = role;

        // Reset active state for all buttons
        btnUser.classList.remove('active');
        btnAdmin.classList.remove('active');
        btnSuperAdmin.classList.remove('active');

        if (role === 'student') {
            btnUser.classList.add('active');
            formTitle.textContent = 'USER LOGIN';
            submitBtn.textContent = 'SIGN IN AS USER';
            studentSignupContainer.style.display = 'block';
            adminRequestContainer.style.display = 'none';
        } else if (role === 'admin') {
            btnAdmin.classList.add('active');
            formTitle.textContent = 'ADMIN LOGIN';
            submitBtn.textContent = 'SIGN IN AS ADMIN';
            studentSignupContainer.style.display = 'none';
            adminRequestContainer.style.display = 'block';
        } else if (role === 'superadmin') {
            btnSuperAdmin.classList.add('active');
            formTitle.textContent = 'SUPER ADMIN LOGIN';
            submitBtn.textContent = 'SIGN IN AS SUPER ADMIN';
            studentSignupContainer.style.display = 'none';
            adminRequestContainer.style.display = 'none';
        }
    }
    </script>
</body>
</html>