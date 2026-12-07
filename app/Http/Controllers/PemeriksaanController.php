<?php

namespace App\Http\Controllers;

use App\Models\Pengemudi;
use App\Models\Perusahaan;
use App\Models\Pemeriksaan as Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PemeriksaanController extends Controller
{
    private $viewIndex = 'pemeriksaan_index';
    private $viewCreate = 'pemeriksaan_form';
    private $viewEdit = 'pemeriksaan_form';
    private $viewShow = 'pemeriksaan_show';
    private $routePrefix = 'pemeriksaan';

    public function index(Request $request)
    {
        $models = Model::with(['perusahaan', 'kendaraan', 'pengemudi', 'kecelakaan']);

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $models->whereHas('kendaraan', function ($kendaraanQuery) use ($search) {
                $kendaraanQuery->where('plat_nomor', 'like', '%' . $search . '%');
            });
        }

        $models = $models->orderBy('id')->paginate(20)->appends($request->query());

        return view('operator.' . $this->viewIndex, [
            'models' => $models,
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Pemeriksaan',
        ]);
    }

    public function create()
    {
        return view('operator.' . $this->viewCreate, [
            'model' => new Model(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'Form Data Pemeriksaan',
            'kendaraanPengemudi' => $this->kendaraanPengemudiOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $requestData = $this->validatedData($request);

        Model::create($requestData);
        flash('Data berhasil disimpan');

        return redirect()->route($this->routePrefix . '.index');
    }

    public function show($id)
    {
        $model = Model::with(['perusahaan', 'kendaraan', 'pengemudi', 'kecelakaan'])
            ->findOrFail($id);

        return view('operator.' . $this->viewShow, [
            'model' => $model,
            'title' => 'Detail Data Pemeriksaan',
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
            'title' => 'Form Data Pemeriksaan',
            'kendaraanPengemudi' => $this->kendaraanPengemudiOptions(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $model = Model::findOrFail($id);
        $requestData = $this->validatedData($request);

        $model->update($requestData);
        flash('Data berhasil diubah');

        return redirect()->route($this->routePrefix . '.index');
    }

    public function destroy($id)
    {
        Model::findOrFail($id)->delete();
        flash('Data berhasil dihapus');

        return back();
    }

    private function kendaraanPengemudiOptions()
    {
        return Pengemudi::with([
            'kendaraan:id,perusahaan_id,nama_perusahaan,plat_nomor',
            'kendaraan.perusahaan:id,nama_perusahaan',
            'kendaraan.inspeksiTerbaru:inspeksis.id,inspeksis.kendaraan_id,inspeksis.sanksi_label',
            'kendaraan.kecelakaanTerbaru:kecelakaans.id,kecelakaans.kendaraan_id,kecelakaans.lokasi,kecelakaans.waktu',
        ])->whereNotNull('pengemudis.perusahaan_id')
            ->whereHas('kendaraan', function ($query) {
                $query->whereColumn('kendaraans.perusahaan_id', 'pengemudis.perusahaan_id')
                    ->whereHas('perusahaan');
            })
            ->orderBy('nama_pengemudi')
            ->get(['id', 'kendaraan_id', 'nama_pengemudi']);
    }

    private function validatedData(Request $request)
    {
        $requestData = $request->validate([
            'pengemudi_id' => ['required', 'integer', Rule::exists('pengemudis', 'id')],
            'status_penutupan' => ['nullable', 'array', 'max:1'],
            'status_penutupan.*' => ['required', 'numeric', Rule::in([0, 2.5, 5])],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $pengemudi = Pengemudi::with('kendaraan')->findOrFail($requestData['pengemudi_id']);
        $kendaraan = $pengemudi->kendaraan;
        $perusahaanValid = $kendaraan !== null
            && $kendaraan->perusahaan_id !== null
            && (string) $pengemudi->perusahaan_id === (string) $kendaraan->perusahaan_id
            && Perusahaan::whereKey($kendaraan->perusahaan_id)->exists();

        if (!$perusahaanValid) {
            throw ValidationException::withMessages([
                'pengemudi_id' => 'Kendaraan dan perusahaan yang terkait dengan pengemudi harus valid.',
            ]);
        }

        $requestData['kendaraan_id'] = $kendaraan->id;
        $requestData['pengemudi_id'] = $pengemudi->id;
        $requestData['perusahaan_id'] = $kendaraan->perusahaan_id;
        $requestData['status_penutupan'] = (float) ($requestData['status_penutupan'][0] ?? 5);

        return $requestData;
    }
}
