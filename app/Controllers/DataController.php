<?php

namespace App\Controllers;

use App\Models\TableModel; // Gunakan Model yang baru Anda modifikasi

class DataController extends BaseController
{
    public function showData($alias = null)
    {
        // Contoh: Ambil alias dari segmen URL atau defaultkan ke alias tertentu
        if (is_null($alias)) {
            // Jika alias tidak ada, misalnya tampilkan pesan error atau default
            // Kita coba gunakan alias yang ada di database Anda
            $alias = '_pendidikan_s1';
        }

        $tableModel = new TableModel();

        // Memanggil metode JOIN dinamis
        $dataJoined = $tableModel->getDataByAlias($alias);

        $data = [
            'alias' => $alias,
            'results' => $dataJoined
        ];
        dd($data['results']);

        // Tampilkan data ke View Anda
        return view('tables/tableData', $data);
    }
}
