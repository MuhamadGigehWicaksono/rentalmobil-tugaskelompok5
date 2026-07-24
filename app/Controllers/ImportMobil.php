<?php

namespace App\Controllers;

use App\Models\MobilModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class ImportMobil extends BaseController
{
    protected MobilModel $mobilModel;

    public function __construct()
    {
        $this->mobilModel = new MobilModel();
    }

    public function index(): string
    {
        return view('mobil/import', [
            'title' => 'Import Data Mobil',
        ]);
    }

    public function template(): ResponseInterface
    {
        $path = FCPATH . 'templates/template-import-mobil.csv';

        if (! is_file($path)) {
            return $this->response
                ->setStatusCode(404)
                ->setBody('Template CSV tidak ditemukan.');
        }

        return $this->response
            ->download($path, null)
            ->setFileName('template-import-mobil.csv');
    }

    public function process(): RedirectResponse
    {
        $rules = [
            'file_csv' => [
                'rules' => 'uploaded[file_csv]|max_size[file_csv,2048]|ext_in[file_csv,csv,txt]',
                'errors' => [
                    'uploaded' => 'File CSV wajib dipilih.',
                    'max_size'  => 'Ukuran file maksimal 2 MB.',
                    'ext_in'    => 'File harus berformat CSV atau TXT.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()
                ->to(site_url('mobil/import'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('file_csv');

        if ($file === null || ! $file->isValid()) {
            return redirect()
                ->to(site_url('mobil/import'))
                ->with('error', 'File CSV tidak valid atau gagal dibaca.');
        }

        $handle = fopen($file->getTempName(), 'rb');

        if ($handle === false) {
            return redirect()
                ->to(site_url('mobil/import'))
                ->with('error', 'File CSV tidak dapat dibuka.');
        }

        $expectedHeader = [
            'no_polisi',
            'nama_mobil',
            'merk',
            'tahun',
            'harga_sewa',
            'status',
        ];

        $rawHeader = fgetcsv($handle, 0, ',', '"', '');

        if ($rawHeader === false) {
            fclose($handle);

            return redirect()
                ->to(site_url('mobil/import'))
                ->with('error', 'File CSV kosong.');
        }

        $header = array_map(
            static function ($value): string {
                $value = trim((string) $value);
                $value = preg_replace('/^\xEF\xBB\xBF/', '', $value) ?? $value;

                return strtolower($value);
            },
            $rawHeader,
        );

        if ($header !== $expectedHeader) {
            fclose($handle);

            return redirect()
                ->to(site_url('mobil/import'))
                ->with('error', 'Format header CSV tidak sesuai template.');
        }

        $successCount = 0;
        $failedRows   = [];
        $lineNumber   = 1;
        $seenPlates   = [];

        while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
            $lineNumber++;

            if ($this->isEmptyRow($row)) {
                continue;
            }

            if (count($row) !== count($expectedHeader)) {
                $failedRows[] = "Baris {$lineNumber}: jumlah kolom tidak sesuai.";
                continue;
            }

            $data = array_combine($expectedHeader, array_map('trim', $row));

            if ($data === false) {
                $failedRows[] = "Baris {$lineNumber}: data tidak dapat diproses.";
                continue;
            }

            $noPolisi = strtoupper($data['no_polisi']);
            $status   = ucfirst(strtolower($data['status']));

            $error = $this->validateRow($data, $status);

            if ($error !== null) {
                $failedRows[] = "Baris {$lineNumber}: {$error}";
                continue;
            }

            if (isset($seenPlates[$noPolisi])) {
                $failedRows[] = "Baris {$lineNumber}: nomor polisi {$noPolisi} duplikat di file.";
                continue;
            }

            $exists = $this->mobilModel
                ->where('no_polisi', $noPolisi)
                ->first();

            if ($exists !== null) {
                $failedRows[] = "Baris {$lineNumber}: nomor polisi {$noPolisi} sudah ada.";
                continue;
            }

            $inserted = $this->mobilModel->insert([
                'no_polisi'  => $noPolisi,
                'nama_mobil' => $data['nama_mobil'],
                'merk'       => $data['merk'],
                'tahun'      => (int) $data['tahun'],
                'harga_sewa' => (int) $data['harga_sewa'],
                'status'     => $status,
                'foto'       => null,
            ]);

            if ($inserted === false) {
                $failedRows[] = "Baris {$lineNumber}: gagal disimpan ke database.";
                continue;
            }

            $seenPlates[$noPolisi] = true;
            $successCount++;
        }

        fclose($handle);

        return redirect()
            ->to(site_url('mobil/import'))
            ->with('success', "Import selesai. {$successCount} data berhasil ditambahkan.")
            ->with('failed_rows', array_slice($failedRows, 0, 20));
    }

    private function isEmptyRow(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private function validateRow(array $data, string $status): ?string
    {
        if ($data['no_polisi'] === '' || strlen($data['no_polisi']) > 15) {
            return 'nomor polisi wajib diisi dan maksimal 15 karakter.';
        }

        if ($data['nama_mobil'] === '' || strlen($data['nama_mobil']) > 100) {
            return 'nama mobil wajib diisi dan maksimal 100 karakter.';
        }

        if ($data['merk'] === '' || strlen($data['merk']) > 50) {
            return 'merk wajib diisi dan maksimal 50 karakter.';
        }

        if (! preg_match('/^\d{4}$/', $data['tahun'])) {
            return 'tahun harus terdiri dari 4 digit.';
        }

        $year = (int) $data['tahun'];
        $maxYear = (int) date('Y') + 1;

        if ($year < 1980 || $year > $maxYear) {
            return "tahun harus antara 1980 dan {$maxYear}.";
        }

        if (! ctype_digit($data['harga_sewa']) || (int) $data['harga_sewa'] <= 0) {
            return 'harga sewa harus berupa angka lebih dari 0.';
        }

        if (! in_array($status, ['Tersedia', 'Disewa'], true)) {
            return 'status hanya boleh Tersedia atau Disewa.';
        }

        return null;
    }
}
