<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #2d3e8b, #4e73df);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            display: flex;
            width: 850px;
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .login-left {
            background: #2d3e8b;
            color: white;
            width: 45%;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-left h2 {
            font-weight: 600;
        }

        .login-left p {
            font-size: 14px;
            opacity: 0.9;
        }

        .login-right {
            width: 55%;
            padding: 40px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
        }

        .btn-login {
            background: #2d3e8b;
            border: none;
            border-radius: 10px;
            padding: 10px;
            font-weight: 500;
        }

        .btn-login:hover {
            background: #1f2c6b;
        }

        .logo {
            width: 140px;
            margin-bottom: 20px;
        }

        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="login-container">

    <!-- LEFT SIDE -->
    <div class="login-left">
        <h2>Welcome Back</h2>
        <p>Silakan login untuk melanjutkan ke dashboard sistem Anda.</p>
    </div>

    <!-- RIGHT SIDE -->
    <div class="login-right">

        <div class="text-center mb-4">
            <img src="https://www.biznetnetworks.com/assets/img/logo-biznet.png" class="logo">
            {{-- <h4 class="fw-semibold">Login Account</h4> --}}
        </div>

        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" required class="form-control" placeholder="Masukkan email">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" required class="form-control" placeholder="Masukkan password">
            </div>

            <div class="d-flex justify-content-between mb-3">
                <div>
                    <input type="checkbox"> <small>Remember me</small>
                </div>
                <a href="#" style="font-size: 13px;">Lupa password?</a>
            </div>

            <button class="btn btn-login w-100 text-white">
                Login
            </button>
        </form>

    </div>
</div>

<script>
    setTimeout(() => {
        let alert = document.querySelector('.alert');
        if(alert){
            alert.style.display = 'none';
        }
    }, 3000);
</script>

</body>
</html>
