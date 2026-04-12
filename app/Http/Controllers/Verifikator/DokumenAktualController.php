<?php

namespace App\Http\Controllers\Verifikator;

use App\Http\Controllers\Controller;
use App\Models\DokumenAktual;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class DokumenAktualController extends Controller
{
    // download dokumen asli yang diupload user
    public function download($id)
    {
        $dokumen = DokumenAktual::findOrFail($id);

        // nama_file_aktual sudah berisi path lengkap: "dokumen_aktual/namafile.pdf"
        $filePath = $dokumen->nama_file_aktual;

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File tidak ditemukan. Mungkin file belum diupload atau sudah dihapus.');
        }

        $fullPath  = Storage::disk('public')->path($filePath);
        $fileName  = basename($filePath);
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $mimeTypes = [
            'pdf'  => 'application/pdf',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'doc'  => 'application/msword',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'xls'  => 'application/vnd.ms-excel',
        ];

        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';

        return Response::download($fullPath, $fileName, ['Content-Type' => $mimeType]);
    }

    // view/preview dokumen di browser
    public function view($id)
    {
        $dokumen = DokumenAktual::findOrFail($id);

        $filePath = $dokumen->nama_file_aktual;

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File tidak ditemukan.');
        }

        $fullPath  = Storage::disk('public')->path($filePath);
        $fileName  = basename($filePath);
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // docx: konversi ke HTML untuk preview di browser
        if ($extension === 'docx') {
            return $this->previewDocx($fullPath, $fileName);
        }

        $mimeTypes = [
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
        ];

        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';

        return Response::file($fullPath, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    // preview docx sebagai HTML
    private function previewDocx($fullPath, $fileName)
    {
        try {
            $phpWord   = \PhpOffice\PhpWord\IOFactory::load($fullPath);
            $htmlWriter = new \PhpOffice\PhpWord\Writer\HTML($phpWord);

            ob_start();
            $htmlWriter->save('php://output');
            $htmlContent = ob_get_clean();

            $html = '<!DOCTYPE html><html><head>
                <meta charset="UTF-8">
                <title>' . htmlspecialchars($fileName) . '</title>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; padding: 40px;
                           max-width: 800px; margin: 0 auto; background: #f5f5f5; }
                    .doc { background: white; padding: 60px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                           border-radius: 8px; }
                    table { border-collapse: collapse; width: 100%; margin: 1em 0; }
                    td, th { border: 1px solid #ddd; padding: 8px; }
                    th { background: #f2f2f2; }
                </style>
            </head><body><div class="doc">' . $htmlContent . '</div></body></html>';

            return response($html, 200)->header('Content-Type', 'text/html; charset=UTF-8');

        } catch (\Exception $e) {
            // fallback: tampilkan link download jika preview gagal
            $downloadUrl = route('verifikator.dokumen-aktual.download',
                request()->route('id'));

            return response('<!DOCTYPE html><html><head><meta charset="UTF-8">
                <title>Preview Tidak Tersedia</title>
                <style>body{font-family:Arial;display:flex;align-items:center;
                justify-content:center;height:100vh;margin:0;background:#f5f5f5;}
                .box{background:#fff;padding:40px;border-radius:12px;text-align:center;
                box-shadow:0 2px 12px rgba(0,0,0,0.1);}
                a{display:inline-block;margin-top:16px;padding:10px 24px;background:#b11217;
                color:#fff;border-radius:8px;text-decoration:none;}</style>
                </head><body><div class="box">
                <h3>Preview tidak tersedia untuk file ini</h3>
                <p>Silakan download file untuk membukanya.</p>
                <a href="' . $downloadUrl . '">⬇ Download File</a>
                </div></body></html>', 200)
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }
    }
}