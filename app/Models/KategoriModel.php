<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table      = 'pengaduan_kategori';
    protected $primaryKey = 'id_pengaduan_kategori';

    protected $allowedFields = ['nama_kategori'];

    public function getCount()
    {
        return $this->table('pengaduan_kategori pk')
            ->select('pk.id_pengaduan_kategori, pk.nama_kategori, pk.nama_kategori as nama')
            ->select('COUNT(pengaduan.id_pengaduan) as jumlah_pengaduan')
            ->join('pengaduan', 'pengaduan.kategori_id = pk.id_pengaduan_kategori', 'left')
            ->groupBy('pk.id_pengaduan_kategori, pk.nama_kategori')
            ->get()->getResultArray();
    }
}
