<?php

namespace App\Models;

use CodeIgniter\Model;

class IndikatorModel extends Model
{
    protected $table = 'indicators';
    protected $primaryKey = 'indikator_id';
    protected $allowedFields = ['indikator', 'satuan', 'icon'];
    protected $useTimestamps = true;

    public function getIndicator($indikator_id = false, $perPage = 8)
    {
        if ($indikator_id !== false) {
            return $this->where(['indikator_id' => $indikator_id])->first();
        }

        return $this->paginate($perPage);
    }

    public function getAllIndikator()
    {
        return $this->findAll();
    }

    public function getTotalIndikator()
    {
        return $this->select('COUNT(DISTINCT indikator_id) as totalIndikator')->get()->getRow();
    }
}
