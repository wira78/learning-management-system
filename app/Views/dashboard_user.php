<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f9ff;
        }

        /* Warna utama */
        :root {
            --blue-main: #0d6efd;
            --yellow-main: #ffc107;
            --white-main: #ffffff;
        }

        /* Navbar */
        .navbar-garam {
            background-color: var(--blue-main);
        }

        .navbar-garam .navbar-brand,
        .navbar-garam .navbar-text {
            color: #fff;
            font-weight: 600;
        }

        /* Card */
        .card {
            border: none;
            border-radius: 12px;
        }

        .card-title {
            font-weight: 600;
            color: var(--blue-main);
        }

        .card-placeholder {
            font-size: 14px;
            color: #6c757d;
        }

        .card-icon {
            font-size: 28px;
            color: var(--yellow-main);
        }

        /* Footer */
        footer {
            color: #6c757d;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-garam shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand">LMS PT Garam</span>

        <div class="d-flex align-items-center">
            <span class="navbar-text me-3">
                <?= session('nama') ?? 'User'; ?>
            </span>
            <a href="/logout" class="btn btn-warning btn-sm fw-semibold">Logout</a>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">

    <!-- Welcome -->
    <div class="mb-4">
        <h4 class="fw-bold text-primary">Dashboard User</h4>
        <p class="text-muted">Selamat datang di sistem pembelajaran PT Garam.</p>
    </div>

    <!-- Cards -->
    <div class="row g-4">

        <!-- Materi -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="card-icon mb-2">📘</div>
                    <h6 class="card-title">Materi Saya</h6>
                    <p class="card-placeholder">
                        Daftar materi yang Anda ikuti akan ditampilkan di sini.
                    </p>
                </div>
            </div>
        </div>

        <!-- Learning Hours -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="card-icon mb-2">⏱</div>
                    <h6 class="card-title">Learning Hours</h6>
                    <p class="card-placeholder">
                        Total jam belajar Anda akan ditampilkan di sini.
                    </p>
                </div>
            </div>
        </div>

        <!-- Pretest -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="card-icon mb-2">📝</div>
                    <h6 class="card-title">Pretest</h6>
                    <p class="card-placeholder">
                        Status pretest akan ditampilkan di sini.
                    </p>
                </div>
            </div>
        </div>

        <!-- Posttest -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="card-icon mb-2">📊</div>
                    <h6 class="card-title">Posttest</h6>
                    <p class="card-placeholder">
                        Status posttest akan ditampilkan di sini.
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Footer -->
<footer class="text-center mt-5 mb-3">
    &copy; <?= date('Y'); ?> LMS PT Garam
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
