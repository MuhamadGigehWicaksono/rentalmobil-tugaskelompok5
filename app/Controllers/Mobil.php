<?php

namespace App\Controllers;

use App\Models\MobilModel;

class Mobil extends BaseController
{
    protected MobilModel $mobilModel;

    public function __construct()
    {
        $this->mobilModel = new MobilModel();
    }

    /**
     * READ - Daftar mobil dengan pencarian, filter, dan pengurutan.
     */
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');
        $sort    = (string) ($this->request->getGet('sort') ?: 'terbaru');
        $perPage = (int) ($this->request->getGet('per_page') ?: 5);

        $allowedSort = ['terbaru', 'harga_asc', 'harga_desc', 'nama_asc'];
        if (! in_array($sort, $allowedSort, true)) {
            $sort = 'terbaru';
        }

        if (! in_array($status, ['', 'Tersedia', 'Disewa'], true)) {
            $status = '';
        }

        if (! in_array($perPage, [5, 10, 20], true)) {
            $perPage = 5;
        }

        $mobil = $this->mobilModel->getFilteredMobilPaginated(
            $keyword,
            $status,
            $sort,
            $perPage
        );

        $pager = $this->mobilModel->pager;
        $details = $pager->getDetails('mobil');
        $currentPage = max(1, (int) ($details['currentPage'] ?? 1));

        $data = [
            'title'       => 'Kelola Data Mobil',
            'mobil'       => $mobil,
            'pager'       => $pager,
            'keyword'     => $keyword,
            'status'      => $status,
            'sort'        => $sort,
            'perPage'     => $perPage,
            'totalMobil'  => (int) ($details['total'] ?? 0),
            'startNumber' => (($currentPage - 1) * $perPage) + 1,
        ];

        return view('mobil/index', $data);
    }

    /**
     * EXPORT CSV - Mengunduh data mobil sesuai filter aktif.
     */
    public function exportCsv()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');
        $sort    = (string) ($this->request->getGet('sort') ?: 'terbaru');

        $allowedSort = ['terbaru', 'harga_asc', 'harga_desc', 'nama_asc'];
        if (! in_array($sort, $allowedSort, true)) {
            $sort = 'terbaru';
        }

        if (! in_array($status, ['', 'Tersedia', 'Disewa'], true)) {
            $status = '';
        }

        $dataMobil = $this->mobilModel->getFilteredMobil(
            $keyword,
            $status,
            $sort
        );

        $stream = fopen('php://temp', 'w+');

        if ($stream === false) {
            return redirect()
                ->to('/mobil')
                ->with('error', 'File CSV tidak dapat dibuat.');
        }

        // UTF-8 BOM agar karakter terbaca dengan benar di Microsoft Excel.
        fwrite($stream, "\xEF\xBB\xBF");

        fputcsv(
            $stream,
            [
                'No',
                'Nomor Polisi',
                'Nama Mobil',
                'Merk',
                'Tahun',
                'Harga Sewa per Hari',
                'Status',
                'Tanggal Dibuat',
                'Tanggal Diperbarui',
            ],
            ';',
            '"',
            '\\'
        );

        foreach ($dataMobil as $index => $mobil) {
            fputcsv(
                $stream,
                [
                    $index + 1,
                    $mobil['no_polisi'],
                    $mobil['nama_mobil'],
                    $mobil['merk'],
                    $mobil['tahun'],
                    $mobil['harga_sewa'],
                    $mobil['status'],
                    $mobil['created_at'] ?? '',
                    $mobil['updated_at'] ?? '',
                ],
                ';',
                '"',
                '\\'
            );
        }

        rewind($stream);
        $csvContent = stream_get_contents($stream);
        fclose($stream);

        $fileName = 'data-mobil-' . date('Ymd-His') . '.csv';

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader(
                'Content-Disposition',
                'attachment; filename="' . $fileName . '"'
            )
            ->setBody($csvContent ?: '');
    }

    /**
     * DETAIL - Menampilkan informasi lengkap satu mobil.
     */
    public function detail($id = null)
    {
        $mobil = $this->mobilModel->find($id);

        if ($mobil === null) {
            return redirect()->to('/mobil')->with('error', 'Data mobil tidak ditemukan.');
        }

        return view('mobil/detail', [
            'title' => 'Detail Mobil',
            'mobil' => $mobil,
        ]);
    }

    public function create()
    {
        $data = [
            'title'      => 'Tambah Data Mobil',
            'validation' => \Config\Services::validation(),
        ];

        return view('mobil/create', $data);
    }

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
            $file->move(FCPATH . 'uploads', $fotoName);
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

    public function edit($id = null)
    {
        $mobil = $this->mobilModel->find($id);

        if ($mobil === null) {
            return redirect()->to('/mobil')->with('error', 'Data mobil tidak ditemukan.');
        }

        return view('mobil/edit', [
            'title' => 'Edit Data Mobil',
            'mobil' => $mobil,
        ]);
    }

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
            if ($fotoName && file_exists(FCPATH . 'uploads/' . $fotoName)) {
                unlink(FCPATH . 'uploads/' . $fotoName);
            }

            $fotoName = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $fotoName);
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
