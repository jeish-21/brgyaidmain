<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRGYAID - Create Account</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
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

            <div class="col-lg-5 col-md-8 col-sm-10 d-flex justify-content-center">
                <div class="auth-card register-card">
                    
                    <h4 class="text-center card-title-text">CREATE ACCOUNT</h4>

                    @if($errors->any())
                        <div class="alert alert-danger py-2 mb-3 text-center register-error">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Ginamit nato ang route('register') ug @csrf aron mawala ang 419 error -->
                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                       
                        <div class="custom-input-group">
                            <i class="bi bi-person"></i>
                            <input type="text" name="name" class="form-control" placeholder="Full Name" value="{{ old('name') }}" required>
                        </div>

                        <div class="custom-input-group">
                            <i class="bi bi-envelope"></i>
                            <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required>
                        </div>

                        <div class="custom-input-group">
                            <select name="barangay_id" class="form-select" required aria-label="Barangay">
                                <option value="">Select your barangay</option>
                                @foreach ($barangays as $barangay)
                                    <option value="{{ $barangay->id }}" @selected(old('barangay_id') == $barangay->id)>{{ $barangay->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="custom-input-group">
                            <i class="bi bi-lock"></i>
                            <input type="password" name="password" class="form-control" placeholder="Create Password" required>
                        </div>

                        <div class="custom-input-group">
                            <i class="bi bi-lock"></i>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                        </div>

                        <button type="submit" class="btn auth-submit">SIGN UP</button>
                    </form>

                    <div class="text-center register-links">
                        Already have an account? <a href="{{ route('login') }}">Sign In</a>
                        <div class="mt-2">
                            Need staff access? <a href="{{ route('staff.request.create') }}">Submit a verification request</a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>