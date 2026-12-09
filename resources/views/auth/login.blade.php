
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Football Club</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="football-auth-body">

    <div class="football-auth-container">

        <div class="football-auth-image">
            <div class="football-image-overlay">
                <h1>FOOTBALL<br>MANAGEMENT</h1>
                <p>Manage Your Club. Build Your Legacy.</p>
            </div>
        </div>

        <div class="football-auth-form">

            <div class="football-brand">
                <h1>FOOTBALL<span>MANIA</span></h1>
                <p>CLUB MANAGEMENT SYSTEM</p>
            </div>

            <div class="football-form-heading">
                <h2>Welcome Back!</h2>
                <p>Login untuk melanjutkan ke akun kamu.</p>
            </div>

            @if ($errors->any())
                <div class="football-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="football-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="football-input-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="football-input-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="football-submit">
                    LOGIN
                </button>
            </form>

            <div class="football-auth-footer">
                Belum punya akun?
                <a href="{{ url('/register') }}">Register di sini</a>
            </div>

        </div>

    </div>

    <p class="football-copyright">
        © 2026 Football Club Management System
    </p>

</body>
</html>
