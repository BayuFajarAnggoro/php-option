<?php

namespace App\Http\Controllers\Admin\Tagihan;

use App\Models\MstPaket;
use App\Models\MstCabang;
use App\Models\MstTravel;
use App\Models\ServerLog;
use App\Models\JamaahPaket;
use App\Models\TrKasTravel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class TerimabayarController extends Controller
{
    protected $IDTravel;
    protected $MstTravel;
    protected $MstPaket;
    protected $MstCabang;
    protected $JamaahPaket;
    protected $TrKasTravel;
    protected $ServerLog;

    public function __construct(
        MstTravel $MstTravel,
        MstPaket $MstPaket,
        MstCabang $MstCabang,
        JamaahPaket $JamaahPaket,
        TrKasTravel $TrKasTravel,
        ServerLog $ServerLog
    ) {
        $this->IDTravel = Auth::user()->IDTravel ?? null;
        $this->MstTravel = $MstTravel;
        $this->MstPaket = $MstPaket;
        $this->MstCabang = $MstCabang;
        $this->JamaahPaket = $JamaahPaket;
        $this->TrKasTravel = $TrKasTravel;
        $this->ServerLog = $ServerLog;
    }

    public function index(Request $request)
    {
        $IDTravel = $request->query('travel');
        $IDPaket = $request->query('paket');
        $IDCabang = $request->query('cabang');
        $NoInvoice = $request->query('inv');

        if (!empty($NoInvoice)) {
            $jamaahpaket = $this->JamaahPaket->getJoinAll(['NoInvoice' => $NoInvoice]);
        } elseif (!empty($IDPaket) && !empty($IDTravel) && !empty($IDCabang)) {
            $jamaahpaket = $this->JamaahPaket->getJoinAll([
                'jamaahpaket.IDTravel' => $IDTravel,
                'jamaahpaket.IDPaket' => $IDPaket,
                'jamaahpaket.IDCabang' => $IDCabang,
                'NoInvoice <>' => null
            ]);
        } else {
            $jamaahpaket = [];
        }

        $IDTravel = $IDTravel ?: ($jamaahpaket[0]->IDTravel ?? null);
        $IDPaket = $IDPaket ?: ($jamaahpaket[0]->IDPaket ?? null);
        $IDCabang = $IDCabang ?: ($jamaahpaket[0]->IDCabang ?? null);

        if (!empty($this->IDTravel)) {
            $paket = MstPaket::where(['IDTravel' => $IDTravel, 'IsAktif' => 1])->get();
            $cabang = MstCabang::where(['IDTravel' => $IDTravel, 'IsAktif' => 1])->get();
            $travel = MstTravel::where(['IsShow' => 1, 'IDTravel' => $this->IDTravel])->get();
            $invoice = $this->TrKasTravel->getNoInvoice(['IDTravel' => $this->IDTravel]);
            $menu = 'Fee Haromain';
        } else {
            $paket = MstPaket::where(['IsAktif' => 1])->get();
            $cabang = MstCabang::where(['IsAktif' => 1])->get();
            $travel = MstTravel::where(['IsShow' => 1])->get();
            $invoice = $this->TrKasTravel->getNoInvoice([]);
            $menu = 'Terima Bayar Travel';
        }

        return view('admin-page.tagihan.terimabayar', [
            'menu' => $menu,
            'travel' => $travel,
            'invoice' => $invoice,
            'NamaTravel' => $jamaahpaket[0]->NamaTravel ?? null,
            'NamaPaket' => $jamaahpaket[0]->NamaPaket ?? null,
            'tarif' => $jamaahpaket[0]->InfoTagihan ?? null,
            'NoInvoice' => $jamaahpaket[0]->NoInvoice ?? null,
            'IsPaid' => $jamaahpaket[0]->IsPaid ?? null,
            'IDTravel' => $IDTravel,
            'IDPaket' => $IDPaket,
            'IDCabang' => $IDCabang,
            'jamaah' => $jamaahpaket,
            'paket' => $paket,
            'cabang' => $cabang,
            'LevelID' => Auth::user()->LevelID ?? null,
            'bank' => $this->getBank(),
        ]);
    }

    private function getBank()
    {
        return [
            [
                "name" => "Bank Negara Indonesia (BNI)",
                "code" => "BNI",
            ],
            [
                "name" => "Bank Mandiri",
                "code" => "MANDIRI",
            ],
            [
                "name" => "Bank Rakyat Indonesia (BRI)",
                "code" => "BRI",
            ],
            [
                "name" => "Bank Syariah Indonesia (BSI)",
                "code" => "BSI",
            ],
            [
                "name" => "Bank Permata",
                "code" => "PERMATA",
            ],
        ];
    }

    public function simpan(Request $request)
    {
        $data = $request->all();
        $NoInvoice = $data['NoInvoice'] ?? null;

        $transaksi = [
            'TanggalTransaksi' => date('Y-m-d'),
            'IDUserTransaksi' => Auth::user()->UserName ?? null,
            'NamaPersonTransaksi' => Auth::user()->NamaLengkap ?? Auth::user()->UserName ?? null,
            'IsVerified' => 1,
        ];

        TrKasTravel::where('NoInvoice', $NoInvoice)->update($transaksi);

        $no = TrKasTravel::where('NoInvoice', $NoInvoice)->first();
        $NoTransaksi = $no->NoTransaksi ?? null;

        $jamaah = JamaahPaket::where('NoInvoice', $NoInvoice)->get();
        foreach ($jamaah as $value) {
            JamaahPaket::where(['NoInvoice' => $NoInvoice, 'IDPerson' => $value->IDPerson])->update([
                'IsPaid' => 1,
                'VerifyPaidUser' => Auth::user()->UserName ?? null,
                'VerifyPaidDate' => date('Y-m-d H:i:s'),
                'NoTransaksi' => $NoTransaksi
            ]);
        }

        $this->ServerLog->insertLog($NoInvoice, 'Bayar', 'Terima Bayar Tagihan Aplikasi');

        return response()->json(['status' => true, 'message' => 'Tagihan berhasil dibayar']);
    }

    public function invoice(Request $request)
    {
        $NoInvoice = $request->query('inv');

        $one_jamaah_paket = JamaahPaket::where('NoInvoice', $NoInvoice)->first();
        $travel = MstTravel::where('IDTravel', $one_jamaah_paket->IDTravel ?? null)->first();
        $paket = MstPaket::where('IDPaket', $one_jamaah_paket->IDPaket ?? null)->first();
        $jamaah_paket = $this->JamaahPaket->getJoinPerson(['NoInvoice' => $NoInvoice]);

        $jumlah_jamaah = count($jamaah_paket);

        $data = [
            'NamaTravel' => $travel->NamaTravel ?? null,
            'NamaPaket' => $paket->NamaPaket ?? null,
            'Alamat' => $travel->Alamat ?? null,
            'InfoTagihan' => number_format($one_jamaah_paket->InfoTagihan ?? 0, 0, ',', '.'),
            'NoInvoice' => $NoInvoice,
            'JamaahPaket' => $jamaah_paket,
            'JumlahJamaah' => $jumlah_jamaah,
            'Total' => number_format($jumlah_jamaah * ($one_jamaah_paket->InfoTagihan ?? 0), 0, ',', '.'),
        ];

        if (class_exists(Pdf::class)) {
            $pdf = Pdf::loadView('admin-page.tagihan.cetak_invoice', $data)->setPaper('A4', 'portrait');
            return $pdf->download($NoInvoice . '.pdf');
        }

        return view('admin-page.tagihan.cetak_invoice', $data);
    }

    public function getpaket(Request $request)
    {
        $IDTravel = $request->query('id');
        $paket = MstPaket::where(['IDTravel' => $IDTravel, 'IsAktif' => 1])->get();
        return response()->json(['status' => true, 'data' => $paket]);
    }

    public function gettagihan(Request $request)
    {
        $NoInvoice = $request->query('inv');

        if (!empty($NoInvoice)) {
            $jamaahpaket = $this->JamaahPaket->getJoinAll(['NoInvoice' => $NoInvoice]);
        } else {
            $jamaahpaket = [];
        }

        $data = [
            'NamaTravel' => $jamaahpaket[0]->NamaTravel ?? null,
            'NamaPaket' => $jamaahpaket[0]->NamaPaket ?? null,
            'tarif' => $jamaahpaket[0]->InfoTagihan ?? null,
            'NoInvoice' => $jamaahpaket[0]->NoInvoice ?? null,
            'IDTravel' => $jamaahpaket[0]->IDTravel ?? null,
            'IDPaket' => $jamaahpaket[0]->IDPaket ?? null,
            'IsPaid' => $jamaahpaket[0]->IsPaid ?? null,
            'jamaah' => $jamaahpaket,
        ];

        return response()->json(['status' => true, 'data' => $data]);
    }

}

