<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TransaksiPromo;
use App\Models\MstTravel;
use App\Models\MstPaket;
use App\Models\SistemSetting;
use App\Models\ServerLog;
use Illuminate\Support\Facades\Auth;

class PromosiController extends Controller
{
    protected $HargaPromo;
    protected $Durasi;

    public function __construct(
        protected TransaksiPromo $TransaksiPromo,
        protected MstTravel $MstTravel,
        protected MstPaket $MstPaket,
        protected SistemSetting $SistemSetting,
        protected ServerLog $ServerLog
    ) {
        // Get promo settings
        $hargaPromoSetting = $this->SistemSetting->where('Jenis', 'Biaya Promo')->first();
        $durasiSetting = $this->SistemSetting->where('Jenis', 'Durasi Promo')->first();
        
        $this->HargaPromo = $hargaPromoSetting->Value ?? 0;
        $this->Durasi = $durasiSetting->Value ?? 30;
    }

    /**
     * Display promo list page
     */
    public function index()
    {
        $IDTravel = Auth::user()->IDTravel ?? null;

        // Filter level
        if ($IDTravel) { // admin travel
            $paket = $this->MstPaket->where('IsAktif', 1)
                ->where('IDTravel', $IDTravel)
                ->get();
        } else { // superadmin
            $paket = $this->MstPaket->where('IsAktif', 1)->get();
        }

        return view('admin-page.promosi.index', [
            'menu' => 'Paket Promo',
            'paket' => $paket,
        ]);
    }

    /**
     * Display add promo form
     */
    public function tambah()
    {
        $IDTravel = Auth::user()->IDTravel ?? null;

        // Filter level
        if ($IDTravel) { // admin travel
            $travel = $this->MstTravel->where('IsShow', 1)
                ->where('IDTravel', $IDTravel)
                ->get();
            $paket = $this->MstPaket->where('IsAktif', 1)
                ->where('IDTravel', $IDTravel)
                ->get();
        } else { // superadmin
            $travel = $this->MstTravel->where('IsShow', 1)->get();
            $paket = [];
        }

        return view('admin-page.promosi.tambah', [
            'menu' => 'Paket Promo',
            'travel' => $travel,
            'paket' => $paket,
            'IDTravel' => $IDTravel ?? '',
            'IDPaket' => '',
            'HargaPromo' => $this->HargaPromo,
            'Durasi' => $this->Durasi,
        ]);
    }

    /**
     * Display edit promo form
     */
    public function edit(Request $request)
    {
        $IDTransaksi = base64_decode($request->query('id'));
        $transaksipromo = $this->TransaksiPromo->getPromoDetail($IDTransaksi);

        if (!$transaksipromo) {
            return redirect()->route('admin.promosi.index')
                ->with('error', 'Data promosi tidak ditemukan');
        }

        $IDTravel = Auth::user()->IDTravel ?? null;

        $paket = $this->MstPaket->where('IsAktif', 1)
            ->where('IDTravel', $transaksipromo->IDTravel)
            ->get();

        // Filter level
        if ($IDTravel) { // admin travel
            $travel = $this->MstTravel->where('IsShow', 1)
                ->where('IDTravel', $IDTravel)
                ->get();
        } else { // superadmin
            $travel = $this->MstTravel->where('IsShow', 1)->get();
        }

        return view('admin-page.promosi.tambah', [
            'menu' => 'Paket Promo',
            'travel' => $travel,
            'paket' => $paket,
            'IDTravel' => $transaksipromo->IDTravel,
            'IDPaket' => $transaksipromo->IDPaket,
            'transaksipromo' => $transaksipromo,
            'HargaPromo' => $transaksipromo->HargaPromo,
            'Durasi' => $this->Durasi,
        ]);
    }

    /**
     * Get paket by travel (AJAX)
     */
    public function getpaket(Request $request)
    {
        $IDTravel = $request->query('id');
        
        $paket = $this->MstPaket->where('IDTravel', $IDTravel)
            ->where('IsAktif', 1)
            ->get();

        return response()->json([
            'status' => true,
            'data' => $paket
        ], 200);
    }

    /**
     * Save promo (create or update)
     */
    public function simpan(Request $request)
    {
        $data = $request->all();
        $IDTransaksi = $data['id'] ?? null;
        $isUpdate = $IDTransaksi ? true : false;

        $promosi = [
            'TglMulai' => $data['TglMulai'],
            'TglBerakhir' => $this->setTglBerakhir($data['TglMulai']),
            'IDPaket' => $data['IDPaket'],
            'IDTravel' => $data['IDTravel'],
        ];

        if ($isUpdate) {
            // Update
            $this->TransaksiPromo->updatePromo($IDTransaksi, $promosi);
            $this->ServerLog->insertLog($IDTransaksi, 'Edit', 'Paket Promo');
            
            return response()->json([
                'status' => true,
                'message' => 'Berhasil mengedit data',
                'redirect' => route('admin.promosi.index')
            ], 200);
        } else {
            // Create
            $promosi['IDTransaksi'] = TransaksiPromo::generateID();
            $promosi['HargaPromo'] = $this->HargaPromo;
            $promosi['IsVerified'] = 0;

            $this->TransaksiPromo->createPromo($promosi);
            $this->ServerLog->insertLog($promosi['IDTransaksi'], 'Tambah', 'Paket Promo');
            
            return response()->json([
                'status' => true,
                'message' => 'Berhasil menambah data',
                'redirect' => route('admin.promosi.index')
            ], 200);
        }
    }

    /**
     * Set tanggal berakhir berdasarkan durasi
     */
    private function setTglBerakhir($inputDate)
    {
        $newDate = date('Y-m-d', strtotime($inputDate . ' +' . $this->Durasi . ' days'));
        return $newDate;
    }

    /**
     * Verify promo
     */
    public function verifikasi(Request $request)
    {
        $id = $request->query('id');

        $this->TransaksiPromo->updatePromo($id, ['IsVerified' => 1]);
        $this->ServerLog->insertLog($id, 'Aktifkan', 'Paket Promo');
        
        return response()->json([
            'status' => true,
            'message' => 'Berhasil Verifikasi data'
        ], 200);
    }

    /**
     * Delete promo
     */
    public function hapus(Request $request)
    {
        try {
            $id = $request->query('id');
            
            $this->TransaksiPromo->deletePromo($id);
            $this->ServerLog->insertLog($id, 'Hapus', 'Paket Promo');
            
            return response()->json([
                'status' => true,
                'message' => 'Berhasil menghapus data'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus data'
            ], 500);
        }
    }

    /**
     * Get datatables data
     */
    public function get(Request $request)
    {
        $IDPaket = $request->query('paket');
        $IDTravel = Auth::user()->IDTravel ?? null;

        $where = [];
        
        // Filter level
        if ($IDTravel) { // admin travel
            $where['transaksipromo.IDTravel'] = $IDTravel;
        }
        
        if ($IDPaket) {
            $where['transaksipromo.IDPaket'] = $IDPaket;
        }

        $list = $this->TransaksiPromo->getDatatables($where);
        
        $data = [];
        $no = $request->input('start', 0);
        
        foreach ($list as $row) {
            $no++;
            $row->No = $no;
            $data[] = $row;
        }

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $this->TransaksiPromo->countAll($where),
            'recordsFiltered' => $this->TransaksiPromo->countFiltered($where),
            'data' => $data,
        ]);
    }
}
