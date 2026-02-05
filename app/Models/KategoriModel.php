<?php

namespace App\Models;

use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
use CodeIgniter\Validation\ValidationInterface;

class KategoriModel extends Model
{
    protected $table = '_all_kategori';
    protected $primaryKey = 'cat_id';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama_kategori'];

    public function getTotalKategori()
    {
        return $this->select('COUNT(DISTINCT cat_id) AS totalKategori')->get()->getRow();
    }
}
