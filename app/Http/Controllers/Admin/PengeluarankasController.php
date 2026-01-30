<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MstCabang;
use App\Models\MstTravel;
use App\Models\ServerLog;
use App\Models\TrKasTravel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengeluarankasController extends Controller
{
    protected $IDTravel;

    protected $MstCabang;

    protected $TrKasTravel;

    protected $ServerLog;

    protected $MstTravel;

    public function __construct(MstCabang $MstCabang, TrKasTravel $TrKasTravel, ServerLog $ServerLog, MstTravel $MstTravel)
    {
        $this->IDTravel = Auth::user()->IDTravel;
        $this->MstCabang = $MstCabang;
        $this->TrKasTravel = $TrKasTravel;
        $this->MstTravel = $MstTravel;
        $this->ServerLog = $ServerLog;
    }

    public function index()
    {
        $cabang = $this->MstCabang->where('IDTravel', $this->IDTravel)->get();

        return view('admin-page.pengeluarankas.index', [
            'menu' => 'Pengeluaran Operasional',
            'cabang' => $cabang,
        ]);
    }

    public function simpan(Request $request)
    {
        DB::beginTransaction();
        $Kredit = str_replace(',', '', $request->Kredit ?? '0');
        try {
            $transaksi = [
                'IDTravel' => $this->IDTravel,
                'NoTransaksi' => $this->TrKasTravel->generateIDTrx(),
                'TanggalTransaksi' => date('Y-m-d'),
                'JenisTransaksi' => 'BAYAR OPERASIONAL',
                'NamaPersonTransaksi' => Auth::user()->NamaLengkap ?? Auth::user()->UserName,
                'UraianTransaksi' => $request->UraianTransaksi,
                'Kredit' => $Kredit,
                'IDUserTransaksi' => Auth::user()->UserName,
                'IDCabang' => $request->IDCabang,
                'IsVerified' => 1,
            ];

            TrKasTravel::create($transaksi);

            $this->ServerLog->insertLog($this->IDTravel, 'Tambah', 'Pengeluaran Operasional');
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Berhasil menambah data',
                'redirect' => route('admin.pengeluarankas.index'),
                'pdfurl' => url('admin/Pengeluarankas/pdfpengeluarankas?trvl='.base64_encode($this->IDTravel).'&id='.base64_encode($transaksi['NoTransaksi'])),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function formatCurrency($number)
    {
        if (empty($number)) {
            return 'Rp 0';
        }

        return 'Rp '.number_format($number, 0, ',', '.');
    }

    public function pdfpengeluarankas(Request $request)
    {

        $data = $request->all();
        $data['IDTravel'] = base64_decode($data['trvl']);
        $data['NoTransaksi'] = base64_decode($data['id']);
        $travel = MstTravel::where('IDTravel', $data['IDTravel'])->first();
        $transaksi = TrKasTravel::where('NoTransaksi', $data['NoTransaksi'])->first();
        // dd($transaksi);
        $cabang = MstCabang::where('IDCabang', $transaksi->IDCabang)->first();
        $data_cetak = ['data_cetak' => [
            'Tanggal' => date_indo($transaksi->TanggalTransaksi) ?? '',
            'Cabang' => $cabang->NamaCabang ?? '',
            'Keterangan' => $transaksi->UraianTransaksi ?? null,
            'Nominal' => $this->formatCurrency($transaksi->Kredit ?? 0),
        ]];

        // dd($data_cetak);

        $data_cetak['travel'] = $travel ?? null;
        // dd($data_cetak);
        $pdf = Pdf::loadView('admin-page.pengeluarankas.cetak_pengeluaran_kas', $data_cetak)
            ->setPaper('A4', 'portrait');

        return $pdf->stream('pengeluaran_kas_'.md5($request->NoTransaksi).'.pdf');
    }
}
