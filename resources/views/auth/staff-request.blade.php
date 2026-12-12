<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request staff access | BrgyAid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/css/auth.css')
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>
<body class="auth-page">
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-xl-6">
                <section class="auth-card p-4 p-md-5">
                    <h1 class="h4 text-center mb-2">Request staff access</h1>
                    <p class="text-center text-secondary mb-4">
                        Your account will remain inactive until a Super Admin reviews your proof and approves the request.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('staff.request.store') }}" method="POST" enctype="multipart/form-data" class="d-grid gap-3">
                        @csrf
                        <div>
                            <label for="name" class="form-label">Full name</label>
                            <input id="name" name="name" value="{{ old('name') }}" class="form-control" maxlength="255" required autocomplete="name">
                        </div>
                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" maxlength="255" required autocomplete="email">
                        </div>
                        <div>
                            <label for="barangay_id" class="form-label">Barangay</label>
                            <select id="barangay_id" name="barangay_id" class="form-select" required>
                                <option value="">Select your barangay</option>
                                @foreach ($barangays as $barangay)
                                    <option value="{{ $barangay->id }}" @selected(old('barangay_id') == $barangay->id)>{{ $barangay->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="password" class="form-label">Password</label>
                            <input id="password" type="password" name="password" class="form-control" minlength="8" required autocomplete="new-password">
                        </div>
                        <div>
                            <label for="password_confirmation" class="form-label">Confirm password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" minlength="8" required autocomplete="new-password">
                        </div>
                        <div>
                            <label for="proof" class="form-label">Staff ID or proof of authorization</label>
                            <input id="proof" type="file" name="proof" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                            <div class="form-text">PDF, JPG, or PNG; maximum 5 MB. Only Super Admins can view this file.</div>
                        </div>
                        <button class="btn btn-primary" type="submit">Submit access request</button>
                    </form>

                    <p class="text-center mt-4 mb-0">
                        <a href="{{ route('register') }}">Create a student account</a>
                        <span class="text-secondary mx-1">·</span>
                        <a href="{{ route('login') }}">Sign in</a>
                    </p>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
