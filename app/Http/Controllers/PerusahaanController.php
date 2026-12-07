<?php

namespace App\Http\Controllers;

use App\Charts\StatusSMKPAUChart;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use \App\Models\Perusahaan as Model;

class PerusahaanController extends Controller
{
    private $viewIndex = 'perusahaan_index';
    private $viewCreate = 'perusahaan_form';
    private $viewEdit = 'perusahaan_form';
    private $viewShow = 'perusahaan_show';
    private $routePrefix = 'perusahaan';

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, StatusSMKPAUChart $statusSMKPAUChart)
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
            'title' => 'Data Perusahaan',
            'statusSMKPAUChart' => $statusSMKPAUChart->build()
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
            'title' => 'Form Data Perusahaan',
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

            'nama_perusahaan' => ['required', 'string', 'max:100', Rule::unique('perusahaans', 'nama_perusahaan')],
            'alamat_perusahaan' => 'nullable',
            'nama_pemilik_perusahaan' => 'nullable',
            'nohp_perusahaan' => 'nullable',
            'email_perusahaan' => 'nullable',
            'no_izin_penyelenggara' => 'nullable|string|max:20',
            'status_smkpau_perusahaan' => 'nullable|integer|in:0,2,4',
        ], [
            'nama_perusahaan.unique' => 'Nama perusahaan sudah terdaftar.',
        ]);
        $requestData['status_smkpau_perusahaan'] = $requestData['status_smkpau_perusahaan'] ?? 4;
        $requestData['no_izin_penyelenggara'] = trim((string) ($requestData['no_izin_penyelenggara'] ?? '')) ?: null;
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
        return view('operator.' . $this->viewShow, [    
            'model' => Model::findOrFail($id),
            'title' => 'Detail Data Perusahaan',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
            $data = [
            'model' => Model::findOrFail($id),
            'method' => 'PUT',
            'route' => [$this->routePrefix . '.update', $id],
            'button' => 'UPDATE',
            'title' => 'Form Data Perusahaan',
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
        $user = \App\Models\Perusahaan::findOrFail($id);
        $requestData = $request->validate([

            'nama_perusahaan' => ['required', 'string', 'max:100', Rule::unique('perusahaans', 'nama_perusahaan')->ignore($user->id)],
            'alamat_perusahaan' => 'nullable',
            'nohp_perusahaan' => 'nullable',
            'nama_pemilik_perusahaan' => 'nullable',
            'email_perusahaan' => 'nullable',
            'no_izin_penyelenggara' => 'nullable|string|max:20',
            'status_smkpau_perusahaan' => 'nullable|integer|in:0,2,4',
        ], [
            'nama_perusahaan.unique' => 'Nama perusahaan sudah terdaftar.',
        ]);
        $requestData['status_smkpau_perusahaan'] = $requestData['status_smkpau_perusahaan'] ?? 4;
        $requestData['no_izin_penyelenggara'] = trim((string) ($requestData['no_izin_penyelenggara'] ?? '')) ?: null;
        $model = Model::findOrFail($id); 
        $model->update($requestData);
        $model->save();
        flash('Data berhasil diubah');
        return redirect()->route($this->routePrefix . '.index');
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
