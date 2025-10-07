<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <h2 class="mb-4">Daftar Dosen</h2>

    <!-- 🔍 Pencarian dengan Bootstrap Input Group -->
    <form action="<?= base_url('/dosen'); ?>" method="get">
        <div class="input-group mb-3">
            <input 
                type="text" 
                name="keyword" 
                value="<?= esc($keyword); ?>" 
                class="form-control" 
                placeholder="Masukkan kata kunci (nama, email, bidang, alamat...)"
                aria-label="search"
            >
            <button class="btn btn-outline-secondary" type="submit">Cari</button>
            <?php if ($keyword) : ?>
                <a href="<?= base_url('/dosen'); ?>" class="btn btn-outline-danger">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Tombol Tambah Data -->
    <a href="/dosen/tambah" class="btn btn-primary mb-3">+ Tambah Dosen</a>

    <!-- Notifikasi -->
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('pesan'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Tabel Data -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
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
                        <td colspan="9" class="text-center text-muted py-3">
                            Tidak ada data dosen ditemukan.
                        </td>
                    </tr>
                <?php else : ?>
                    <?php 
                    $no = 1 + ($pager->getCurrentPage('dosen') - 1) * 5; 
                    foreach ($dosen as $a) : 
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= esc($a['ktp_dosen']); ?></td>
                            <td><?= esc($a['nama_dosen']); ?></td>
                            <td><?= esc($a['alamat']); ?></td>
                            <td><?= esc($a['email']); ?></td>
                            <td><?= esc($a['no_telepon']); ?></td>
                            <td><?= esc($a['bidang_mengajar']); ?></td>
                            <td><?= esc($a['jadwal_tugas']); ?></td>
                            <td class="text-center">
                                <a href="/dosen/<?= $a['ktp_dosen']; ?>" class="btn btn-success btn-sm">Detail</a>
                                <a href="/dosen/edit/<?= $a['ktp_dosen']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="/dosen/delete/<?= $a['ktp_dosen']; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
        <?= $pager->links('dosen', 'page_dosen'); ?>
    </div>
</div>

<?= $this->endSection(); ?>
