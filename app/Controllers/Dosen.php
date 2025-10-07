<?php

namespace App\Controllers;

use App\Models\DosenModel;
use CodeIgniter\Controller;

class Dosen extends BaseController
{
    protected $dosenModel;

    public function __construct()
    {
        $this->dosenModel = new DosenModel();
    }

    // =======================================================
    // Halaman utama daftar dosen + pencarian + pagination
    // =======================================================
    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $perPage = 5;

        // Gunakan query builder model agar bisa chaining
        $builder = $this->dosenModel;

        // Jika ada keyword, filter berdasarkan kolom tertentu
        if (!empty($keyword)) {
            $builder = $builder->groupStart()
                ->like('nama_dosen', $keyword)
                ->orLike('email', $keyword)
                ->orLike('alamat', $keyword)
                ->orLike('bidang_mengajar', $keyword)
                ->groupEnd();
        }

        // Ambil data dengan pagination
        $dosen = $builder->paginate($perPage, 'dosen');

        $data = [
            'title'   => 'Daftar Dosen',
            'dosen'   => $dosen,
            'pager'   => $this->dosenModel->pager,
            'keyword' => $keyword,
        ];

        return view('dosen/index', $data);
    }

    // =======================================================
    // Detail data dosen
    // =======================================================
    public function detail($ktp_dosen)
    {
        $dosen = $this->dosenModel->find($ktp_dosen);

        if (!$dosen) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data dosen tidak ditemukan.');
        }

        $data = [
            'title' => 'Detail Dosen',
            'dosen' => $dosen,
        ];

        return view('dosen/detail', $data);
    }

    // =======================================================
    // Form tambah dosen
    // =======================================================
    public function tambah()
    {
        $data = [
            'title' => 'Form Tambah Dosen'
        ];

        return view('dosen/tambah', $data);
    }

    // =======================================================
    // Simpan data baru
    // =======================================================
    public function simpan()
    {
        $ktp = trim($this->request->getVar('ktp_dosen'));

        // Cek apakah KTP sudah terdaftar
        if ($this->dosenModel->find($ktp)) {
            session()->setFlashdata('pesan', '❌ KTP Dosen sudah terdaftar!');
            return redirect()->back()->withInput();
        }

        // Simpan data baru
        $this->dosenModel->insert([
            'ktp_dosen'       => $ktp,
            'nama_dosen'      => $this->request->getVar('nama_dosen'),
            'alamat'          => $this->request->getVar('alamat'),
            'email'           => $this->request->getVar('email'),
            'no_telepon'      => $this->request->getVar('no_telepon'),
            'bidang_mengajar' => $this->request->getVar('bidang_mengajar'),
            'jadwal_tugas'    => $this->request->getVar('jadwal_tugas')
        ]);

        session()->setFlashdata('pesan', '✅ Data dosen berhasil ditambahkan.');
        return redirect()->to('/dosen');
    }

    // =======================================================
    // Form edit dosen
    // =======================================================
    public function edit($ktp_dosen)
    {
        $dosen = $this->dosenModel->find($ktp_dosen);

        if (!$dosen) {
            session()->setFlashdata('pesan', '❌ Data dosen tidak ditemukan.');
            return redirect()->to('/dosen');
        }

        $data = [
            'title' => 'Form Ubah Dosen',
            'dosen' => $dosen
        ];

        return view('dosen/edit', $data);
    }

    // =======================================================
    // Update data dosen
    // =======================================================
    public function update($ktp_dosen)
    {
        $existing = $this->dosenModel->find($ktp_dosen);

        if (!$existing) {
            session()->setFlashdata('pesan', '❌ Data dosen tidak ditemukan.');
            return redirect()->to('/dosen');
        }

        $this->dosenModel->save([
            'ktp_dosen'       => $ktp_dosen,
            'nama_dosen'      => $this->request->getVar('nama_dosen'),
            'alamat'          => $this->request->getVar('alamat'),
            'email'           => $this->request->getVar('email'),
            'no_telepon'      => $this->request->getVar('no_telepon'),
            'bidang_mengajar' => $this->request->getVar('bidang_mengajar'),
            'jadwal_tugas'    => $this->request->getVar('jadwal_tugas')
        ]);

        session()->setFlashdata('pesan', '✅ Data dosen berhasil diubah.');
        return redirect()->to('/dosen');
    }

    // =======================================================
    // Hapus data dosen
    // =======================================================
    public function delete($ktp_dosen)
    {
        $this->dosenModel->delete($ktp_dosen);
        session()->setFlashdata('pesan', '🗑️ Data dosen berhasil dihapus.');
        return redirect()->to('/dosen');
    }
}
