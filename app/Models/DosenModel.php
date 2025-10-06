<?php
namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    // Nama tabel di database
    protected $table = 'universitas';
    protected $primaryKey = 'ktp_dosen';

    // Kolom yang boleh diisi
    protected $allowedFields = [
        'ktp_dosen',
        'nama_dosen',
        'alamat',
        'email',
        'no_telepon',
        'bidang_mengajar',
        'jadwal_tugas'
    ];

    // Ambil semua data atau satu dosen berdasarkan ID
    public function getDosen($id = false)
    {
        if ($id === false) {
            return $this->findAll();
        }
        return $this->where(['ktp_dosen' => $id])->first();
    }

    // Pencarian data dosen
    public function cariDosen($keyword)
    {
        return $this->table($this->table)
            ->like('nama_dosen', $keyword)
            ->orLike('alamat', $keyword)
            ->orLike('email', $keyword)
            ->get()
            ->getResultArray();
    }
}
