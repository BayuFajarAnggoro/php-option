<?php

namespace App\Http\Controllers\Admin\Tagihan;

use App\Models\MstPaket;
use App\Models\TrKasTravel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class BiayaAplikasiController extends Controller
{
    protected TrKasTravel $trkastravel;
    protected MstPaket $paket;
    protected  $IDTravel;

    public function __construct(
        TrKasTravel $trkastravel,
        MstPaket $paket
    ) {
        $this->trkastravel = $trkastravel;
        $this->paket = $paket;

        $this->IDTravel = Auth::user()->IDTravel ?? null;
    }

    public function index()
    {
        return view('admin-page.tagihan.biaya-aplikasi', [
            'menu'  => 'Tagihan Biaya Aplikasi',
            'paket' => $this->paket->where(
                'IDTravel',
                $this->IDTravel
            )->where('IsAktif', 1)->get(),
            'bank'  => $this->getBank(),
        ]);
    }

    public function get(Request $request)
    {
        $where = [
            'JenisTransaksi'           => 'BAYAR APLIKASI',
            'trkastravel.IsVerified'   => 0,
        ];

        $list = $this->trkastravel->getDatatables($where);

        $data = [];
        $no = (int) $request->start;

        foreach ($list as $row) {
            $row->No = ++$no;
            $data[] = $row;
        }

        return response()->json([
            'draw'            => (int) $request->draw,
            'recordsTotal'    => $this->trkastravel->countAll($where),
            'recordsFiltered' => $this->trkastravel->countFiltered($where),
            'data'            => $data,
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
}
