<?php
session_start();
?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - Toko Ali</title>

<!-- Bootstrap CSS -->
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<!-- Bootstrap Icons -->
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>

<style>

    * {
        box-sizing: border-box;
    }

    body {
        min-height: 100vh;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;

        background:
            linear-gradient(
                135deg,
                #0d6efd 0%,
                #6610f2 50%,
                #6f42c1 100%
            );

        font-family: Arial, sans-serif;
    }

    /* Background dekorasi */

    body::before {
        content: "";
        position: fixed;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        top: -100px;
        left: -100px;
    }

    body::after {
        content: "";
        position: fixed;
        width: 350px;
        height: 350px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        bottom: -150px;
        right: -100px;
    }

    /* Login Box */

    .login-box {
        width: 100%;
        max-width: 420px;
        padding: 20px;
        position: relative;
        z-index: 2;
    }

    /* Card */

    .login-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;

        background: rgba(255, 255, 255, 0.97);

        box-shadow:
            0 20px 50px rgba(0, 0, 0, 0.25);
    }

    .card-body {
        padding: 40px;
    }

    /* Logo */

    .logo {
        width: 75px;
        height: 75px;

        margin: 0 auto 15px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: linear-gradient(
            135deg,
            #0d6efd,
            #6610f2
        );

        color: white;

        font-size: 35px;

        box-shadow:
            0 8px 20px rgba(13, 110, 253, 0.3);
    }

    /* Judul */

    .login-title {
        text-align: center;
        font-size: 26px;
        font-weight: bold;
        color: #212529;
        margin-bottom: 5px;
    }

    .login-subtitle {
        text-align: center;
        color: #6c757d;
        margin-bottom: 30px;
    }

    /* Input */

    .input-group {
        margin-bottom: 20px;
    }

    .input-group-text {
        background: #f8f9fa;
        border-left: none;
        color: #6c757d;
    }

    .form-control {
        height: 50px;
        border-right: none;
        box-shadow: none !important;
    }

    .form-control:focus {
        border-color: #0d6efd;
    }

    .form-control:focus + .input-group-text {
        border-color: #0d6efd;
        color: #0d6efd;
    }

    /* Button */

    .btn-login {
        height: 50px;

        border: none;
        border-radius: 10px;

        font-size: 16px;
        font-weight: bold;

        background: linear-gradient(
            135deg,
            #0d6efd,
            #6610f2
        );

        transition: all 0.3s ease;
    }

    .btn-login:hover {
        transform: translateY(-2px);

        box-shadow:
            0 8px 20px rgba(13, 110, 253, 0.35);
    }

    /* Alert */

    .alert {
        border-radius: 10px;
        font-size: 14px;
    }

    /* Footer */

    .login-footer {
        text-align: center;
        margin-top: 25px;
        color: #6c757d;
        font-size: 13px;
    }

</style>

</head>

<body>

<div class="login-box">

<div class="card login-card">

    <div class="card-body">

        <!-- LOGO -->
        <div class="logo">

            <i class="bi bi-book"></i>

        </div>


        <!-- TITLE -->

        <h2 class="login-title">
            Perpustakaan
        </h2>

        <p class="login-subtitle">
            Silakan login untuk melanjutkan
        </p>


        <!-- ERROR LOGIN -->

        <?php if (!empty($error)): ?>

            <div
                class="alert alert-danger d-flex align-items-center"
                role="alert"
            >

                <i class="bi bi-exclamation-triangle-fill me-2"></i>

                <div>
                    <?php echo htmlspecialchars($error); ?>
                </div>

            </div>

        <?php endif; ?>


        <!-- FORM LOGIN -->


<form id="loginForm">

    <!-- USERNAME -->

    <div class="input-group">

        <input
            type="text"
            name="username"
            id="username"
            class="form-control"
            placeholder="Masukkan Username"
            required
            autofocus
        >

        <span class="input-group-text">

            <i class="bi bi-person-fill"></i>

        </span>

    </div>


    <!-- PASSWORD -->

    <div class="input-group">

        <input
            type="password"
            name="password"
            id="password"
            class="form-control"
            placeholder="Masukkan Password"
            required
        >

        <span
            class="input-group-text"
            style="cursor: pointer;"
            onclick="togglePassword()"
        >

            <i
                class="bi bi-eye-fill"
                id="toggleIcon"
            ></i>

        </span>

    </div>


    <!-- PESAN ERROR AJAX -->

    <div
        id="loginAlert"
        class="alert alert-danger d-none"
        role="alert"
    >
    </div>


    <!-- LOGIN BUTTON -->

    <button
        type="submit"
        id="btnLogin"
        class="btn btn-primary btn-login w-100"
    >

        <i class="bi bi-box-arrow-in-right me-2"></i>

        <span id="btnLoginText">
            Sign In
        </span>

    </button>

</form>





    </div>

</div>

</div>

<!-- Bootstrap JS -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Login JS -->
<script src="src/js/login.js"></script>

<!-- Show / Hide Password -->

<script>

function togglePassword() {

    const password = document.getElementById('password');

    const icon = document.getElementById('toggleIcon');

    if (password.type === 'password') {

        password.type = 'text';

        icon.classList.remove('bi-eye-fill');

        icon.classList.add('bi-eye-slash-fill');

    } else {

        password.type = 'password';

        icon.classList.remove('bi-eye-slash-fill');

        icon.classList.add('bi-eye-fill');

    }

}

</script>

</body>

</html>
