<?php

namespace App\Models;

use CodeIgniter\Model;

class MobilModel extends Model
{
    protected $table            = 'tb_mobil';
    protected $primaryKey       = 'id_mobil';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'no_polisi',
        'nama_mobil',
        'merk',
        'tahun',
        'harga_sewa',
        'status',
        'foto',
    ];

    // Timestamps otomatis (created_at & updated_at)
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validasi
    protected $validationRules = [
        'no_polisi'  => 'required|min_length[3]|max_length[15]',
        'nama_mobil' => 'required|min_length[2]|max_length[100]',
        'merk'       => 'required|max_length[50]',
        'tahun'      => 'required|numeric|exact_length[4]',
        'harga_sewa' => 'required|numeric',
        'status'     => 'required|in_list[Tersedia,Disewa]',
    ];

    protected $validationMessages = [
        'no_polisi' => [
            'required' => 'Nomor polisi wajib diisi',
        ],
        'nama_mobil' => [
            'required' => 'Nama mobil wajib diisi',
        ],
        'tahun' => [
            'exact_length' => 'Tahun harus 4 digit, contoh: 2023',
        ],
    ];

    /**
     * Ambil semua data mobil, opsional dengan pencarian keyword
     * (contoh penggunaan Query Builder langsung dari Model)
     */
    public function getMobil(?string $keyword = null)
    {
        $builder = $this->select('*');

        if ($keyword !== null && $keyword !== '') {
            $builder = $builder->groupStart()
                ->like('nama_mobil', $keyword)
                ->orLike('merk', $keyword)
                ->orLike('no_polisi', $keyword)
                ->groupEnd();
        }

        return $builder->orderBy('id_mobil', 'DESC')->findAll();
    }

    /**
     * Statistik singkat untuk dashboard/beranda
     */
    public function getStats(): array
    {
        return [
            'total'     => $this->countAllResults(),
            'tersedia'  => $this->where('status', 'Tersedia')->countAllResults(),
            'disewa'    => $this->where('status', 'Disewa')->countAllResults(),
        ];
    }
}
