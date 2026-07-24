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

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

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
     * Dipakai halaman beranda agar fungsi lama tetap berjalan.
     */
    public function getMobil(?string $keyword = null): array
    {
        $builder = $this->builder();
        $builder->select('*');

        if ($keyword !== null && trim($keyword) !== '') {
            $builder->groupStart()
                ->like('nama_mobil', trim($keyword))
                ->orLike('merk', trim($keyword))
                ->orLike('no_polisi', trim($keyword))
                ->groupEnd();
        }

        return $builder
            ->orderBy('id_mobil', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Pencarian, filter status, dan pengurutan pada halaman admin.
     */
    private function applyAdminFilters(
        ?string $keyword,
        ?string $status,
        string $sort
    ): self {
        if ($keyword !== null && trim($keyword) !== '') {
            $this->groupStart()
                ->like('nama_mobil', trim($keyword))
                ->orLike('merk', trim($keyword))
                ->orLike('no_polisi', trim($keyword))
                ->groupEnd();
        }

        if (in_array($status, ['Tersedia', 'Disewa'], true)) {
            $this->where('status', $status);
        }

        switch ($sort) {
            case 'harga_asc':
                $this->orderBy('harga_sewa', 'ASC');
                break;
            case 'harga_desc':
                $this->orderBy('harga_sewa', 'DESC');
                break;
            case 'nama_asc':
                $this->orderBy('nama_mobil', 'ASC');
                break;
            default:
                $this->orderBy('id_mobil', 'DESC');
                break;
        }

        return $this;
    }

    public function getFilteredMobil(
        ?string $keyword = null,
        ?string $status = null,
        string $sort = 'terbaru'
    ): array {
        return $this->applyAdminFilters($keyword, $status, $sort)->findAll();
    }

    /**
     * Mengambil data terfilter dalam bentuk pagination CodeIgniter.
     */
    public function getFilteredMobilPaginated(
        ?string $keyword,
        ?string $status,
        string $sort,
        int $perPage
    ): array {
        return $this->applyAdminFilters($keyword, $status, $sort)
            ->paginate($perPage, 'mobil');
    }

    public function getStats(): array
    {
        return [
            'total'    => $this->countAllResults(),
            'tersedia' => $this->where('status', 'Tersedia')->countAllResults(),
            'disewa'   => $this->where('status', 'Disewa')->countAllResults(),
        ];
    }
}
