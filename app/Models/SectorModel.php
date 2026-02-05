<?php

namespace App\Models;

use CodeIgniter\Model;

class SectorModel extends Model
{
    protected $table      = '_sector'; // Nama tabel yang sesuai
    protected $primaryKey = 'sector_id';
    protected $allowedFields = ['sector_name', 'icon']; // Kolom yang boleh diisi
    protected $useTimestamps = false; // Asumsi tabel sector tidak menggunakan timestamps

    // Metode untuk mengambil semua sektor
    public function getAllSectors()
    {
        return $this->findAll();
    }
}
