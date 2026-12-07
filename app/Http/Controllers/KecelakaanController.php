<?php

namespace App\Http\Controllers;

use App\Models\Kecelakaan as Model;
use App\Models\Kendaraan;
use App\Models\Pengemudi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KecelakaanController extends Controller
{
    private $viewIndex = 'kecelakaan_index';
    private $viewCreate = 'kecelakaan_form';
    private $viewEdit = 'kecelakaan_form';
    private $viewShow = 'kecelakaan_show';
    private $routePrefix = 'kecelakaan';

    public function index(Request $request)
    {
        $models = Model::with(['kendaraan', 'perusahaan', 'pengemudi']);

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $models->where(function ($query) use ($search) {
                $query->where('lokasi', 'like', '%' . $search . '%')
                    ->orWhereHas('kendaraan', function ($kendaraanQuery) use ($search) {
                        $kendaraanQuery->where('plat_nomor', 'like', '%' . $search . '%');
                    });
            });
        }

        $models = $models->orderBy('id')->paginate(20)->appends($request->query());

        return view('operator.' . $this->viewIndex, [
            'models' => $models,
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Kecelakaan',
        ]);
    }

    public function create()
    {
        return view('operator.' . $this->viewCreate, [
            'model' => new Model(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'Form Data Kecelakaan',
            'kendaraan' => $this->kendaraanOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $requestData = $this->validatedData($request);
        $kendaraan = Kendaraan::where('plat_nomor', $requestData['plat_nomor'])->firstOrFail();
        $requestData['kendaraan_id'] = $kendaraan->id;
        $requestData['perusahaan_id'] = $kendaraan->perusahaan_id;
        $requestData['pengemudi_id'] = $this->pengemudiTerbaru($kendaraan->id)->value('id');
        unset($requestData['plat_nomor']);

        Model::create($requestData);
        flash('Data berhasil disimpan');

        return redirect()->route($this->routePrefix . '.index');
    }

    public function show($id)
    {
        $model = Model::with(['kendaraan', 'perusahaan', 'pengemudi'])->findOrFail($id);

        return view('operator.' . $this->viewShow, [
            'model' => $model,
            'title' => 'Detail Data Kecelakaan',
        ]);
    }

    public function edit($id)
    {
        $model = Model::findOrFail($id);

        return view('operator.' . $this->viewEdit, [
            'model' => $model,
            'method' => 'PUT',
            'route' => [$this->routePrefix . '.update', $id],
            'button' => 'UPDATE',
            'title' => 'Form Data Kecelakaan',
            'kendaraan' => $this->kendaraanOptions(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $model = Model::findOrFail($id);
        $requestData = $this->validatedData($request);
        $kendaraan = Kendaraan::where('plat_nomor', $requestData['plat_nomor'])->firstOrFail();
        $requestData['kendaraan_id'] = $kendaraan->id;
        $requestData['perusahaan_id'] = $kendaraan->perusahaan_id;
        $requestData['pengemudi_id'] = $this->pengemudiTerbaru($kendaraan->id)->value('id');
        unset($requestData['plat_nomor']);

        $model->update($requestData);
        flash('Data berhasil diubah');

        return redirect()->route($this->routePrefix . '.index');
    }

    public function destroy($id)
    {
        $model = Model::findOrFail($id);
        $model->delete();
        flash('Data berhasil dihapus');

        return back();
    }

    private function kendaraanOptions()
    {
        return Kendaraan::with([
            'perusahaan:id,nama_perusahaan',
            'pengemudis' => function ($query) {
                $query->select('id', 'kendaraan_id', 'nama_pengemudi')->orderByDesc('id');
            },
        ])->whereNotNull('plat_nomor')
            ->orderBy('plat_nomor')
            ->get(['id', 'perusahaan_id', 'plat_nomor']);
    }

    private function pengemudiTerbaru(int $kendaraanId)
    {
        return Pengemudi::where('kendaraan_id', $kendaraanId)->orderByDesc('id');
    }

    private function validatedData(Request $request)
    {
        $requestData = $request->validate([
            'plat_nomor' => [
                'required',
                'string',
                Rule::exists('kendaraans', 'plat_nomor'),
            ],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'waktu' => ['nullable', 'date'],
            'peran_dalam_kejadian' => [
                'nullable',
                Rule::in([
                    'Sebagai Penyebab Kecelakaan',
                    'Sebagai Korban',
                    'Tidak Ada',
                ]),
            ],
            'kendaraan_terlibat' => ['nullable', 'numeric', Rule::in(['0.00', '0.30', '0.60', '0.90', '1.20', '1.50', '1.80', '2.25'])],
            'status_meninggal_dunia' => ['nullable', 'integer', Rule::in([0, 1, 2, 3])],
            'status_luka_berat' => ['nullable', 'numeric', Rule::in(['0.0', '0.5', '1.0', '1.5'])],
            'status_luka_ringan' => ['nullable', 'numeric', Rule::in(['0.00', '0.25', '0.50', '0.75'])],
            'tingkat_kerusakan_kendaraan' => [
                'nullable',
                Rule::in([
                    'Tidak Ada',
                    'Body Lecet/ Penyok',
                    'Body Retak/ Patah',
                    'Chasis Terdorong',
                    'Chasis Retak/ Patah',
                    'Kerusakan <30%',
                    'Kerusakan <70%',
                    'Rusak Berat',
                ]),
            ],
            'waktu_penyelesaian_kecelakaan' => [
                'nullable',
                'numeric',
                Rule::in(['0.00', '0.30', '0.60', '0.90', '1.20', '1.50', '1.80', '2.25']),
            ],
        ], [
            'peran_dalam_kejadian.in' => 'Peran dalam kejadian tidak valid.',
            'kendaraan_terlibat.in' => 'Kategori kendaraan yang terlibat tidak valid.',
            'status_meninggal_dunia.in' => 'Kategori status meninggal dunia tidak valid.',
            'status_luka_berat.in' => 'Kategori status luka berat tidak valid.',
            'status_luka_ringan.in' => 'Kategori status luka ringan tidak valid.',
            'tingkat_kerusakan_kendaraan.in' => 'Tingkat kerusakan kendaraan tidak valid.',
            'waktu_penyelesaian_kecelakaan.in' => 'Kategori waktu penyelesaian kecelakaan tidak valid.',
        ]);

        $requestData['peran_dalam_kejadian'] = $requestData['peran_dalam_kejadian'] ?? 'Tidak Ada';
        $requestData['kendaraan_terlibat'] = number_format(
            (float) ($requestData['kendaraan_terlibat'] ?? 0),
            2,
            '.',
            ''
        );
        $requestData['status_meninggal_dunia'] = (int) ($requestData['status_meninggal_dunia'] ?? 0);
        $requestData['status_luka_berat'] = number_format(
            (float) ($requestData['status_luka_berat'] ?? 0),
            1,
            '.',
            ''
        );
        $requestData['status_luka_ringan'] = number_format(
            (float) ($requestData['status_luka_ringan'] ?? 0),
            2,
            '.',
            ''
        );
        $requestData['waktu_penyelesaian_kecelakaan'] = number_format(
            (float) ($requestData['waktu_penyelesaian_kecelakaan'] ?? 0),
            2,
            '.',
            ''
        );
        $requestData['skor_peran_dalam_kejadian'] =
            $requestData['peran_dalam_kejadian'] === 'Sebagai Penyebab Kecelakaan' ? 3 : 0;

        $damageScores = [
            'Tidak Ada' => '0.00',
            'Body Lecet/ Penyok' => '0.30',
            'Body Retak/ Patah' => '0.60',
            'Chasis Terdorong' => '0.90',
            'Chasis Retak/ Patah' => '1.20',
            'Kerusakan <30%' => '1.50',
            'Kerusakan <70%' => '1.80',
            'Rusak Berat' => '2.25',
        ];
        $requestData['tingkat_kerusakan_kendaraan'] =
            $requestData['tingkat_kerusakan_kendaraan'] ?? 'Tidak Ada';
        $requestData['skor_tingkat_kerusakan_kendaraan'] =
            $damageScores[$requestData['tingkat_kerusakan_kendaraan']];

        return $requestData;
    }
}
