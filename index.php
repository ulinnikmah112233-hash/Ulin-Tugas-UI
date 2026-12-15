<?php
include 'koneksi.php';

// pengecekan halaman yang diminta
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// daftar halaman yang diizinkan
$halaman_allowed = ['home', 'tentang', 'kontak', 'show', 'edit', 'tambah_mahasiswa'];

// Judul setiap halaman
$titles = [
    'home'    => 'Home',
    'tentang' => 'Tentang',
    'kontak'  => 'Kontak',
    'show'    => 'Detail Mahasiswa',
    'edit'    => 'Edit Mahasiswa',
    'tambah_mahasiswa'  => 'Tambah Maasiswa',
];

// Periksa halaman
$is_valid_page = in_array($page, $halaman_allowed, true)
    && file_exists("pages/$page.php");

// Tentukan file konten
if (!$is_valid_page) {
    http_response_code(404);
}

$content_file = $is_valid_page
    ? "pages/$page.php"
    : "pages/404.php";

// Tentukan judul halaman
$page_title = $is_valid_page
    ? $titles[$page]
    : 'Halaman Tidak Ditemukan';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>

    <!-- Bootstrap CSS -->
    <link href="pages/bootstrap-5.3.9-dist/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light min-vh-100 d-flex flex-column">

    <!-- HEADER / NAVBAR -->
    <header class="navbar bg-danger-subtle shadow-sm border-bottom border-danger-subtle py-3">
        <div class="container-fluid px-3 px-lg-4">

            <!-- TOMBOL HAMBURGER UNTUK HP -->
            <button class="btn btn-danger d-lg-none"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#menuNavigasi"
                    aria-controls="menuNavigasi"
                    aria-label="Buka menu navigasi">
                <span class="fs-4">☰</span>
            </button>

            <!-- NAVIGASI UNTUK LAPTOP -->
            <nav class="d-none d-lg-flex align-items-center gap-2 me-auto">
                <a href="index.php?page=home"
                   class="btn btn-danger rounded-3 px-4">
                    ♥ Home
                </a>

                <a href="index.php?page=tentang"
                   class="btn btn-light text-danger-emphasis rounded-3 px-4">
                    👤 Tentang
                </a>

                <a href="index.php?page=kontak"
                   class="btn btn-light text-danger-emphasis rounded-3 px-4">
                    ✉ Kontak
                </a>
            </nav>

            <!-- NAMA WEBSITE DI SEBELAH KANAN -->
            <a href="index.php?page=home"
               class="navbar-brand fw-bold fs-2 text-danger-emphasis mb-0 ms-auto">
                Web Dasar ♡
            </a>

        </div>
    </header>

    <!-- MENU HAMBURGER UNTUK HP -->
    <div class="offcanvas offcanvas-start bg-danger-subtle"
         tabindex="-1"
         id="menuNavigasi"
         aria-labelledby="judulMenu">

        <div class="offcanvas-header border-bottom border-danger-subtle">
            <h5 class="offcanvas-title fw-bold text-danger-emphasis"
                id="judulMenu">
                ♡ Menu Navigasi
            </h5>

            <!-- TOMBOL X -->
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="offcanvas"
                    aria-label="Tutup menu">
            </button>
        </div>

        <div class="offcanvas-body">
            <nav class="nav flex-column gap-3">

                <a href="index.php?page=home"
                   class="nav-link bg-danger text-white rounded-3 fw-semibold">
                    ♥ Home
                </a>

                <a href="index.php?page=tentang"
                   class="nav-link bg-white text-danger-emphasis rounded-3 fw-semibold">
                    👤 Tentang
                </a>

                <a href="index.php?page=kontak"
                   class="nav-link bg-white text-danger-emphasis rounded-3 fw-semibold">
                    ✉ Kontak
                </a>

            </nav>
        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <main class="container-fluid px-3 px-lg-4 py-4 pb-5 flex-grow-1">

        <div class="bg-white rounded-4 shadow-sm border border-danger-subtle p-3 p-md-4 h-100">

            <?php include($content_file); ?>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-danger-subtle border-top border-danger-subtle text-center py-3 mt-auto">
        <p class="mb-0 text-danger-emphasis fw-semibold">
            ♡ <?= date('Y'); ?> Web Dasar - Universitas Islam Madura ♡
        </p>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="pages/bootstrap-5.3.9-dist/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
