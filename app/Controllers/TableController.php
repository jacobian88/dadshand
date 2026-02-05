<?php

namespace App\Controllers;

use \App\Models\TableModel;
use \App\Models\SectorModel;

class TableController extends BaseController
{
    protected $tableModel;
    protected $sectorModel;

    public function __construct()
    {
        $this->tableModel = new TableModel();
        $this->sectorModel = new SectorModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Tabel',
            'table' => $this->tableModel->getTable(),
            'pager' => $this->tableModel->pager,
            'sectors' => $this->sectorModel->getAllSectors(),
        ];
        return view('tables/index', $data);
    }

    public function detail($alias)
    {
        $data = [
            'title' => 'Daftar Tabel',
            'table' => $this->tableModel->getTable($alias)
        ];

        return view('tables/details', $data);
    }

    public function showData($alias)
    {
        $perPage = 10; // Tentukan perPage di Controller atau biarkan Model yang tentukan (default 5)

        // 1. Panggil Model. Model sekarang mengembalikan data yang sudah di-paginate.
        $dataJoined = $this->tableModel->getDataByAlias($alias, $perPage);

        // 2. Ambil objek pager dari Model (gunakan properti Model)
        // Ingat: Model yang sudah di-instantiate di Controller harus menyimpan properti Pager
        $pager = $this->tableModel->pager;

        $data = [
            'alias'   => $alias,
            'results' => $dataJoined, // Ini adalah data halaman saat ini
            'pager'   => $pager,       // Objek Pager yang dibutuhkan View
            'perPage' => $perPage
        ];
        dd($data['results']);

        return view('tables/showData', $data);
    }

    public function save()
    {
        // 1. Ambil data dari POST request
        $data = [
            'sector_id'   => $this->request->getPost('sector_id'),
            'table_id'    => $this->request->getPost('table_id'),
            'table_name'  => $this->request->getPost('table_name'),
            'sumber'      => $this->request->getPost('sumber'),
            'alias'       => $this->request->getPost('alias'),
        ];

        // 2. Lakukan Validasi (Contoh Sederhana)
        $rules = [
            'sector_id'  => 'required',
            'table_id'   => 'required|is_unique[table_list.table_id]', // Pastikan ID unik
            'table_name' => 'required',
            'sumber'     => 'required',
            'alias'      => 'required|is_unique[table_list.alias]', // Pastikan alias unik
        ];

        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembalikan ke halaman sebelumnya dengan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 3. Simpan data ke database
        // Kita hanya perlu menyimpan kolom-kolom yang didefinisikan di TableModel (table_id, table_name, sumber, alias, created_at, updated_at). 
        // Anda mungkin perlu menambahkan kolom 'sector_id' di TableModel.

        // Gabungkan sector_id dan table_id menjadi primary key (jika struktur Anda memerlukan itu)
        // Jika table_id sudah unik, simpan saja

        $this->tableModel->save($data);

        // 4. Redirect dengan pesan sukses
        session()->setFlashdata('success', 'Tabel baru berhasil ditambahkan!');
        return redirect()->to('/tables');
    }
}
