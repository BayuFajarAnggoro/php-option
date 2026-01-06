<?php

namespace App\Http\Controllers\Admin;

use App\Models\Lokasi;
use App\Models\MstPaket;
use App\Models\MstCabang;
use App\Models\MstPerson;
use App\Models\ServerLog;
use App\Models\AgenTravel;
use App\Models\JamaahPaket;
use Illuminate\Http\Request;
use App\Traits\UploadFileTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class JamaahController extends Controller
{
    use UploadFileTrait;

    protected $IDTravel;
    protected $lokasi;
    protected $jamaahPaket;
    protected $agenTravel;
    protected $MstPerson;
    protected $serverLog;
    public function __construct(Lokasi $lokasi, JamaahPaket $jamaahPaket, AgenTravel $agenTravel, MstPerson $MstPerson, ServerLog $serverLog)
    {
        $this->IDTravel = Auth::user()->IDTravel;
        $this->lokasi = $lokasi;
        $this->jamaahPaket = $jamaahPaket;
        $this->agenTravel = $agenTravel;
        $this->MstPerson = $MstPerson;
        $this->serverLog = $serverLog;
    }

    public function index()
    {
        return view('admin-page.jamaah.index', [
            'menu' => 'Daftarkan Jamaah'
        ]);
    }

    public function tambah()
    {
        $paket = MstPaket::where('IsAktif', 1)
            ->where('IDTravel', $this->IDTravel)
            ->get();

        $cabang = MstCabang::where('IsAktif', 1)
            ->where('IDTravel', $this->IDTravel)
            ->get();

        return view('admin-page.jamaah.tambah', [
            'menu' => 'Daftarkan Jamaah',
            'paket' => $paket,
            'cabang' => $cabang,
            'readonly_form' => '',
            'jamaah' => null
        ]);
    }

    public function getAgenByLevel(Request $request)
    {
        $agen = $this->agenTravel->getByLevelWilayah(
            $this->IDTravel,
            $request->prov,
            $request->kab,
            $request->kec,
            $request->desa
        );

        return response()->json([
            'status' => true,
            'data' => $agen
        ]);
    }

    public function edit(Request $request)
    {
        $id = base64_decode($request->id);
        $paketId = base64_decode($request->pkt);

        $jamaah = $this->MstPerson->findJoinJamaahpaket([
            'mstperson.IDPerson' => $id,
            'jamaahpaket.IDPaket' => $paketId
        ]);

        $agentravel = $this->agenTravel->getJoinPerson([
            'IDTravel' => $this->IDTravel,
            'agentravel.IsAktif' => 1
        ]);

        $cabang = MstCabang::where('IsAktif', 1)
            ->where('IDTravel', $this->IDTravel)
            ->get();

        $paket = MstPaket::where('IsAktif', 1)
            ->where('IDTravel', $this->IDTravel)
            ->get();

        $prov = $this->lokasi->findProvinsi();
        $kab = $jamaah?->IDProv
            ? $this->lokasi->setIDProv($jamaah->IDProv)->findKabupaten()
            : null;

        $kec = $jamaah?->IDKab
            ? $this->lokasi->setIDProv($jamaah->IDProv)
            ->setIDKab($jamaah->IDKab)
            ->findKecamatan()
            : null;

        $desa = $jamaah?->IDKec
            ? $this->lokasi->setIDProv($jamaah->IDProv)
            ->setIDKab($jamaah->IDKab)
            ->setIDKec($jamaah->IDKec)
            ->findDesa()
            : null;

        return view('admin-page.jamaah.tambah', [
            'menu' => 'Daftarkan Jamaah',
            'jamaah' => $jamaah,
            'paket' => $paket,
            'cabang' => $cabang,
            'agentravel' => $agentravel,
            'prov' => $prov,
            'kab' => $kab,
            'kec' => $kec,
            'desa' => $desa,
            'readonly_form' => 'readonly'
        ]);
    }

    public function simpan(Request $request)
    {
        $IDPerson = $request->id;
        $old_IDPaket = $request->old_IDPaket;

        $jamaah = [
            'NamaJamaah' => $request->NamaJamaah,
            'NIK' => $request->NIK,
            'TempatLahir' => $request->TempatLahir,
            'TanggalLahir' => $request->TanggalLahir,
            'Alamat' => $request->Alamat,
            'NoHP' => $request->NoHP,
            'Keterangan' => '',
            'NoPasspor' => $request->NoPasspor,
            'UserName' => $request->NoHP,
            'JenisKelamin' => $request->JenisKelamin,
            'IDDesa' => $request->IDDesa ?: null,
            'IDKec' => $request->IDKec ?: null,
            'IDKab' => $request->IDKab ?: null,
            'IDProv' => $request->IDProv,
            'Email' => $request->Email,
        ];

        if ($IDPerson) {

            if ($request->hasFile('FotoProfil')) {
                $upload = $this->doUpload(
                    $request,
                    'FotoProfil',
                    'assets/foto-profil',
                    ['jpg', 'jpeg', 'png']
                );

                if ($upload === false) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Gagal mengupload file'
                    ]);
                }

                $jamaah['FotoProfil'] = $upload;
                if ($request->old_FotoProfil) {
                    $this->deleteFile('assets/foto-profil/' . $request->old_FotoProfil);
                }
            }

            $jamaah['LastModified'] = now();

            if ($request->Password) {
                $jamaah['Password'] = md5($request->Password);
            }

            $jamaah_paket = [
                'IDPaket' => $request->IDPaket,
                'IDPerson' => $IDPerson,
                'IDTravel' => $this->IDTravel,
                'IDCabang' => $request->IDCabang,
                'IDPersonAgen' => $request->IDPersonAgen,
                'StatusJamaah' => 'Jamaah',
                'JumlahTrip' => $request->JumlahTrip,
                'InfoTagihan' => $this->getInfoTagihan($request->IDPaket, $request->JumlahTrip),
                'InfoSisaTagihan' => $this->getInfoTagihan($request->IDPaket, $request->JumlahTrip)
            ];

            MstPerson::where('IDPerson', $IDPerson)->update($jamaah);
            $this->serverLog->insertLog($IDPerson, 'Edit', 'Jamaah');

            JamaahPaket::where('IDPerson', $IDPerson)
                ->where('IDTravel', $this->IDTravel)
                ->where('IDPaket', $old_IDPaket)
                ->update($jamaah_paket);

            return response()->json([
                'status' => true,
                'message' => 'Berhasil mengedit data',
                'redirect' => route('admin.jamaah.index')
            ]);
        }

        if ($request->Email) {
            if (MstPerson::where('Email', $request->Email)->exists()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Email sudah digunakan'
                ]);
            }
        }

        if (MstPerson::where('NoHP', $request->NoHP)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'No HP sudah digunakan'
            ]);
        }

        if ($request->hasFile('FotoProfil')) {
            $upload = $this->doUpload(
                $request,
                'FotoProfil',
                'assets/foto-profil',
                ['jpg', 'jpeg', 'png']
            );

            if ($upload === false) {
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal mengupload file'
                ]);
            }

            $jamaah['FotoProfil'] = $upload;
        }

        $jamaah['IDPerson'] = MstPerson::generateIDPerson();
        $jamaah['IsAktif'] = 1;
        $jamaah['IsVerified'] = 1;
        $jamaah['Tgl_Register'] = now();
        $jamaah['StatusPerson'] = 'Jamaah';
        $jamaah['Password'] = md5($request->Password);

        $jamaah_paket = [
            'IDPaket' => $request->IDPaket,
            'IDPerson' => $jamaah['IDPerson'],
            'IDTravel' => $this->IDTravel,
            'IDCabang' => $request->IDCabang,
            'IsPaid' => 0,
            'IsAlert' => 0,
            'IDPersonAgen' => $request->IDPersonAgen,
            'StatusJamaah' => 'Jamaah',
            'TanggalBooking' => now(),
            'JumlahTrip' => $request->JumlahTrip,
            'InfoTagihan' => $this->getInfoTagihan($request->IDPaket, $request->JumlahTrip)
        ];

        MstPerson::create($jamaah);
        JamaahPaket::create($jamaah_paket);
        $this->serverLog->insertLog($jamaah['IDPerson'], 'Tambah', 'Jamaah');

        return response()->json([
            'status' => true,
            'message' => 'Berhasil menambah data',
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

        if (!$column) {
            return 0;
        }

        $paket = MstPaket::where('IDPaket', $IDPaket)->first();

        if (!$paket || empty($paket->$column)) {
            return 0;
        }

        return $paket->$column;
    }

    public function setaktif(Request $request)
    {
        $id = $request->id;
        $isAktif = $request->isaktif;

        if ($isAktif == 1) {
            MstPerson::where('IDPerson', $id)->update([
                'IsAktif' => 0
            ]);

            $this->serverLog->insertLog($id, 'Nonaktifkan', 'Jamaah');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil menonaktifkan data'
            ]);
        }

        MstPerson::where('IDPerson', $id)->update([
            'IsAktif' => 1
        ]);

        $this->serverLog->insertLog($id, 'Aktifkan', 'Jamaah');

        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengaktifkan data'
        ]);
    }

    public function hapus(Request $request)
    {
        try {
            JamaahPaket::where('IDPerson', $request->id)
                ->where('IDPaket', $request->paket)
                ->delete();

            $this->serverLog->insertLog($request->id, 'Hapus', 'Jamaah');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil menghapus data'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus data'
            ]);
        }
    }

    public function get(Request $request)
    {
        $where = [
            'jamaahpaket.IDTravel' => $this->IDTravel,
            // 'DATE(mstpaket.TglBerangkat) > ' => date('Y-m-d'),
            'whereDate' => ['mstpaket.TglBerangkat', '>', date('Y-m-d')],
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
            'draw' => intval($request->draw),
            'recordsTotal' => $this->jamaahPaket->count_all($where),
            'recordsFiltered' => $this->jamaahPaket->count_filtered($where),
            'data' => $data
        ]);
    }
}
