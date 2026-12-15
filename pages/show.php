
<?php
/** @var mysqli $koneksi */

// Mengambil ID mahasiswa dari URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    echo "ID mahasiswa tidak valid.";
    return;
}

// Mengambil data mahasiswa beserta program studinya
$query = "SELECT
            mahasiswa.id,
            mahasiswa.nama,
            mahasiswa.alamat,
            program_studi.nama_prodi
          FROM mahasiswa
          LEFT JOIN program_studi
            ON mahasiswa.id_prodi = program_studi.id_prodi
          WHERE mahasiswa.id = ?";

$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    die("Query gagal disiapkan: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (!mysqli_stmt_execute($stmt)) {
    die("Query gagal dijalankan: " . mysqli_stmt_error($stmt));
}

$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("Gagal mengambil hasil query.");
}

$mahasiswa = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$mahasiswa) {
    echo "Data mahasiswa tidak ditemukan.";
    return;
}
?>

<!-- BAGIAN DETAIL MAHASISWA -->
<section class="container py-4">

    <div class="row justify-content-center">

        <div class="col-md-8 col-lg-7">

            <div class="card border-danger-subtle shadow-sm rounded-4 overflow-hidden">

                <!-- JUDUL KARTU -->
                <div class="card-header bg-danger-subtle text-danger-emphasis text-center py-3">
                    <h4 class="fw-bold mb-0">
                        ♡ Detail Mahasiswa
                    </h4>
                </div>

                <!-- ISI DETAIL -->
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <div class="bg-danger-subtle text-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                             style="width: 75px; height: 75px; font-size: 35px;">
                            ♡
                        </div>

                        <h5 class="text-danger-emphasis fw-bold mt-3 mb-0">
                            <?= htmlspecialchars($mahasiswa['nama'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>
                        </h5>

                        <small class="text-secondary">
                            Informasi Data Mahasiswa
                        </small>
                    </div>

                    <div class="list-group">

                        <!-- ID MAHASISWA -->
                        <div class="list-group-item d-flex flex-column flex-sm-row justify-content-between gap-1 py-3">
                            <span class="text-secondary fw-semibold">ID Mahasiswa</span>
                            <span class="fw-semibold text-dark">
                                <?= htmlspecialchars((string) $mahasiswa['id'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </div>

                        <!-- NAMA -->
                        <div class="list-group-item d-flex flex-column flex-sm-row justify-content-between gap-1 py-3">
                            <span class="text-secondary fw-semibold">Nama Lengkap</span>
                            <span class="fw-semibold text-dark">
                                <?= htmlspecialchars($mahasiswa['nama'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </div>

                        <!-- PROGRAM STUDI -->
                        <div class="list-group-item d-flex flex-column flex-sm-row justify-content-between gap-1 py-3">
                            <span class="text-secondary fw-semibold">Program Studi</span>
                            <span class="fw-semibold text-dark">
                                <?= htmlspecialchars($mahasiswa['nama_prodi'] ?? 'Belum ada program studi', ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </div>

                        <!-- ALAMAT -->
                        <div class="list-group-item d-flex flex-column flex-sm-row justify-content-between gap-1 py-3">
                            <span class="text-secondary fw-semibold">Alamat</span>
                            <span class="fw-semibold text-dark">
                                <?= htmlspecialchars($mahasiswa['alamat'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </div>

                    </div>

                    <!-- TOMBOL KEMBALI -->
                    <div class="text-center mt-4">
                        <a href="index.php?page=home"
                           class="btn btn-danger rounded-3 px-4 py-2 shadow-sm">
                            ← Kembali
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
