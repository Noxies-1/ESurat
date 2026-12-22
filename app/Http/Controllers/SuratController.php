<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class SuratController extends Controller
{
    public function pdf(PengajuanSurat $pengajuan)
    {
        $user = auth()->user();
        $boleh = $user->role === 'warga'
            ? $pengajuan->penduduk_id === $user->penduduk_id
            : in_array($user->role, ['operator', 'sekdes', 'kades']);
        abort_unless($boleh, 403);
        abort_unless($pengajuan->status === 'selesai' && $pengajuan->nomor_surat, 404);

        $qr = (new Builder(writer: new PngWriter(), data: route('verifikasi', $pengajuan->token_verifikasi), size: 300, margin: 5))
            ->build()->getDataUri();

        return Pdf::loadView('surat.pdf', ['p' => $pengajuan, 'd' => $pengajuan->data_tambahan, 'qr' => $qr])
            ->setPaper('a4')->stream("surat-{$pengajuan->id}.pdf");
    }

    public function verifikasi(string $token)
    {
        $p = PengajuanSurat::with('jenis')->where('token_verifikasi', $token)->where('status', 'selesai')->first();

        return view('surat.verifikasi', ['p' => $p]);
    }
}
