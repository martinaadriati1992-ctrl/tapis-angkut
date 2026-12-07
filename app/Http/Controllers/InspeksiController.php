<?php

namespace App\Http\Controllers;

use App\Models\Inspeksi as Model;
use App\Models\Kendaraan;
use App\Models\Pengemudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InspeksiController extends Controller
{
    private $viewIndex = 'inspeksi_index';
    private $viewCreate = 'inspeksi_form';
    private $viewEdit = 'inspeksi_form';
    private $viewShow = 'inspeksi_show';
    private $routePrefix = 'inspeksi';

    public function index(Request $request)
    {
        $models = Model::with(['perusahaan', 'kendaraan', 'pengemudi']);

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $models->where(function ($query) use ($search) {
                $query->where('temuan', 'like', '%' . $search . '%')
                    ->orWhereHas('kendaraan', function ($kendaraanQuery) use ($search) {
                        $kendaraanQuery->where('plat_nomor', 'like', '%' . $search . '%');
                    });
            });
        }

        $models = $models->orderBy('id')->paginate(20)->appends($request->query());

        return view('operator.' . $this->viewIndex, [
            'models' => $models,
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Inspeksi',
        ]);
    }

    public function create()
    {
        return view('operator.' . $this->viewCreate, [
            'model' => new Model(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'Form Data Inspeksi',
            'kendaraan' => $this->kendaraanOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $requestData = $this->validatedData($request);
        $kendaraan = Kendaraan::findOrFail($requestData['kendaraan_id']);
        $requestData['perusahaan_id'] = $kendaraan->perusahaan_id;
        $requestData['pengemudi_id'] = $this->pengemudiTerbaru($kendaraan->id)->value('id');

        Model::create($requestData);
        flash('Data berhasil disimpan');

        return redirect()->route($this->routePrefix . '.index');
    }

    public function show($id)
    {
        $model = Model::with(['perusahaan', 'kendaraan', 'pengemudi'])
            ->findOrFail($id);

        return view('operator.' . $this->viewShow, [
            'model' => $model,
            'title' => 'Detail Data Inspeksi',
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
            'title' => 'Form Data Inspeksi',
            'kendaraan' => $this->kendaraanOptions(),
        ]);
    }

    public function update(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $model = Model::whereKey($id)->lockForUpdate()->firstOrFail();
            $requestData = $this->validatedData($request);
            $kendaraan = Kendaraan::findOrFail($requestData['kendaraan_id']);
            $requestData['perusahaan_id'] = $kendaraan->perusahaan_id;
            $requestData['pengemudi_id'] = $this->pengemudiTerbaru($kendaraan->id)->value('id');

            $model->update($requestData);
        });

        flash('Data berhasil diubah');

        return redirect()->route($this->routePrefix . '.index');
    }

    public function destroy($id)
    {
        Model::findOrFail($id)->delete();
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
        ])->orderBy('plat_nomor')
            ->get(['id', 'perusahaan_id', 'plat_nomor']);
    }

    private function pengemudiTerbaru(int $kendaraanId)
    {
        return Pengemudi::where('kendaraan_id', $kendaraanId)->orderByDesc('id');
    }

    private function validatedData(Request $request)
    {
        $rules = [
            'kendaraan_id' => ['required', 'integer', Rule::exists('kendaraans', 'id')],
            'temuan' => ['nullable', 'string', 'max:255', Rule::in(array_keys(Model::TEMUAN_SCORES))],
            'inspeksi_label' => ['nullable', 'string', 'max:100', Rule::in([
                'Tidak Pernah Inspeksi',
                '< Jadwal Keberangkatan/ Kedatangan',
                '> Jadwal Keberangkatan/ Kedatangan',
                'Setiap Keberangkatan/ Kedatangan',
            ])],
            'sanksi_label' => ['nullable', 'string', Rule::in(array_keys(Model::SANKSI_SCORES))],
        ];

        $requestData = $request->validate($rules);
        $requestData['temuan'] = $requestData['temuan'] ?? 'Pelanggaran Berat';
        $requestData['inspeksi_label'] = $requestData['inspeksi_label'] ?? 'Tidak Pernah Inspeksi';
        $requestData['sanksi_label'] = $requestData['sanksi_label'] ?? 'Tilang dan Dilarang Operasional';

        return $requestData;
    }
}
