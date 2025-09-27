<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url(session()->get('role_id') == 1 ? 'admin' : 'user') ?>">
        Master CI4
    </a>

    <!-- Toggle button untuk mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
            aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Konten Navbar -->
    <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ms-auto align-items-center">
            <?php if(session()->get('logged_in')): ?>
                <li class="nav-item d-flex align-items-center">
                    <!-- Profile Picture -->
                    <img src="<?= base_url('uploads/' . session()->get('profile_picture')) ?>" 
                         alt="Profile" class="rounded-circle me-2" width="35" height="35">
                    <!-- Role dan Nama -->
                    <span class="text-white me-3">
                        <?= ucfirst(session()->get('role_name')) ?>, <?= session()->get('username') ?>
                    </span>
                    <a href="<?= base_url('login/logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm">Login</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
