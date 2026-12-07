<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\Kendaraan as Model;
use App\Models\Perusahaan;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class KendaraanController extends Controller
{
    private $viewIndex = 'kendaraan_index';
    private $viewCreate = 'kendaraan_form';
    private $viewEdit = 'kendaraan_form';
    private $viewShow = 'kendaraan_show';
    private $routePrefix = 'kendaraan';

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->filled('q')) {
            $models = Model::search($request->q)
                ->reorder('id')
                ->paginate(20);
        } else {
            $models = Model::orderBy('id')
                ->paginate(20);
        }

        return view('operator.' . $this->viewIndex, [
            'models' => $models,
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Kendaraan',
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
            'title' => 'Form Data Kendaraan',
            'fotoKendaraanUrl' => null,
            'perusahaan' => Perusahaan::all(['id', 'nama_perusahaan', 'alamat_perusahaan', 'status_smkpau_perusahaan']),
        ];
        return view('operator.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'perusahaan_id' => ['nullable', 'exists:perusahaans,id'],
            'foto_kendaraan' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5000'],
            'plat_nomor' => ['required', 'string', 'max:20', 'unique:kendaraans,plat_nomor'],
            'no_rangka' => ['nullable', 'string', 'max:25', 'unique:kendaraans,no_rangka'],
            'merek_kendaraan' => ['nullable', 'string', 'max:25'],
            'no_mesin' => ['nullable', 'string', 'max:25', 'unique:kendaraans,no_mesin'],
            'jenis_kendaraan' => ['nullable', 'in:0.5,1,1.5,2.5'],
            'umur_kendaraan' => ['nullable', 'in:0,1.5,2.5,3.5'],
            'trayek' => ['nullable', 'in:1,2.5,4'],
            'tanggal_akhir_kps' => ['required_unless:status_kps,Tidak Ada', 'nullable', 'date_format:Y-m-d'],
            'tanggal_akhir_blue' => ['required_unless:status_blue,Tidak Ada', 'nullable', 'date_format:Y-m-d'],
            'status_kps' => ['nullable', Rule::in([
                'Tidak Ada',
                '>30 hari keterlambatan',
                '>15 hari keterlambatan',
                '0 hari keterlambatan',
                '0',
                '5',
                '10',
            ])],
            'status_blue' => ['nullable', Rule::in([
                'Tidak Ada',
                '>30 hari keterlambatan',
                '>15 hari keterlambatan',
                '0 hari keterlambatan',
                '0',
                '5',
                '10',
            ])],
            'service' => ['nullable', 'in:0,1,2,3,3.5,4'],
            'jarak_tempuh' => ['nullable', 'in:1,1.5,2,2.5,3,3.5,4'],
            'domisili' => ['nullable', 'string', 'max:20'],
        ], [
            'plat_nomor.unique' => 'Plat nomor sudah terdaftar.',
            'status_kps.in' => 'Status KPS harus sesuai dengan pilihan yang tersedia.',
            'status_blue.in' => 'Status Blu-E harus sesuai dengan pilihan yang tersedia.',
            'tanggal_akhir_kps.required_unless' => 'Tanggal akhir KPS wajib diisi jika Status KPS bukan Tidak Ada.',
            'tanggal_akhir_blue.required_unless' => 'Tanggal akhir Blu-E wajib diisi jika Status Blu-E bukan Tidak Ada.',
            'tanggal_akhir_kps.date_format' => 'Tanggal akhir KPS harus berformat YYYY-MM-DD.',
            'tanggal_akhir_blue.date_format' => 'Tanggal akhir Blu-E harus berformat YYYY-MM-DD.',
        ]);
        $requestData = $this->applyMaximumScoreDefaults($requestData);

        $fotoKendaraan = $request->file('foto_kendaraan');
        if ($fotoKendaraan !== null && $fotoKendaraan->getError() !== UPLOAD_ERR_NO_FILE) {
            $requestData['foto_kendaraan'] = $this->storeFotoKendaraan($fotoKendaraan);
        }

        $perusahaanId = $requestData['perusahaan_id'] ?? null;
        $perusahaan = $perusahaanId !== null ? Perusahaan::findOrFail($perusahaanId) : null;
        $requestData['nama_perusahaan'] = $perusahaan ? $perusahaan->nama_perusahaan : null;
        $requestData['alamat_perusahaan'] = $perusahaan ? $perusahaan->alamat_perusahaan : null;
        $requestData['status_smkpau_perusahaan'] = $perusahaan ? $perusahaan->status_smkpau_perusahaan : null;

        Model::create($requestData);
        flash('Data berhasil disimpan');
        return redirect()->route($this->routePrefix . '.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $model = Model::with('perusahaan')->findOrFail($id);
        return view('operator.' . $this->viewShow, [
            'model' => $model,
            'fotoKendaraanUrl' => $model->foto_kendaraan
                ? $this->fotoKendaraanUrl($model)
                : null,
            'title' => 'Detail Data Kendaraan',
        ]);
    }

    public function foto($id)
    {
        $model = Model::findOrFail($id);

        if (!$model->foto_kendaraan) {
            abort(404);
        }

        $path = $this->fotoKendaraanPublicPath($model->foto_kendaraan);
        if (
            strpos($path, 'kendaraan/') !== 0
            || strpos($path, '..') !== false
            || strpos($path, '\\') !== false
            || strpos($path, ':') !== false
            || !Storage::disk('public')->exists($path)
        ) {
            abort(404);
        }

        return Storage::disk('public')->response($path);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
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
            'title' => 'Form Data Kendaraan',
            'fotoKendaraanUrl' => $model->foto_kendaraan
                ? $this->fotoKendaraanUrl($model)
                : null,
            'perusahaan' => Perusahaan::all(['id', 'nama_perusahaan', 'alamat_perusahaan', 'status_smkpau_perusahaan']),
        ];
        return view('operator.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $model = Model::findOrFail($id);

        $requestData = $request->validate([
            'perusahaan_id' => ['nullable', 'exists:perusahaans,id'],
            'foto_kendaraan' => 'nullable|image|mimes:jpg,jpeg,png|max:5000',
            'plat_nomor' => ['required', 'string', 'max:20', Rule::unique('kendaraans', 'plat_nomor')->ignore($model->id)],
            'merek_kendaraan' => ['nullable', 'string', 'max:25'],
            'no_rangka' => ['nullable', 'string', 'max:25', Rule::unique('kendaraans', 'no_rangka')->ignore($model->id)],
            'no_mesin' => ['nullable', 'string', 'max:25', Rule::unique('kendaraans', 'no_mesin')->ignore($model->id)],
            'jenis_kendaraan' => ['nullable', 'in:0.5,1,1.5,2.5'],
            'umur_kendaraan' => ['nullable', 'in:0,1.5,2.5,3.5'],
            'trayek' => ['nullable', 'in:1,2.5,4'],
            'tanggal_akhir_kps' => ['required_unless:status_kps,Tidak Ada', 'nullable', 'date_format:Y-m-d'],
            'tanggal_akhir_blue' => ['required_unless:status_blue,Tidak Ada', 'nullable', 'date_format:Y-m-d'],
            'status_kps' => ['nullable', Rule::in([
                'Tidak Ada',
                '>30 hari keterlambatan',
                '>15 hari keterlambatan',
                '0 hari keterlambatan',
                '0',
                '5',
                '10',
            ])],
            'status_blue' => ['nullable', Rule::in([
                'Tidak Ada',
                '>30 hari keterlambatan',
                '>15 hari keterlambatan',
                '0 hari keterlambatan',
                '0',
                '5',
                '10',
            ])],
            'service' => ['nullable', 'in:0,1,2,3,3.5,4'],
            'jarak_tempuh' => ['nullable', 'in:1,1.5,2,2.5,3,3.5,4'],
            'domisili' => ['nullable', 'string', 'max:20'],
        ], [
            'plat_nomor.unique' => 'Plat nomor sudah terdaftar.',
            'status_kps.in' => 'Status KPS harus sesuai dengan pilihan yang tersedia.',
            'status_blue.in' => 'Status Blu-E harus sesuai dengan pilihan yang tersedia.',
            'tanggal_akhir_kps.required_unless' => 'Tanggal akhir KPS wajib diisi jika Status KPS bukan Tidak Ada.',
            'tanggal_akhir_blue.required_unless' => 'Tanggal akhir Blu-E wajib diisi jika Status Blu-E bukan Tidak Ada.',
            'tanggal_akhir_kps.date_format' => 'Tanggal akhir KPS harus berformat YYYY-MM-DD.',
            'tanggal_akhir_blue.date_format' => 'Tanggal akhir Blu-E harus berformat YYYY-MM-DD.',
        ]);
        $requestData = $this->applyMaximumScoreDefaults($requestData);

        $fotoLama = $model->foto_kendaraan;
        $fotoBaru = null;
        $fotoKendaraan = $request->file('foto_kendaraan');
        if ($fotoKendaraan !== null && $fotoKendaraan->getError() !== UPLOAD_ERR_NO_FILE) {
            $fotoBaru = $this->storeFotoKendaraan($fotoKendaraan);
            $requestData['foto_kendaraan'] = $fotoBaru;
        }

        if (array_key_exists('perusahaan_id', $requestData)) {
            $perusahaanId = $requestData['perusahaan_id'];
            $perusahaan = $perusahaanId !== null ? Perusahaan::findOrFail($perusahaanId) : null;
            $requestData['nama_perusahaan'] = $perusahaan ? $perusahaan->nama_perusahaan : null;
            $requestData['alamat_perusahaan'] = $perusahaan ? $perusahaan->alamat_perusahaan : null;
            $requestData['status_smkpau_perusahaan'] = $perusahaan ? $perusahaan->status_smkpau_perusahaan : null;
        }

        $model->update($requestData);
        if ($fotoBaru !== null && $fotoLama !== null) {
            Storage::disk('public')->delete($this->fotoKendaraanPublicPath($fotoLama));
        }
        flash('Data berhasil diubah');
        return redirect()->route($this->routePrefix . '.index');
    }

    private function applyMaximumScoreDefaults(array $requestData): array
    {
        foreach ([
            'jenis_kendaraan' => '2.5',
            'umur_kendaraan' => '3.5',
            'trayek' => '4',
            'status_kps' => 'Tidak Ada',
            'status_blue' => 'Tidak Ada',
            'service' => '4',
            'jarak_tempuh' => '4',
        ] as $field => $default) {
            $requestData[$field] = $requestData[$field] ?? $default;
        }

        return $requestData;
    }

    private function fotoKendaraanPublicPath($path)
    {
        return strpos($path, 'public/') === 0 ? substr($path, 7) : $path;
    }

    private function storeFotoKendaraan(UploadedFile $fotoKendaraan)
    {
        $filePath = $fotoKendaraan->getPathname();
        if (!$fotoKendaraan->isValid() || $filePath === '' || !is_file($filePath) || !is_readable($filePath)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'foto_kendaraan' => 'Foto kendaraan tidak dapat dibaca. Silakan pilih ulang file.',
            ]);
        }

        $fotoPath = 'kendaraan/' . $fotoKendaraan->hashName();
        $stream = fopen($filePath, 'r');
        if ($stream === false) {
            throw new \RuntimeException('Foto kendaraan gagal dibuka untuk disimpan.');
        }

        try {
            $stored = Storage::disk('public')->put($fotoPath, $stream);
        } finally {
            fclose($stream);
        }

        if (!$stored) {
            throw new \RuntimeException('Foto kendaraan gagal disimpan.');
        }

        return $fotoPath;
    }

    private function fotoKendaraanUrl(Model $model)
    {
        return route('kendaraan.foto', $model->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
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
