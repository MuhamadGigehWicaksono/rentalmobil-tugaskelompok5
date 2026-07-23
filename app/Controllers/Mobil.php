<?php

namespace App\Controllers;

use App\Models\MobilModel;
use CodeIgniter\HTTP\ResponseInterface;

class Mobil extends BaseController
{
    protected MobilModel $mobilModel;

    public function __construct()
    {
        $this->mobilModel = new MobilModel();
    }

    /**
     * READ - Menampilkan daftar semua mobil (halaman admin)
     */
    public function index()
    {
        $keyword = $this->request->getGet('q');

        $data = [
            'title' => 'Kelola Data Mobil',
            'mobil' => $this->mobilModel->getMobil($keyword),
            'keyword' => $keyword,
        ];

        return view('mobil/index', $data);
    }

    /**
     * CREATE - Menampilkan form tambah data
     */
    public function create()
    {
        $data = [
            'title'     => 'Tambah Data Mobil',
            'validation' => \Config\Services::validation(),
        ];

        return view('mobil/create', $data);
    }

    /**
     * Aturan & pesan validasi (dipakai bersama oleh store & update)
     */
    private function getValidationRules(): array
    {
        return [
            'no_polisi'  => 'required|min_length[3]|max_length[15]',
            'nama_mobil' => 'required|min_length[2]|max_length[100]',
            'merk'       => 'required|max_length[50]',
            'tahun'      => 'required|numeric|exact_length[4]',
            'harga_sewa' => 'required|numeric',
            'status'     => 'required|in_list[Tersedia,Disewa]',
            'foto'       => 'if_exist|is_image[foto]|max_size[foto,2048]',
        ];
    }

    private function getValidationMessages(): array
    {
        return [
            'no_polisi'  => ['required' => 'Nomor polisi wajib diisi.'],
            'nama_mobil' => ['required' => 'Nama mobil wajib diisi.'],
            'merk'       => ['required' => 'Merk wajib diisi.'],
            'tahun'      => ['required' => 'Tahun wajib diisi.', 'exact_length' => 'Tahun harus 4 digit.'],
            'harga_sewa' => ['required' => 'Harga sewa wajib diisi.'],
            'status'     => ['required' => 'Status wajib dipilih.'],
            'foto'       => ['is_image' => 'File yang diunggah harus berupa gambar.', 'max_size' => 'Ukuran foto maksimal 2MB.'],
        ];
    }

    /**
     * CREATE - Menyimpan data baru ke database
     */
    public function store()
    {
        if (! $this->validate($this->getValidationRules(), $this->getValidationMessages())) {
            return redirect()->to('/mobil/create')
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $fotoName = null;
        $file = $this->request->getFile('foto');
        if ($file !== null && $file->isValid() && ! $file->hasMoved()) {
            $fotoName = $file->getRandomName();
            $file->move(WRITEPATH . '../public/uploads', $fotoName);
        }

        $this->mobilModel->insert([
            'no_polisi'  => $this->request->getPost('no_polisi'),
            'nama_mobil' => $this->request->getPost('nama_mobil'),
            'merk'       => $this->request->getPost('merk'),
            'tahun'      => $this->request->getPost('tahun'),
            'harga_sewa' => $this->request->getPost('harga_sewa'),
            'status'     => $this->request->getPost('status'),
            'foto'       => $fotoName,
        ]);

        return redirect()->to('/mobil')->with('success', 'Data mobil berhasil ditambahkan.');
    }

    /**
     * UPDATE - Menampilkan form edit data
     */
    public function edit($id = null)
    {
        $mobil = $this->mobilModel->find($id);

        if ($mobil === null) {
            return redirect()->to('/mobil')->with('error', 'Data mobil tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Mobil',
            'mobil' => $mobil,
        ];

        return view('mobil/edit', $data);
    }

    /**
     * UPDATE - Menyimpan perubahan data ke database
     */
    public function update($id = null)
    {
        $mobil = $this->mobilModel->find($id);

        if ($mobil === null) {
            return redirect()->to('/mobil')->with('error', 'Data mobil tidak ditemukan.');
        }

        if (! $this->validate($this->getValidationRules(), $this->getValidationMessages())) {
            return redirect()->to('/mobil/edit/' . $id)
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $fotoName = $mobil['foto'];
        $file = $this->request->getFile('foto');
        if ($file !== null && $file->isValid() && ! $file->hasMoved()) {
            // hapus foto lama jika ada
            if ($fotoName && file_exists(FCPATH . 'uploads/' . $fotoName)) {
                unlink(FCPATH . 'uploads/' . $fotoName);
            }
            $fotoName = $file->getRandomName();
            $file->move(WRITEPATH . '../public/uploads', $fotoName);
        }

        $this->mobilModel->update($id, [
            'no_polisi'  => $this->request->getPost('no_polisi'),
            'nama_mobil' => $this->request->getPost('nama_mobil'),
            'merk'       => $this->request->getPost('merk'),
            'tahun'      => $this->request->getPost('tahun'),
            'harga_sewa' => $this->request->getPost('harga_sewa'),
            'status'     => $this->request->getPost('status'),
            'foto'       => $fotoName,
        ]);

        return redirect()->to('/mobil')->with('success', 'Data mobil berhasil diperbarui.');
    }

    /**
     * DELETE - Menghapus data mobil
     */
    public function delete($id = null)
    {
        $mobil = $this->mobilModel->find($id);

        if ($mobil === null) {
            return redirect()->to('/mobil')->with('error', 'Data mobil tidak ditemukan.');
        }

        if (! empty($mobil['foto']) && file_exists(FCPATH . 'uploads/' . $mobil['foto'])) {
            unlink(FCPATH . 'uploads/' . $mobil['foto']);
        }

        $this->mobilModel->delete($id);

        return redirect()->to('/mobil')->with('success', 'Data mobil berhasil dihapus.');
    }
}
