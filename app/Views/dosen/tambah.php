<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6">
            <h2>Form Tambah Data Dosen</h2>
            
            <form action="/dosen/simpan" method="post">
                <?= csrf_field(); ?>

                <div class="mb-3">
                    <label for="ktp_dosen" class="form-label">KTP Dosen</label>
                    <input type="text" class="form-control" id="ktp_dosen" name="ktp_dosen" value="<?= old('ktp_dosen'); ?>">
                </div>

                <div class="mb-3">
                    <label for="nama_dosen" class="form-label">Nama Dosen</label>
                    <input type="text" class="form-control" id="nama_dosen" name="nama_dosen" value="<?= old('nama_dosen'); ?>">
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" class="form-control" id="alamat" name="alamat" value="<?= old('alamat'); ?>">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" class="form-control" id="email" name="email" value="<?= old('email'); ?>">
                </div>

                <div class="mb-3">
                    <label for="no_telepon" class="form-label">No. Telepon</label>
                    <input type="number" class="form-control" id="no_telepon" name="no_telepon" value="<?= old('no_telepon'); ?>">
                </div>

                <div class="mb-3">
                    <label for="bidang_mengajar" class="form-label">Bidang Mengajar</label>
                    <input type="text" class="form-control" id="bidang_mengajar" name="bidang_mengajar" value="<?= old('bidang_mengajar'); ?>">
                </div>
                
                <div class="mb-3">
                    <label for="jadwal_tugas" class="form-label">Jadwal Tugas</label>
                    <input type="text" class="form-control" id="jadwal_tugas" name="jadwal_tugas" value="<?= old('jadwal_tugas'); ?>">
                </div>

                <button type="submit" class="btn btn-primary">Tambah</button>
                <a href="/dosen" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
