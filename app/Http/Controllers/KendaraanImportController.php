<?php

namespace App\Http\Controllers;

use App\Imports\KendaraanImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Excel as ExcelReader;
use Maatwebsite\Excel\Facades\Excel;

class KendaraanImportController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'template' => ['required', 'file', 'mimes:xlsx,xls'],
        ]);

        $uploadedFile = $request->file('template');
        $filePath = $uploadedFile->getPathname();
        $extension = strtolower($uploadedFile->getClientOriginalExtension());

        if (!in_array($extension, ['xlsx', 'xls'], true)) {
            throw ValidationException::withMessages([
                'template' => 'Gunakan file Excel dengan ekstensi .xlsx atau .xls.',
            ]);
        }

        if (!$uploadedFile->isValid() || $filePath === '' || !is_file($filePath) || !is_readable($filePath)) {
            throw ValidationException::withMessages([
                'template' => 'File Excel tidak dapat dibaca. Silakan pilih ulang file.',
            ]);
        }

        $readerType = $extension === 'xlsx' ? ExcelReader::XLSX : ExcelReader::XLS;
        $importPath = 'imports/' . Str::uuid() . '.' . $extension;
        $stream = fopen($filePath, 'rb');

        if ($stream === false) {
            throw ValidationException::withMessages([
                'template' => 'File Excel tidak dapat dibaca. Silakan pilih ulang file.',
            ]);
        }

        try {
            if (!Storage::disk('local')->put($importPath, $stream)) {
                throw new \RuntimeException('File Excel gagal disalin ke penyimpanan sementara.');
            }
        } finally {
            fclose($stream);
        }

        $readOnly = config('excel.imports.read_only', true);
        config(['excel.imports.read_only' => false]);

        try {
            Excel::import(new KendaraanImport, $importPath, 'local', $readerType);
        } finally {
            config(['excel.imports.read_only' => $readOnly]);
            Storage::disk('local')->delete($importPath);
        }

        flash('Data kendaraan berhasil diimport.');

        return back();
    }
}
