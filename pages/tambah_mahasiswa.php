
<?php
/** @var mysqli $koneksi */

$pesan = "";
$jenis_pesan = "";

if (isset($_POST['simpan'])) {

    // Mengambil data dari formulir
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $id_prodi = filter_var(
        $_POST['id_prodi'] ?? '',
        FILTER_VALIDATE_INT
    );

    // Memeriksa kelengkapan dan validitas data
if ($nama === '') {

    $pesan = "Nama mahasiswa wajib diisi.";
    $jenis_pesan = "danger";

} elseif (strlen($nama) < 3) {

    $pesan = "Nama mahasiswa minimal 3 karakter.";
    $jenis_pesan = "danger";

} elseif (strlen($nama) > 100) {

    $pesan = "Nama mahasiswa maksimal 100 karakter.";
    $jenis_pesan = "danger";

} elseif ($alamat === '') {

    $pesan = "Alamat mahasiswa wajib diisi.";
    $jenis_pesan = "danger";

} elseif ($id_prodi === false || $id_prodi === null || $id_prodi <= 0) {

    $pesan = "Silakan pilih program studi terlebih dahulu.";
    $jenis_pesan = "danger";

} else {

        // Menyimpan data ke tabel mahasiswa
        $query = "INSERT INTO mahasiswa (nama, alamat, id_prodi)
                  VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $query);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssi",
                $nama,
                $alamat,
                $id_prodi
            );

            if (mysqli_stmt_execute($stmt)) {
                $pesan = "Data mahasiswa berhasil ditambahkan.";
                $jenis_pesan = "success";
            } else {
                $pesan = "Gagal menambahkan data mahasiswa.";
                $jenis_pesan = "danger";
            }

            mysqli_stmt_close($stmt);

        } else {
            $pesan = "Query gagal disiapkan.";
            $jenis_pesan = "danger";
        }
    }
}

// Mengambil daftar program studi untuk pilihan dropdown
$query_prodi = mysqli_query(
    $koneksi,
    "SELECT * FROM program_studi ORDER BY nama_prodi ASC"
);

if (!$query_prodi) {
    die("Gagal mengambil program studi: " . mysqli_error($koneksi));
}
?>

<!-- FORM TAMBAH MAHASISWA -->
<section class="container py-4">

    <div class="row justify-content-center">

        <div class="col-md-8 col-lg-7">

            <div class="card border-danger-subtle shadow-sm rounded-4 overflow-hidden">

                <!-- JUDUL FORM -->
                <div class="card-header bg-danger-subtle text-danger-emphasis text-center py-3">
                    <h4 class="fw-bold mb-0">
                        ♡ Tambah Mahasiswa
                    </h4>
                </div>

                <div class="card-body p-4">

                    <p class="text-secondary text-center mb-4">
                        Silakan isi data mahasiswa dengan benar.
                    </p>

                    <!-- PESAN BERHASIL ATAU GAGAL -->
                    <?php if ($pesan !== '') { ?>
                        <div class="alert alert-<?= $jenis_pesan; ?> rounded-3">
                            <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <!-- INPUT NAMA -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-danger-emphasis">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="nama"
                                id="nama"
                                class="form-control rounded-3"
                                placeholder="Masukkan nama mahasiswa"
                                value="<?= htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                minlength="3"
                                maxlength="100"
                                required>

                            <div class="form-text text-secondary">
                                Nama harus terdiri dari 3–100 karakter.
                                <span id="jumlahKarakter">0/100 karakter</span>
                            </div>

                        </div>

                        <!-- INPUT ALAMAT -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-danger-emphasis">
                                Alamat
                            </label>

                            <textarea
                                name="alamat"
                                class="form-control rounded-3"
                                rows="3"
                                placeholder="Masukkan alamat mahasiswa"
                                required><?= htmlspecialchars($_POST['alamat'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>

                        <!-- PILIH PROGRAM STUDI -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-danger-emphasis">
                                Program Studi
                            </label>

                            <select
                                name="id_prodi"
                                class="form-select rounded-3"
                                required>

                                <option value="">-- Pilih Program Studi --</option>

                                <?php while ($prodi = mysqli_fetch_assoc($query_prodi)) { ?>

                                    <option
                                        value="<?= (int) $prodi['id_prodi']; ?>"
                                        <?= (string)($_POST['id_prodi'] ?? '') === (string)$prodi['id_prodi'] ? 'selected' : ''; ?>>

                                        <?= htmlspecialchars($prodi['nama_prodi'], ENT_QUOTES, 'UTF-8'); ?>

                                    </option>

                                <?php } ?>

                            </select>
                        </div>

                        <!-- TOMBOL SIMPAN DAN KEMBALI -->
                        <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">

                            <a href="index.php?page=home"
                               class="btn btn-outline-danger rounded-3 px-4">
                                ← Kembali
                            </a>

                            <button
                                type="submit"
                                name="simpan"
                                class="btn btn-danger rounded-3 px-4 shadow-sm">
                                + Simpan Mahasiswa
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

<script>
    const inputNama = document.getElementById('nama');
    const jumlahKarakter = document.getElementById('jumlahKarakter');

    function hitungKarakter() {
        jumlahKarakter.textContent =
            inputNama.value.length + '/100 karakter';
    }

    inputNama.addEventListener('input', hitungKarakter);

    hitungKarakter();
</script>
