<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Master CI4</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: url('<?= base_url('images/main.jpg') ?>') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            background-color: rgba(255, 255, 255, 0.9);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #6c63ff;
        }

        .btn-login {
            background-color: #6c63ff;
            color: white;
        }
        .btn-login:hover {
            background-color: #5751d9;
        }

        .login-icon {
            font-size: 3rem;
            color: #6c63ff;
        }
    </style>
</head>
<body>

<div class="card text-center">
    <div class="mb-4">
        <i class="bi bi-person-circle login-icon"></i>
        <h3 class="mt-2">Login Master CI4</h3>
    </div>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('login/auth') ?>" method="post">
        <div class="mb-3 text-start">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" class="form-control" id="username" placeholder="Masukkan username" required>
        </div>
        <div class="mb-3 text-start">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-login w-100">Login</button>
    </form>

    <p class="text-muted mt-3">&copy; <?= date('Y') ?> Master CI4</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
