<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRGYAID - Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <main class="container" style="max-width: 480px;">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Forgot your password?</h1>
                <p class="text-muted">Enter the email address used for your account to request a password reset. Since this system does not send email, a superadmin must approve your request first. After approval, submit this form again with the same email within 60 minutes and you will be able to set a new password right away.</p>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Account email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            class="form-control" autocomplete="email" required autofocus>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Submit reset request</button>
                </form>

                <p class="mt-3 mb-0"><a href="{{ route('login') }}">Back to sign in</a></p>
            </div>
        </div>
    </main>
</body>
</html>
