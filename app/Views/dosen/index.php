<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <h2>Daftar Dosen</h2>

    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Masukkan kata kunci..." aria-label="search">
        <button class="btn btn-outline-secondary" type="button">Cari</button>
    </div>

    <a href="/dosen/tambah" class="btn btn-primary mb-3">Tambah Dosen</a>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('pesan'); ?></div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>KTP Dosen</th>
                <th>Nama Dosen</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>No. Telepon</th>
                <th>Bidang Mengajar</th>
                <th>Jadwal Tugas</th>
                <th>Opsi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($dosen)) : ?>
                <tr>
                    <td colspan="9" class="text-center">Belum ada data dosen.</td>
                </tr>
            <?php else : ?>
                <?php $i = 1; foreach ($dosen as $a) : ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= esc($a['ktp_dosen']); ?></td>
                        <td><?= esc($a['nama_dosen']); ?></td>
                        <td><?= esc($a['alamat']); ?></td>
                        <td><?= esc($a['email']); ?></td>
                        <td><?= esc($a['no_telepon']); ?></td>
                        <td><?= esc($a['bidang_mengajar']); ?></td>
                        <td><?= esc($a['jadwal_tugas']); ?></td>
                        <td>
                            <a href="/dosen/<?= $a['ktp_dosen']; ?>" class="btn btn-success btn-sm">Detail</a>
                            <a href="/dosen/edit/<?= $a['ktp_dosen']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="/dosen/delete/<?= $a['ktp_dosen']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection(); ?>
