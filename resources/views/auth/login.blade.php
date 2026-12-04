<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --brand-red: #d90416;
            --brand-red-hover: #b50312;
            --ink-dark: #1f2328;
            --muted-text: #6c757d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                linear-gradient(rgba(18, 12, 14, 0.45), rgba(18, 12, 14, 0.45)),
                url("{{ asset('img/bg2.jpg') }}") center / cover no-repeat fixed;
            color: var(--ink-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 16px 38px rgba(0, 0, 0, 0.3);
        }

        .login-header {
            background-color: var(--brand-red);
            padding: 20px 24px;
            text-align: center;
        }

        .login-header h4 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff;
        }

        .login-body {
            padding: 28px 28px 22px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.95rem;
            color: #495057;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            font-size: 1rem;
            border: 1px solid #ced4da;
            border-radius: 8px;
            color: var(--ink-dark);
            background-color: #ffffff;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--brand-red);
            box-shadow: 0 0 0 0.2rem rgba(217, 4, 22, 0.22);
        }

        .btn-login {
            width: 100%;
            padding: 11px 16px;
            font-size: 1rem;
            font-weight: 700;
            color: #ffffff;
            background-color: var(--brand-red);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn-login:hover {
            background-color: var(--brand-red-hover);
        }

        .demo-box {
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px solid #eceff2;
            text-align: center;
            font-size: 0.9rem;
            color: var(--muted-text);
        }

        .demo-box code {
            background: #eef3ff;
            color: #1d4ed8;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <h4>Admin Login</h4>
        </div>

        <div class="login-body">
            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        required
                    >
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="demo-box">
                Demo Login : <code>admin@contoh.com</code> / <code>password</code>
            </div>
        </div>
    </div>
</body>
</html>