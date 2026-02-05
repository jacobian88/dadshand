<?php

namespace App\Controllers;

use \App\Models\IndikatorModel;
use \App\Models\IndikatorYearModel;

class IndikatorController extends BaseController
{
    protected $indicatorModel;
    protected $indicatorYearModel;

    public function __construct()
    {
        $this->indicatorModel = new IndikatorModel();
        $this->indicatorYearModel = new IndikatorYearModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Indikator',
            'indicator' => $this->indicatorModel->getIndicator(),
            'pager' => $this->indicatorModel->pager,
        ];
        return view('indicators/index', $data);
    }

    public function detail($indikator_id)
    {
        $data = [
            'title' => 'Daftar Indikator',
            'indicator' => $this->indicatorModel->getIndicator($indikator_id),
            'id' => $this->indicatorModel->getAllIndikator(),
        ];

        return view('indicators/details', $data);
    }

    public function viewData($indikator_id)
    {
        $indicator = $this->indicatorModel->getIndicator($indikator_id);
        $indicatorYear = $this->indicatorYearModel->getIndicator($indikator_id);
        $pager = $this->indicatorYearModel->pager;

        if (is_null($pager)) {
            $pager = \Config\Services::pager(); // Inisiasi Pager service
            // Panggil setup default agar $pager memiliki properti dan method yang valid
            $pager->makeLinks(1, 1, 0);
        }

        $data = [
            'indicator' => $indicator,
            'indicatorYear' => $indicatorYear,
            'pager' => $pager,
        ];
        // dd($data['indicatorYear']);
        return view('indicators/dataInfo', $data);
    }

    public function addData($indikator_id)
    {
        $indicator = $this->indicatorModel->getIndicator($indikator_id);
        $indicatorYear = $this->indicatorYearModel->getIndicator($indikator_id);

        $data = [
            'indicator' => $indicator,
            'indicatorYear' => $indicatorYear,
        ];

        return view('indicators/addIndicators', $data);
    }

    public function store($indikator_id)
    {
        // 1. Definisikan aturan validasi
        $rules = [
            'tahun' => [
                'rules'  => 'required|exact_length[4]|numeric',
                'errors' => [
                    'required'     => 'Tahun harus diisi.',
                    'exact_length' => 'Tahun harus tepat 4 digit tahun.',
                    'numeric'      => 'Tahun hanya boleh berisi angka.'
                ]
            ],
            'value' => [
                'rules'  => 'required|regex_match[/^[0-9,]+$/]',
                'errors' => [
                    'required'    => 'Nilai harus diisi.',
                    'regex_match' => 'Nilai hanya boleh berisi angka dan tanda koma.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembali ke halaman sebelumnya dengan pesan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Ambil data dari form
        $tahun = $this->request->getPost('tahun');
        $nilaiRaw = $this->request->getPost('value');

        // 3. Konversi format Indonesia (koma) ke format Database (titik)
        // Contoh: 1250,50 menjadi 1250.50
        $nilaiClean = str_replace(',', '.', $nilaiRaw);

        $data = [
            'indicator_id' => $indikator_id,
            'tahun'     => $tahun,
            'value'     => $nilaiClean,
            'rl_date'   => date('Y-m-d'),
            // 'id_indikator' => $id, // Sesuaikan jika ada ID relasi
        ];

        $db = \Config\Database::connect();
        $builder = $db->table('indicator_year');

        if ($builder->insert($data)) {
            return redirect()->to('/indikator/data/' . $indikator_id)->with('success', 'Data Berhasil Disimpan');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan data ke database.');
        }
    }
}
