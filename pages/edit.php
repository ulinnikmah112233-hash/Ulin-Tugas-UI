
<?php
/** @var mysqli $koneksi */

// Memastikan ID mahasiswa tersedia
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID mahasiswa tidak valid.</div>";
    return;
}

$id = (int) $_GET['id'];

// Mengambil data mahasiswa berdasarkan ID
$stmt = mysqli_prepare($koneksi, "
    SELECT id, nama, alamat, id_prodi
    FROM mahasiswa
    WHERE id = ?
");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$mahasiswa = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Memastikan data ditemukan
if (!$mahasiswa) {
    echo "<div class='alert alert-danger'>Data mahasiswa tidak ditemukan.</div>";
    return;
}

// Mengambil daftar program studi
$daftar_prodi = mysqli_query(
    $koneksi,
    "SELECT * FROM program_studi ORDER BY nama_prodi ASC"
);

// Memproses perubahan data
if (isset($_POST['update'])) {

    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $id_prodi = (int) $_POST['id_prodi'];

    if ($nama === '' || $alamat === '' || $id_prodi <= 0) {
        echo "<div class='alert alert-warning'>Semua kolom harus diisi.</div>";
    } else {

        $update = mysqli_prepare($koneksi, "
            UPDATE mahasiswa
            SET nama = ?, alamat = ?, id_prodi = ?
            WHERE id = ?
        ");

        mysqli_stmt_bind_param(
            $update,
            "ssii",
            $nama,
            $alamat,
            $id_prodi,
            $id
        );

        if (mysqli_stmt_execute($update)) {
            mysqli_stmt_close($update);

            echo "<script>
                alert('Data mahasiswa berhasil diperbarui!');
                window.location.href = 'index.php?page=home';
            </script>";
            exit;
        } else {
            echo "<div class='alert alert-danger'>Gagal memperbarui data.</div>";
        }

        mysqli_stmt_close($update);
    }
}
?>

<div class="card border-danger-subtle shadow-sm rounded-4">
    <div class="card-header bg-danger-subtle text-danger-emphasis py-3">
        <h3 class="fw-bold mb-0">♡ Edit Data Mahasiswa</h3>
    </div>

    <div class="card-body p-4">

        <form method="POST">

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Mahasiswa</label>
                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    value="<?= htmlspecialchars($mahasiswa['nama'], ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea
                    name="alamat"
                    class="form-control"
                    rows="3"
                    required
                ><?= htmlspecialchars($mahasiswa['alamat'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Program Studi</label>

                <select name="id_prodi" class="form-select" required>
                    <option value="">-- Pilih Program Studi --</option>

                    <?php while ($prodi = mysqli_fetch_assoc($daftar_prodi)) : ?>
                        <option
                            value="<?= (int) $prodi['id_prodi']; ?>"
                            <?= ((int) $mahasiswa['id_prodi'] === (int) $prodi['id_prodi']) ? 'selected' : ''; ?>
                        >
                            <?= htmlspecialchars($prodi['nama_prodi'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" name="update" class="btn btn-danger px-4">
                    Simpan Perubahan
                </button>

                <a href="index.php?page=home" class="btn btn-outline-secondary px-4">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
