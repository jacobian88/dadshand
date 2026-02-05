<?php

namespace App\Models;

use CodeIgniter\Model;

class IndikatorYearModel extends Model
{
    protected $table = 'indicator_year';
    protected $primaryKey = 'indicator_id';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['indicator_id', 'tahun', 'value', 'rl_date'];
    protected $useTimestamps = false;

    public function getIndicator($indikator_id = false, $perPage = 5)
    {
        if ($indikator_id !== false) {
            return $this->where('indicator_id', $indikator_id)->orderBy('tahun', 'DESC')->findAll();
        }

        return $this->orderBy('tahun', 'DESC')->paginate($perPage);
    }

    public function getAllIndikator()
    {
        return $this->findAll();
    }
}
