<?php

namespace App\Http\Controllers\Admin;

use App\Models\Lokasi;
use App\Models\MstPaket;
use App\Models\MstCabang;
use App\Models\MstPerson;
use App\Models\MstTravel;
use App\Models\ServerLog;
use App\Models\Agentravel;
use App\Models\Jamaahpaket;
use Illuminate\Http\Request;
use App\Traits\UploadFileTrait;
use App\Traits\DatatablesResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Kreait\Firebase\Factory as Factory;

class PersonController extends Controller
{
    use UploadFileTrait, DatatablesResponse;
    protected $IDTravel;
    protected $MstPerson;
    protected $serverLog;

    public function __construct(ServerLog $serverLog, MstPerson $MstPerson)
    {
        $this->IDTravel = Auth::user()->IDTravel ?? null;
        $this->MstPerson = $MstPerson;
        $this->serverLog = $serverLog;
    }

    public function index()
    {
        if ($this->IDTravel) {
            $travel = MstTravel::where('IsShow', 1)
                ->where('IDTravel', $this->IDTravel)
                ->get();
        } else {
            $travel = MstTravel::where('IsShow', 1)->get();
        }

        return view('admin-page.person.index', [
            'menu' => 'Manajemen Jamaah',
            'travel' => $travel,
            'IDTravel' => $this->IDTravel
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

        return view('admin-page.person.tambah', [
            'menu' => 'Manajemen Jamaah',
            'paket' => $paket,
            'cabang' => $cabang,
            'readonly_form' => ''
        ]);
    }

    public function getAgenByLevel(Request $request)
    {
        $agen = Agentravel::getByLevelWilayah(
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
        $pkt = base64_decode($request->pkt);

        $jamaah = $this->MstPerson->findJoinJamaahpaket([
            'mstperson.IDPerson' => $id,
            'jamaahpaket.IDPaket' => $pkt
        ]);

        $agentravel = Agentravel::where('IDTravel', $this->IDTravel)
            ->where('IsAktif', 1)
            ->get();

        $cabang = MstCabang::where('IsAktif', 1)
            ->where('IDTravel', $this->IDTravel)
            ->get();

        $paket = MstPaket::where('IsAktif', 1)
            ->where('IDTravel', $this->IDTravel)
            ->get();

        $lokasi = new Lokasi();

        return view('admin-page.jamaah.tambah', [
            'menu' => 'Manajemen Jamaah',
            'jamaah' => $jamaah,
            'paket' => $paket,
            'cabang' => $cabang,
            'agentravel' => $agentravel,
            'prov' => $lokasi->setIDProv(null)->findProvinsi(),
            'kab' => $lokasi->setIDProv($jamaah->IDProv)->setIDKab(null)->findKabupaten(),
            'kec' => $lokasi->setIDProv($jamaah->IDProv)->setIDKab($jamaah->IDKab)->setIDKec(null)->findKecamatan(),
            'desa' => $lokasi->setIDProv($jamaah->IDProv)
                ->setIDKab($jamaah->IDKab)
                ->setIDKec($jamaah->IDKec)
                ->setIDDesa(null)
                ->findDesa()
        ]);
    }



    public function simpan(Request $request)
    {
        $IDPerson = $request->id;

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

                if (!$upload) {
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
                $jamaah['Password'] = Hash::make($request->Password);
            }

            $this->MstPerson->where('IDPerson', $IDPerson)->update($jamaah);
            $this->serverLog->insertLog($IDPerson, 'Edit', 'Jamaah');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil mengedit data',
                'redirect' => url('admin/Person')
            ]);
        }

        if ($request->Email && $this->MstPerson->where('Email', $request->Email)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Email sudah digunakan'
            ]);
        }

        if ($this->MstPerson->where('NoHP', $request->NoHP)->exists()) {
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

            if (!$upload) {
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal mengupload file'
                ]);
            }

            $jamaah['FotoProfil'] = $upload;
        }

        $jamaah['IDPerson'] = $this->MstPerson->generateID();
        $jamaah['IsAktif'] = 1;
        $jamaah['IsVerified'] = 1;
        $jamaah['Tgl_Register'] = now();
        $jamaah['StatusPerson'] = 'Jamaah';
        $jamaah['Password'] = Hash::make($request->Password);

        $this->MstPerson->create($jamaah);
        $this->serverLog->insertLog($jamaah['IDPerson'], 'Tambah', 'Jamaah');

        return response()->json([
            'status' => true,
            'message' => 'Berhasil menambah data',
            'redirect' => url('admin/Person')
        ]);
    }

    public function setaktif(Request $request)
    {
        $isAktif = $request->isaktif;
        $id = $request->id;

        $this->MstPerson->where('IDPerson', $id)->update([
            'IsAktif' => $isAktif == 1 ? 0 : 1
        ]);
        $this->serverLog->insertLog(
            $id,
            $isAktif == 1
                ? 'Nonaktifkan'
                : 'Aktifkan',
            'Jamaah'
        );

        return response()->json([
            'status' => true,
            'message' => $isAktif == 1
                ? 'Berhasil menonaktifkan data'
                : 'Berhasil mengaktifkan data'
        ]);
    }

    public function hapus(Request $request)
    {
        try {
            $id = $request->id;
            $paket = $request->paket;

            Jamaahpaket::where('IDPerson', $id)
                ->where('IDPaket', $paket)
                ->delete();

            $this->serverLog->insertLog($id, 'Hapus', 'Jamaah paket');
            return response()->json([
                'status' => true,
                'message' => 'Berhasil menghapus data'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus data'
            ]);
        }
    }

    public function get(Request $request)
    {
        $where = [];
        $IDTravel = Auth::user()->IDTravel ?? $request->trv;

        if ($IDTravel) {
            $where['msttravel.IDTravel'] = $IDTravel;
        }

        $data = $this->MstPerson->getDatatables($where);

        return $this->datatablesResponse(
            $request,
            $data,
            $this->MstPerson->countAll($where),
            $this->MstPerson->countFiltered($where)
        );
    }

    public function forceLogout(Request $request)
    {
        try {
            $idPerson = $request->id;

            if (!$idPerson) {
                return response()->json([
                    'status' => false,
                    'message' => 'ID Person tidak valid'
                ]);
            }

            $serviceAccountPath = storage_path('app/firebase/haromain-afindo-firebase-adminsdk-qzlal-87b11d086c.json');

            if (!file_exists($serviceAccountPath)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Firebase service account tidak ditemukan'
                ]);
            }

            $factory = (new Factory)
                ->withServiceAccount($serviceAccountPath)
                ->withDatabaseUri('https://haromain-afindo-default-rtdb.asia-southeast1.firebasedatabase.app');

            $database = $factory->createDatabase();

            $users = $database->getReference('users')->getValue();

            $userKey = null;

            if (is_array($users)) {
                foreach ($users as $key => $user) {
                    if (($user['person'] ?? null) === $idPerson) {
                        $userKey = $key;
                        break;
                    }
                }
            }

            if (!$userKey) {
                return response()->json([
                    'status' => false,
                    'message' => 'User tidak ditemukan di Firebase'
                ]);
            }

            $database->getReference('users/' . $userKey)->remove();

            $this->serverLog->insertLog($idPerson, 'Force Logout', 'Person');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil paksa logout user'
            ]);
        } catch (\Throwable $th) {
            \Log::error('Force Logout Error: ' . $th->getMessage(), [
                'trace' => $th->getTraceAsString()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $th->getMessage()
            ]);
        }
    }
}
