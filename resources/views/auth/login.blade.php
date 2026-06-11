<!DOCTYPE html>
<html>
<head>
    <title>Login Barokah Bimbel</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f4f6fb;
        }

        .card {
            border-radius: 15px;
            border: none;
        }

        .logo {
            width: 80px;
            margin-bottom: 10px;
            filter: drop-shadow(0 3px 6px rgba(0,0,0,0.2));
        }

        .title {
            font-weight: bold;
            color: #333;
        }

        .btn-primary {
            border-radius: 10px;
            padding: 10px;
            font-weight: 500;
        }

        .btn-primary:hover {
            transform: scale(1.02);
            transition: 0.2s;
        }

        .input-group-text {
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container mt-5" style="max-width:400px">
    <div class="card p-4 shadow">

        <!-- LOGO + TITLE -->
        <div class="text-center mb-3">
            <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">
            <h4 class="title">Barokah Bimbel</h4>
        </div>

        <!-- ERROR MESSAGE -->
        @error('username')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        @error('password')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        <!-- FORM LOGIN -->
        <form method="POST" action="{{ route('login.proses') }}">
            @csrf

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control"
                       value="{{ old('username') }}" required>
            </div>

            <div class="mb-3">
                <label>Password</label>

                <div class="input-group">
                    <input type="password" name="password" id="password"
                           class="form-control" required>

                    <span class="input-group-text" onclick="togglePassword()">
                        <i id="eyeIcon" class="bi bi-eye"></i>
                    </span>
                </div>
            </div>

            <button class="btn btn-primary w-100">Login</button>
        </form>

    </div>
</div>

<!-- SCRIPT SHOW/HIDE PASSWORD -->
<script>
function togglePassword() {
    const password = document.getElementById("password");
    const icon = document.getElementById("eyeIcon");

    if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        password.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}
</script>

</body>
</html>