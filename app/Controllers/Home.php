<?php

namespace App\Controllers;

use App\Models\MobilModel;

class Home extends BaseController
{
    protected MobilModel $mobilModel;

    public function __construct()
    {
        $this->mobilModel = new MobilModel();
    }

    /**
     * Halaman beranda - katalog mobil untuk pengunjung
     */
    public function index()
    {
        $keyword = $this->request->getGet('q');

        $data = [
            'title' => 'Beranda',
            'mobil' => $this->mobilModel->getMobil($keyword),
            'stats' => $this->mobilModel->getStats(),
            'keyword' => $keyword,
        ];

        return view('home/index', $data);
    }
}
