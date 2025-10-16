<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Job Applicant App' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm"> 
  <div class="container">
    <a class="navbar-brand fw-bold" href="/applicants">RECRUITMENT-APP</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link<?= uri_string() == 'applicants' ? ' active' : '' ?>" href="/applicants">Pelamar</a>
        </li>

        <?php if(session()->get('role') == 'administrator'): ?>
        <li class="nav-item">
            <a class="nav-link<?= uri_string() == 'users' ? ' active' : '' ?>" href="/users">Kelola Users</a>
        </li>
        <?php endif; ?>

        <li class="nav-item">
            <a class="nav-link text-danger" href="/auth/logout">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- KONTEN UTAMA -->
<div class="container mt-4">
