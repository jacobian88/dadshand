<?php

namespace App\Controllers;

use \App\Models\IndikatorModel;
use \App\Models\TableModel;
use \App\Models\KategoriModel;

class Dashboard extends BaseController
{
    protected $tableModel;
    protected $indicatorModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->tableModel = new TableModel();
        $this->indicatorModel = new IndikatorModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data = [
            'sumber' => $this->tableModel->getTotalSumber(),
            'indikator' => $this->indicatorModel->getTotalIndikator(),
            'tabel' => $this->tableModel->getTotalTabel(),
            'kategori' => $this->kategoriModel->getTotalKategori(),
        ];

        return view('pages/dashboard', $data);
    }
}
