<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    // Tabel yang digunakan
    protected $table = 'universitas';
    protected $primaryKey = 'ktp_dosen';

    protected $allowedFields = [
        'ktp_dosen',
        'nama_dosen',
        'alamat',
        'email',
        'no_telepon',
        'bidang_mengajar',
        'jadwal_tugas'
    ];

    // ============================
    // Ambil semua data dosen atau berdasarkan ID
    // ============================
    public function getDosen($id = false)
    {
        if ($id === false) {
            return $this->findAll();
        }

        return $this->where(['ktp_dosen' => $id])->first();
    }

    // ============================
    // Fungsi pencarian dengan dukungan pagination
    // ============================
    public function search($keyword = null)
    {
        if ($keyword === null || $keyword === '') {
            // Jika tidak ada keyword, kembalikan model langsung
            return $this;
        }

        // Jika ada keyword, filter data
        return $this->like('nama_dosen', $keyword)
                    ->orLike('ktp_dosen', $keyword)
                    ->orLike('alamat', $keyword)
                    ->orLike('email', $keyword)
                    ->orLike('no_telepon', $keyword)
                    ->orLike('bidang_mengajar', $keyword)
                    ->orLike('jadwal_tugas', $keyword);
    }
}
