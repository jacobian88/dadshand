<?php

namespace App\Models;

use CodeIgniter\Model;

class TableModel extends Model
{
    protected $table = '_table_list';
    protected $useTimestamps = true;
    protected $primaryKey = 'table_id';
    protected $allowedFields = ['sector_id', 'table_id', 'table_name', 'sumber', 'alias'];

    public function getTable($alias = false, $perPage = 8)
    {
        if ($alias !== false) {
            return $this->where(['alias' => $alias])->first();
        }

        return $this->paginate($perPage);
    }

    public function getTotalSumber()
    {
        return $this->select('COUNT(DISTINCT sumber) AS totalSumber')->get()->getRow();
    }

    public function getTotalTabel()
    {
        return $this->select('COUNT(DISTINCT table_id) as totalTabel')->get()->getRow();
    }

    public function getDataByAlias($alias, $perPage = 5)
    {
        if (empty($alias) || !preg_match('/^[a-z0-9]+$/i', $alias)) {
            return [];
        }

        $dataTableName = $alias;

        $builder = $this->db->table('_all_kategori AS ak');

        $builder->select('ak.nama_kategori, td.year, td.time_ref, td.value');
        $builder->join("{$dataTableName} AS td", 'ak.cat_id = td.cat_id', 'inner');

        $builder->orderBy('ak.nama_kategori', 'ASC');
        $builder->orderBy('td.year', 'DESC');

        $this->setBuilder($builder);
        return $this->paginate($perPage);
    }
}
