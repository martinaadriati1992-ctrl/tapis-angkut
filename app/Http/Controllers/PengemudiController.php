<?php

namespace App\Http\Controllers;

use App\Models\Pengemudi as Model;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class PengemudiController extends Controller
{
    private const PENDIDIKAN_SCORES = [
        'Tidak Ada' => 2,
        'SD' => 0.5,
        'SMP' => 0.5,
        'SMA' => 1,
        'Sarjana' => 0,
    ];

    private $viewIndex = 'pengemudi_index';
    private $viewCreate = 'pengemudi_form';
    private $viewEdit = 'pengemudi_form';
    private $viewShow = 'pengemudi_show';
    private $routePrefix = 'pengemudi';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $models = Model::query();

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $simStatus = strtolower($search) === 'sesuai'
                ? 0
                : (strtolower($search) === 'tidak sesuai' ? 4 : null);
            $models->where(function ($query) use ($search, $simStatus) {
                $query->where('nama_pengemudi', 'like', '%' . $search . '%')
                    ->orWhere('sim', 'like', '%' . $search . '%');
                if ($simStatus !== null) {
                    $query->orWhere('sim', $simStatus);
                }
            });
        }

        $models = $models->orderBy('id')->paginate(20)->appends($request->query());

        return view('operator.' . $this->viewIndex, [
            'models' => $models,
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Pengemudi',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
            $data = [
            'model' => new Model(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'Form Data Pengemudi',
            'kendaraan' => Kendaraan::all(['id', 'perusahaan_id', 'nama_perusahaan', 'plat_nomor']),
        ];
        return view('operator.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StorePengemudiRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
            $requestData = $request->validate([
                'kendaraan_id' => ['required', 'exists:kendaraans,id'],
                'nama_pengemudi' => ['nullable', 'string', 'max:255'],
            'sim' => ['nullable', 'array', 'size:1'],
            'sim.*' => ['required', 'integer', 'in:0,4'],
            'pendidikan' => ['nullable', 'array', 'max:1'],
            'pendidikan.*' => ['required', 'in:Tidak Ada,SD,SMP,SMA,Sarjana'],
            'pelatihan' => ['nullable', 'array', 'size:1'],
            'pelatihan.*' => ['required', 'integer', 'in:0,1,2,3'],
            'sk_jiwa_rohani' => ['nullable', 'array', 'size:1'],
            'sk_jiwa_rohani.*' => ['required', 'numeric', 'in:0,1.5,3'],
        ], [
            'sim.size' => 'Pilih satu status SIM saja.',
            'sim.*.integer' => 'Nilai status SIM harus 0 atau 4.',
            'sim.*.in' => 'Status SIM yang dipilih tidak valid.',
            'pendidikan.max' => 'Pilih satu jenjang pendidikan saja.',
            'pendidikan.*.in' => 'Jenjang pendidikan yang dipilih tidak valid.',
            'pelatihan.size' => 'Pilih tepat satu status pelatihan.',
            'pelatihan.*.integer' => 'Nilai pelatihan harus 0, 1, 2, atau 3.',
            'pelatihan.*.in' => 'Status pelatihan yang dipilih tidak valid.',
            'sk_jiwa_rohani.size' => 'Pilih tepat satu status surat keterangan.',
            'sk_jiwa_rohani.*.in' => 'Nilai surat keterangan harus 0, 1.5, atau 3.',
        ]);

        $requestData = $this->applyMaximumScoreDefaults($requestData);
        $kendaraan = Kendaraan::findOrFail($requestData['kendaraan_id']);
        $requestData['perusahaan_id'] = $kendaraan->perusahaan_id;

        Model::create($requestData);
        flash('Data berhasil disimpan');
        return redirect()->route($this->routePrefix . '.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pengemudi  $pengemudi
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $model = Model::with(['kendaraan', 'perusahaan'])->findOrFail($id);
        return view('operator.' . $this->viewShow, [
            'model' => $model,
            'title' => 'Detail Data Pengemudi',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pengemudi  $pengemudi
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $model = Model::findOrFail($id);
        $data = [
            'model' => $model,
            'method' => 'PUT',
            'route' => [$this->routePrefix . '.update', $id],
            'button' => 'UPDATE',
            'title' => 'Form Data Pengemudi',
            'kendaraan' => Kendaraan::all(['id', 'perusahaan_id', 'nama_perusahaan', 'plat_nomor']),
        ];
        return view('operator.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdatePengemudiRequest  $request
     * @param  \App\Models\Pengemudi  $pengemudi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $model = Model::findOrFail($id);
        $requestData = $request->validate([
            'kendaraan_id' => ['required', 'exists:kendaraans,id'],
            'nama_pengemudi' => ['nullable', 'string', 'max:255'],
            'sim' => ['nullable', 'array', 'size:1'],
            'sim.*' => ['required', 'integer', 'in:0,4'],
            'pendidikan' => ['nullable', 'array', 'max:1'],
            'pendidikan.*' => ['required', 'in:Tidak Ada,SD,SMP,SMA,Sarjana'],
            'pelatihan' => ['nullable', 'array', 'size:1'],
            'pelatihan.*' => ['required', 'integer', 'in:0,1,2,3'],
            'sk_jiwa_rohani' => ['nullable', 'array', 'size:1'],
            'sk_jiwa_rohani.*' => ['required', 'numeric', 'in:0,1.5,3'],
        ], [
            'sim.size' => 'Pilih satu status SIM saja.',
            'sim.*.integer' => 'Nilai status SIM harus 0 atau 4.',
            'sim.*.in' => 'Status SIM yang dipilih tidak valid.',
            'pendidikan.max' => 'Pilih satu jenjang pendidikan saja.',
            'pendidikan.*.in' => 'Jenjang pendidikan yang dipilih tidak valid.',
            'pelatihan.size' => 'Pilih tepat satu status pelatihan.',
            'pelatihan.*.integer' => 'Nilai pelatihan harus 0, 1, 2, atau 3.',
            'pelatihan.*.in' => 'Status pelatihan yang dipilih tidak valid.',
            'sk_jiwa_rohani.size' => 'Pilih tepat satu status surat keterangan.',
            'sk_jiwa_rohani.*.in' => 'Nilai surat keterangan harus 0, 1.5, atau 3.',
        ]);

        $requestData = $this->applyMaximumScoreDefaults($requestData);
        $kendaraan = Kendaraan::findOrFail($requestData['kendaraan_id']);
        $requestData['perusahaan_id'] = $kendaraan->perusahaan_id;

        $model->update($requestData);
        flash('Data berhasil diubah');
        return redirect()->route($this->routePrefix . '.index');
    }

    private function applyMaximumScoreDefaults(array $requestData): array
    {
        $requestData['sim'] = (int) ($requestData['sim'][0] ?? 4);
        $requestData['pendidikan_label'] = $requestData['pendidikan'][0] ?? 'Tidak Ada';
        $requestData['pendidikan'] = self::PENDIDIKAN_SCORES[$requestData['pendidikan_label']];
        $requestData['pelatihan'] = (int) ($requestData['pelatihan'][0] ?? 3);
        $requestData['sk_jiwa_rohani'] = (float) ($requestData['sk_jiwa_rohani'][0] ?? 3);

        return $requestData;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Pengemudi  $pengemudi
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $model = Model::findOrFail($id);
        $model->delete();
        flash('Data berhasil dihapus');
        return back();
    }
}
