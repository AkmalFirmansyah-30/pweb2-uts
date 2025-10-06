<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <h3>Detail Dosen</h3>
    <div class="card" style="max-width: 540px;">
        <div class="card-body">
            <h5 class="card-title"><?= esc($dosen['nama_dosen']); ?></h5>
            <p><b>Alamat:</b> <?= esc($dosen['alamat']); ?></p>
            <p><b>Email:</b> <?= esc($dosen['email']); ?></p>
            <p><b>No. Telepon:</b> <?= esc($dosen['no_telepon']); ?></p>
            <p><b>Bidang Mengajar:</b> <?= esc($dosen['bidang_mengajar']); ?></p>
            <p><b>Jadwal Tugas:</b> <?= esc($dosen['jadwal_tugas']); ?></p>

            <a href="/dosen/edit/<?= $dosen['ktp_dosen']; ?>" class="btn btn-warning">Ubah</a>
            <a href="/dosen/delete/<?= $dosen['ktp_dosen']; ?>" class="btn btn-danger"
               onclick="return confirm('Yakin hapus dosen ini?');">Hapus</a>
            <br><br>
            <a href="/dosen" class="btn btn-secondary">Kembali ke Daftar Dosen</a>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
