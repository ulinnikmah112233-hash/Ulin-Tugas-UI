
<?php
/** @var mysqli $koneksi */
$title = "SELAMAT DATANG DI WEBSITE DASAR";
?>

<!-- BAGIAN SAMBUTAN -->
<section class="p-4 p-md-5 mb-4 bg-danger-subtle border border-danger-subtle rounded-4 shadow-sm text-center">

    <div class="py-3">
        <div class="fs-1 mb-3 text-danger">♡</div>

        <h1 class="text-danger-emphasis fw-bold display-6 mb-3">
            <?= $title; ?>
        </h1>

        <p class="text-danger-emphasis fs-5 mb-0">
    Program Studi Teknik Informatika
    <br>
    Universitas Islam Madura
</p>
    </div>

</section>

<!-- BAGIAN DATA MAHASISWA -->
<section aria-label="Data mahasiswa">

    <!-- JUDUL DAN TOMBOL TAMBAH -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">

        <h2 class="text-danger-emphasis fw-bold fs-3 mb-0">
            👥 Data Mahasiswa
        </h2>

        <a href="index.php?page=tambah_mahasiswa"
           class="btn btn-danger rounded-3 shadow-sm px-4 py-2 fw-semibold">
            + Tambah Mahasiswa
        </a>

    </div>

    
<!-- FORM PENCARIAN MAHASISWA -->
<form method="GET" action="index.php" class="mb-4">

    <input type="hidden" name="page" value="home">

    <div class="input-group">

        <input
            type="text"
            name="search"
            class="form-control border-danger-subtle"
            placeholder="Cari nama mahasiswa..."
            value="<?= htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
        >

        <button type="submit" class="btn btn-danger">
            🔍 Cari
        </button>

        <a href="index.php?page=home"
           class="btn btn-outline-secondary">
            Reset
        </a>

    </div>

</form>

    
<?php
// Mengambil kata pencarian
$search = trim($_GET['search'] ?? '');

// Mengambil data mahasiswa berdasarkan pencarian
$sql = "
    SELECT
        mahasiswa.id,
        mahasiswa.nama,
        mahasiswa.alamat,
        mahasiswa.id_prodi,
        program_studi.nama_prodi
    FROM mahasiswa
    LEFT JOIN program_studi
    ON mahasiswa.id_prodi = program_studi.id_prodi
    WHERE mahasiswa.nama LIKE ?
    ORDER BY mahasiswa.id ASC
";

$stmt = mysqli_prepare($koneksi, $sql);

// Memeriksa apakah query berhasil disiapkan
if (!$stmt) {
    die("Query database gagal: " . mysqli_error($koneksi));
}

// Menjalankan pencarian
$kata_pencarian = "%" . $search . "%";

mysqli_stmt_bind_param($stmt, "s", $kata_pencarian);
mysqli_stmt_execute($stmt);

$query = mysqli_stmt_get_result($stmt);
?>


    <!-- TABEL RESPONSIF -->
    <div class="table-responsive rounded-3 border border-danger-subtle">

        <table class="table table-hover table-bordered align-middle mb-0">

            <thead>
                <tr>
                    <th class="bg-danger-subtle text-danger-emphasis text-center py-3">
                        No
                    </th>

                    <th class="bg-danger-subtle text-danger-emphasis text-center py-3">
                        Nama Depan
                    </th>

                    <th class="bg-danger-subtle text-danger-emphasis text-center py-3">
                        Nama Belakang
                    </th>

                    <th class="bg-danger-subtle text-danger-emphasis text-center py-3">
                        Aksi
                    </th>
                </tr>
            </thead>

            <tbody>

                <?php
                $nomor = 1;
                ?>
                <?php if (mysqli_num_rows($query) === 0) : ?>
                    <tr>
                        <td colspan="4" class="text-center text-danger py-3">
                            Data mahasiswa tidak ditemukan.
                </td>
                    </tr>

                <?php endif; ?>

                <?php while ($row = mysqli_fetch_assoc($query)) {

                    $id = (int) $row['id'];

                    // lanjutkan kode nama depan dan nama belakang milik ulin

                    // Mengambil nama dari kolom nama
                    $nama_lengkap = trim($row['nama'] ?? '');

                    // Memisahkan nama depan dan nama belakang
                    $nama = preg_split(
                        '/\s+/',
                        $nama_lengkap,
                        2,
                        PREG_SPLIT_NO_EMPTY
                    );

                    $nama_depan = $nama[0] ?? '-';
                    $nama_belakang = $nama[1] ?? '';
                ?>

                    <tr>

                        <td class="text-center">
                            <?= $nomor++; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($nama_depan, ENT_QUOTES, 'UTF-8'); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($nama_belakang, ENT_QUOTES, 'UTF-8'); ?>
                        </td>

                        <td class="text-center">

                            <div class="d-flex flex-wrap justify-content-center gap-2">

                                <!-- TOMBOL SHOW -->
                                <a href="index.php?page=show&id=<?= $id; ?>"
                                   class="btn btn-danger btn-sm rounded-3 px-3">
                                    Show
                                </a>

                                <!-- TOMBOL EDIT -->
                                <a href="index.php?page=edit&id=<?= $id; ?>"
                                   class="btn btn-outline-danger btn-sm rounded-3 px-3">
                                    Edit
                                </a>

                                <!-- TOMBOL HAPUS -->
                                <a href="/Ulin-Tugas-UI/pages/hapus.php?id=<?= $id; ?>"
                                     class="btn btn-secondary btn-sm rounded-3 px-3">
                                     Hapus
                                </a>

                            </div>

                        </td>

                    </tr>

                <?php
                }
                ?>

            </tbody>

        </table>

    </div>

</section>

