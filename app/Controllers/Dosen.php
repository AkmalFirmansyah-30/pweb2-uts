<?php
namespace App\Controllers;

use App\Models\DosenModel;

class Dosen extends BaseController
{
    protected $dosenModel;

    public function __construct()
    {
        $this->dosenModel = new DosenModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Dosen',
            'dosen' => $this->dosenModel->findAll()
        ];

        return view('dosen/index', $data);
    }

    public function detail($ktp_dosen)
    {
        $data = [
            'title' => 'Detail Dosen',
            'dosen' => $this->dosenModel->find($ktp_dosen)
        ];

        if (!$data['dosen']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data dosen tidak ditemukan.');
        }

        return view('dosen/detail', $data);
    }

    public function tambah()
    {
        $data = [
            'title' => 'Form Tambah Dosen'
        ];

        return view('dosen/tambah', $data);
    }

    public function simpan()
    {
        $data = [
            'ktp_dosen'       => $this->request->getVar('ktp_dosen'),
            'nama_dosen'      => $this->request->getVar('nama_dosen'),
            'alamat'          => $this->request->getVar('alamat'),
            'email'           => $this->request->getVar('email'),
            'no_telepon'      => $this->request->getVar('no_telepon'),
            'bidang_mengajar' => $this->request->getVar('bidang_mengajar'),
            'jadwal_tugas'    => $this->request->getVar('jadwal_tugas')
        ];

        $this->dosenModel->insert($data);

        session()->setFlashdata('pesan', 'Data dosen berhasil ditambahkan.');
        return redirect()->to('/dosen');
    }

    public function edit($ktp_dosen)
    {
        $data = [
            'title' => 'Form Ubah Dosen',
            'dosen' => $this->dosenModel->find($ktp_dosen)
        ];

        return view('dosen/edit', $data);
    }

    public function update($ktp_dosen)
    {
        $data = [
            'ktp_dosen'       => $ktp_dosen,
            'nama_dosen'      => $this->request->getVar('nama_dosen'),
            'alamat'          => $this->request->getVar('alamat'),
            'email'           => $this->request->getVar('email'),
            'no_telepon'      => $this->request->getVar('no_telepon'),
            'bidang_mengajar' => $this->request->getVar('bidang_mengajar'),
            'jadwal_tugas'    => $this->request->getVar('jadwal_tugas')
        ];

        $this->dosenModel->save($data);

        session()->setFlashdata('pesan', 'Data dosen berhasil diubah.');
        return redirect()->to('/dosen');
    }

    public function delete($ktp_dosen)
    {
        $this->dosenModel->delete($ktp_dosen);
        session()->setFlashdata('pesan', 'Data dosen berhasil dihapus.');
        return redirect()->to('/dosen');
    }
}
