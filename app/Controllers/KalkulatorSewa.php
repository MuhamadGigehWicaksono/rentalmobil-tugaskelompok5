<?php

namespace App\Controllers;

use App\Models\MobilModel;
use DateTimeImmutable;

class KalkulatorSewa extends BaseController
{
    protected MobilModel $mobilModel;

    public function __construct()
    {
        $this->mobilModel = new MobilModel();
    }

    public function index(): string
    {
        return view('kalkulator/index', [
            'title'  => 'Kalkulator Sewa Mobil',
            'mobil'  => $this->getAvailableCars(),
            'result' => null,
        ]);
    }

    public function calculate(): string
    {
        $rules = [
            'id_mobil' => 'required|is_natural_no_zero',
            'tanggal_mulai' => 'required|valid_date[Y-m-d]',
            'tanggal_selesai' => 'required|valid_date[Y-m-d]',
            'diskon' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[30]',
        ];

        $messages = [
            'id_mobil' => [
                'required' => 'Mobil wajib dipilih.',
                'is_natural_no_zero' => 'Pilihan mobil tidak valid.',
            ],
            'tanggal_mulai' => [
                'required' => 'Tanggal mulai wajib diisi.',
                'valid_date' => 'Tanggal mulai tidak valid.',
            ],
            'tanggal_selesai' => [
                'required' => 'Tanggal selesai wajib diisi.',
                'valid_date' => 'Tanggal selesai tidak valid.',
            ],
            'diskon' => [
                'decimal' => 'Diskon harus berupa angka.',
                'greater_than_equal_to' => 'Diskon tidak boleh kurang dari 0%.',
                'less_than_equal_to' => 'Diskon maksimal 30%.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return view('kalkulator/index', [
                'title'  => 'Kalkulator Sewa Mobil',
                'mobil'  => $this->getAvailableCars(),
                'result' => null,
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $carId = (int) $this->request->getPost('id_mobil');
        $car   = $this->mobilModel->find($carId);

        if ($car === null) {
            return view('kalkulator/index', [
                'title'  => 'Kalkulator Sewa Mobil',
                'mobil'  => $this->getAvailableCars(),
                'result' => null,
                'errors' => ['id_mobil' => 'Data mobil tidak ditemukan.'],
            ]);
        }

        $startDate = new DateTimeImmutable((string) $this->request->getPost('tanggal_mulai'));
        $endDate   = new DateTimeImmutable((string) $this->request->getPost('tanggal_selesai'));

        if ($endDate < $startDate) {
            return view('kalkulator/index', [
                'title'  => 'Kalkulator Sewa Mobil',
                'mobil'  => $this->getAvailableCars(),
                'result' => null,
                'errors' => ['tanggal_selesai' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.'],
            ]);
        }

        $days = max(1, $startDate->diff($endDate)->days + 1);
        $dailyPrice = (int) $car['harga_sewa'];
        $basePrice  = $dailyPrice * $days;

        $withDriver    = $this->request->getPost('pakai_sopir') === '1';
        $withInsurance = $this->request->getPost('asuransi') === '1';
        $discount      = (float) ($this->request->getPost('diskon') ?: 0);

        $driverCost    = $withDriver ? 150000 * $days : 0;
        $insuranceCost = $withInsurance ? 50000 * $days : 0;
        $subtotal      = $basePrice + $driverCost + $insuranceCost;
        $discountValue = (int) round($subtotal * ($discount / 100));
        $grandTotal    = max(0, $subtotal - $discountValue);

        $result = [
            'mobil'           => $car,
            'tanggal_mulai'   => $startDate->format('d-m-Y'),
            'tanggal_selesai' => $endDate->format('d-m-Y'),
            'jumlah_hari'     => $days,
            'harga_harian'    => $dailyPrice,
            'biaya_mobil'     => $basePrice,
            'biaya_sopir'     => $driverCost,
            'biaya_asuransi'  => $insuranceCost,
            'diskon_persen'   => $discount,
            'nilai_diskon'    => $discountValue,
            'subtotal'        => $subtotal,
            'total'           => $grandTotal,
        ];

        return view('kalkulator/index', [
            'title'  => 'Kalkulator Sewa Mobil',
            'mobil'  => $this->getAvailableCars(),
            'result' => $result,
            'errors' => [],
        ]);
    }

    private function getAvailableCars(): array
    {
        return $this->mobilModel
            ->where('status', 'Tersedia')
            ->orderBy('nama_mobil', 'ASC')
            ->findAll();
    }
}
