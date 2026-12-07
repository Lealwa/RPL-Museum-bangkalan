<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css">
    <title>Login Museum Cakraningrat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #fff;
            padding: 40px 30px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            width: 700px;
            max-width: 90%;
        }
        .kalimat {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .gambar {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        .gambar img {
            max-width: 100%;
            height: auto;
            margin-right: 150px;
        }
        .form {
            width: 100%;
        }
        .form h4 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .input-wrapper {
            position: relative;
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .input-wrapper input {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            margin-bottom: 10px;
            background-color: rgb(224, 228, 231);
        }
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 7px;
            cursor: pointer;
        }
        .error {
            color: red;
            font-size: 20px;
            margin-top: -10px;
            margin-bottom: 10px;
        }
        .button {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            margin-top: 20px;
        }
        .button button {
            padding: 10px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
        }
        .button .login {
            background-color: #4CAF50;
            color: #fff;
            height: 40px;
        }
        .button .forgot {
            background-color: #f44336;
            color: #fff;
            height: 40px;
        }
        .button .forgot a {
            text-decoration: none;
            color: #fff;
            display: block;
            text-align: center;
        }
        .reg {
            text-align: center;
            margin-top: 10px;
        }
        .reg button {
            background-color: #008CBA;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        .reg button a {
            text-decoration: none;
            color: #fff;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="page-login">
    @include('partials.navbar')
    <div class="container">
        <div class="kalimat">
            LOGIN MUSEUM CAKRANINGRAT
        </div>
        <div class="gambar">
            <img src="img/cod.png" alt="Museum Cakraningrat Logo">
        </div>
        <div class="form">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <h4>Log in to Museum</h4>
                <div class="input-wrapper">
                    <label for="email">Silahkan Isi Semua Detail Email Di Bawah!</label>
                    <input type="text" name="email" id="email" placeholder="Email">
                    @if ($errors->has('email'))
                        <p class="error">* {{ $errors->first('email') }}</p>
                    @endif
                </div>
                <hr>
                <div class="input-wrapper">
                    <input type="password" name="password" id="pass" placeholder="Password">
                    <button class="toggle-password" type="button" aria-label="Tampilkan password" aria-controls="pass" aria-pressed="false" onclick="togglePasswordVisibility()">
                        <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path>
                            <circle cx="12" cy="12" r="2.7"></circle>
                        </svg>
                        <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m3 3 18 18"></path>
                            <path d="M10.6 6.2A10.7 10.7 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16.7 16.7 0 0 1-3.1 3.7"></path>
                            <path d="M6.2 6.3C3.8 7.9 2.5 12 2.5 12s3.4 6 9.5 6c1.2 0 2.3-.3 3.3-.7"></path>
                            <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"></path>
                        </svg>
                    </button>
                    @if ($errors->has('password'))
                        <p class="error">* {{ $errors->first('password') }}</p>
                    @endif
                </div>
                <hr>
                <div class="button">
                    <button type="submit" class="login" name="login">Login</button>
                    <button type="button" class="forgot">
                        <a href="/forgot">Lupa Password?</a>
                    </button>
                </div>
            </form>
            <div class="reg">
                <label for="register">Belum Punya Akun?</label>
                <button class="register">
                    <a href="/register">Buat akun</a>
                </button>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordField = document.getElementById('pass');
            const toggleButton = document.querySelector('.toggle-password');
            const showPassword = passwordField.type === 'password';

            passwordField.type = showPassword ? 'text' : 'password';
            toggleButton.setAttribute('aria-pressed', String(showPassword));
            toggleButton.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
            toggleButton.classList.toggle('is-visible', showPassword);
        }
    </script>
</body>
</html>
