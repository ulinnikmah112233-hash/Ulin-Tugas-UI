<?php
include 'koneksi.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

$halaman_allowed = [
    'home',
    'tentang',
    'kontak',
    'show',
    'edit',
    'tambah_mahasiswa'
];

$titles = [
    'home'             => 'Home',
    'tentang'          => 'Tentang',
    'kontak'           => 'Kontak',
    'show'             => 'Detail Mahasiswa',
    'edit'             => 'Edit Mahasiswa',
    'tambah_mahasiswa' => 'Tambah Mahasiswa',
];

$is_valid_page = in_array($page, $halaman_allowed, true)
    && file_exists("pages/$page.php");

if (!$is_valid_page) {
    http_response_code(404);
}

$content_file = $is_valid_page
    ? "pages/$page.php"
    : "pages/404.php";

$page_title = $is_valid_page
    ? $titles[$page]
    : 'Halaman Tidak Ditemukan';

$body_class = 'bg-light min-vh-100 d-flex flex-column';

if ($page === 'tentang') {
    $body_class .= ' about-page';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>

    <link rel="stylesheet" href="pages/bootstrap-5.3.9-dist/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body class="<?= htmlspecialchars($body_class, ENT_QUOTES, 'UTF-8'); ?>">

    <header class="navbar bg-danger-subtle shadow-sm border-bottom border-danger-subtle py-3">
        <div class="container-fluid px-3 px-lg-4">

            <button class="btn btn-danger d-lg-none"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#menuNavigasi"
                    aria-controls="menuNavigasi"
                    aria-label="Buka menu navigasi">
                <span class="fs-4">☰</span>
            </button>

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
            <a href="index.php?page=home"
               class="navbar-brand fw-bold fs-2 text-danger-emphasis mb-0 ms-auto">
                Web Dasar ♡
            </a>

        </div>
    </header>

    <div class="offcanvas offcanvas-start bg-danger-subtle"
         tabindex="-1"
         id="menuNavigasi"
         aria-labelledby="judulMenu">
        <div class="offcanvas-header border-bottom border-danger-subtle">

            <h5 class="offcanvas-title fw-bold text-danger-emphasis"
                id="judulMenu">
                ♡ Menu Navigasi
            </h5>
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
    <main class="container-fluid px-3 px-lg-4 py-4 pb-5 flex-grow-1">

        <div class="bg-white rounded-4 shadow-sm border border-danger-subtle p-3 p-md-4 h-100">

            <?php include($content_file); ?>

        </div>

    </main>
    <footer class="bg-danger-subtle border-top border-danger-subtle text-center py-3 mt-auto">

        <p class="mb-0 text-danger-emphasis fw-semibold">
            ♡ <?= date('Y'); ?> Web Dasar - Universitas Islam Madura ♡
        </p>

    </footer>
    <script src="pages/bootstrap-5.3.9-dist/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
