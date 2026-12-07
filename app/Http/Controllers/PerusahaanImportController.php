<?php

namespace App\Http\Controllers;

use App\Imports\PerusahaanImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Excel as ExcelReader;
use Maatwebsite\Excel\Facades\Excel;

class PerusahaanImportController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $request->validate([
            'template' => 'required|file|mimes:xlsx,xls',
        ]);

        $uploadedFile = $request->file('template');
        $filePath = $uploadedFile->getPathname();

        if (!$uploadedFile->isValid() || $filePath === '' || !is_file($filePath) || !is_readable($filePath)) {
            throw ValidationException::withMessages([
                'template' => 'File Excel tidak dapat dibaca. Silakan pilih ulang file.',
            ]);
        }

        $extension = strtolower($uploadedFile->getClientOriginalExtension());
        $readerType = $extension === 'xlsx'
            ? ExcelReader::XLSX
            : ExcelReader::XLS;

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

        try {
            Excel::import(new PerusahaanImport, $importPath, 'local', $readerType);
        } finally {
            Storage::disk('local')->delete($importPath);
        }

        flash('Data perusahaan berhasil diimport.');

        return back();
    }
}
