<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JamaahPaket;
use App\Models\MstPaket;
use App\Models\MstCabang;
use App\Models\MstPerson;
use App\Models\Lokasi;
use App\Models\ServerLog;
use App\Models\AgenTravel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EntryJamaahPaketController extends Controller
{
    protected $IDTravel;
    protected $lokasi;
    protected $MstPerson;
    protected $agenTravel;
    protected $jamaahPaket;
    protected $MstPaket;
    protected $MstCabang;
    protected $ServerLog;

    public function __construct(
        Lokasi $lokasi,
        MstPerson $MstPerson,
        AgenTravel $agenTravel,
        JamaahPaket $jamaahPaket,
        MstPaket $MstPaket,
        MstCabang $MstCabang,
        ServerLog $ServerLog
    ) {
        $this->IDTravel = Auth::user()->IDTravel;
        $this->lokasi = $lokasi;
        $this->MstPerson = $MstPerson;
        $this->agenTravel = $agenTravel;
        $this->jamaahPaket = $jamaahPaket;
        $this->MstPaket = $MstPaket;
        $this->MstCabang = $MstCabang;
        $this->ServerLog = $ServerLog;
    }

    public function index(Request $request)
    {
        $IDPerson = $request->query('jamaah');
        $IDPerson = $IDPerson ? base64_decode($IDPerson) : null;

        $jamaah = $IDPerson ? MstPerson::where('IDPerson', $IDPerson)->first() : null;

        $paket = MstPaket::where('IsAktif', 1)
            ->where('IDTravel', $this->IDTravel)
            ->get();

        $cabang = MstCabang::where('IsAktif', 1)
            ->where('IDTravel', $this->IDTravel)
            ->get();

        $data = [
            'menu' => 'Daftarkan Paket',
            'paket' => $paket,
            'cabang' => $cabang,
            'listjamaah' => MstPerson::where('IsAktif', 1)->get(),
            'jamaah' => $jamaah
        ];

        if ($IDPerson) {
            $data['prov'] = $this->lokasi->findProvinsi();
            if (isset($jamaah->IDProv)) {
                $data['kab'] = $this->lokasi->setIDProv($jamaah->IDProv)->setIDKab(null)->findKabupaten();
                if (isset($jamaah->IDKab)) {
                    $data['kec'] = $this->lokasi->setIDProv($jamaah->IDProv)->setIDKab($jamaah->IDKab)->setIDKec(null)->findKecamatan();
                    if (isset($jamaah->IDKec)) {
                        $data['desa'] = $this->lokasi->setIDProv($jamaah->IDProv)->setIDKab($jamaah->IDKab)->setIDKec($jamaah->IDKec)->setIDDesa(null)->findDesa();
                    }
                }
            }
        }

        return view('admin-page.jamaah.tambah-jamaahpaket', $data);
    }

    public function simpan(Request $request)
    {
        $IDPerson = $request->id;

        $exists = JamaahPaket::where('IDPerson', $IDPerson)
            ->where('IDPaket', $request->IDPaket)
            ->first();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Jamaah sudah terdaftar di paket ini'
            ]);
        }

        $jamaah_paket = [
            'IDPaket' => $request->IDPaket,
            'IDPerson' => $IDPerson,
            'IDTravel' => $this->IDTravel,
            'IDCabang' => $request->IDCabang,
            'IsPaid' => 0,
            'IsAlert' => 0,
            'IDPersonAgen' => $request->IDPersonAgen,
            'StatusJamaah' => 'Jamaah',
            'TanggalBooking' => now(),
            'JumlahTrip' => $request->JumlahTrip,
            'InfoTagihan' => $this->getInfoTagihan($request->IDPaket, $request->JumlahTrip),
            'InfoSisaTagihan' => $this->getInfoTagihan($request->IDPaket, $request->JumlahTrip)
        ];

        JamaahPaket::create($jamaah_paket);

        $this->ServerLog->insertLog($IDPerson, 'Tambah jamaah paket', 'Jamaah');

        return response()->json([
            'status' => true,
            'message' => 'Berhasil menambah data jamaah paket',
            'redirect' => route('admin.jamaah.index')
        ]);
    }

    private function getInfoTagihan($IDPaket, $JumlahTrip)
    {
        $column = match ($JumlahTrip) {
            '2' => 'BiayaDouble',
            '3' => 'BiayaTriple',
            '4' => 'BiayaQuad',
            default => null
        };

        if (!$column) return 0;

        $paket = MstPaket::where('IDPaket', $IDPaket)->first();
        if (!$paket || empty($paket->$column)) return 0;
        return $paket->$column;
    }

    public function get(Request $request)
    {
        $where = [
            'jamaahpaket.IDTravel' => $this->IDTravel,
        ];

        $list = $this->jamaahPaket->get_datatables($where);

        $data = [];
        $no = $request->start;
        foreach ($list as $row) {
            $no++;
            $row->No = $no;
            $data[] = $row;
        }

        return response()->json([
            'draw' => (int) $request->draw,
            'recordsTotal' => $this->jamaahPaket->count_all($where),
            'recordsFiltered' => $this->jamaahPaket->count_filtered($where),
            'data' => $data
        ]);
    }
}
