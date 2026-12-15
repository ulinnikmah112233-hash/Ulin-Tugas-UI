<a href="index.php?page=tambah_mahasiswa" class="btn btn-primary mb-3">
    Tambah Mahasiswa
</a>

<h2>Data Mahasiswa</h2>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Program studi</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($data as $mahasiswa) { ?>
        <tr>
            <td><?= htmlspecialchars($mahasiswa['id']) ?></td>
            <td><?= htmlspecialchars($mahasiswa['nama']) ?></td>
            <td><?= htmlspecialchars($mahasiswa['alamat']) ?></td>
            <td><?= htmlspecialchars($mahasiswa['nama_prodi'] ?? 'Belum ada prodi') ?></td>

            <td>
                <a href="index.php?page=edit_mahasiswa&id=<?= $mahasiswa['id'] ?>"
                   class="btn btn-warning btn-sm">Edit</a>

                <a href="index.php?page=hapus_mahasiswa&id=<?= $mahasiswa['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                <a href="index.php?page=show_mahasiswa&id=<?= $mahasiswa['id'] ?>"
                    class="btn btn-info btn-sm">
                    show              
                  </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>