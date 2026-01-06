<?php

namespace App\Http\Controllers\Admin;

use App\Models\Lokasi;
use App\Models\MstPaket;
use App\Models\MstPerson;
use App\Models\AgenTravel;
use Illuminate\Http\Request;
use App\Traits\UploadFileTrait;
use App\Exceptions\UserException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\ServerLog;
use Illuminate\Support\Facades\Auth;

class AgenController extends Controller
{
    use UploadFileTrait;

    protected $IDTravel;

    public function __construct(
        protected AgenTravel $AgenTravel,
        protected MstPaket $MstPaket,
        protected MstPerson $MstPerson,
        protected Lokasi $Lokasi,
        protected ServerLog $ServerLog
    )
    {
        $this->IDTravel = Auth::user()->IDTravel;
    }

    public function index()
    {
        return view('admin-page.agen.index', [
            'menu' => 'Manajemen Agen'
        ]);
    }

    public function tambah()
    {
        $jamaah = MstPerson::where('IsAktif', 1)->get();

        return view('admin-page.agen.tambah', [
            'menu'   => 'Manajemen Agen',
            'jamaah' => $jamaah
        ]);
    }

    public function edit(Request $request)
    {
        $id = base64_decode($request->query('id'));

        $agen = AgenTravel::findJoinPerson($id);

        return view('admin-page.agen.tambah', [
            'menu' => 'Manajemen Agen',
            'agen' => $agen,
            'prov' => $this->Lokasi->findProvinsi(),
            'kab'  => $this->Lokasi->setIDProv($agen->IDProv)->findKabupaten(),
            'kec'  => $this->Lokasi->setIDProv($agen->IDProv)
                ->setIDKab($agen->IDKab)
                ->findKecamatan(),
            'desa' => $this->Lokasi->setIDProv($agen->IDProv)
                ->setIDKab($agen->IDKab)
                ->setIDKec($agen->IDKec)
                ->findDesa(),
        ]);
    }

    public function addFromJamaah(Request $request)
    {
        $id = base64_decode($request->query('id'));

        $agen = MstPerson::where('IDPerson', $id)->firstOrFail();

        return view('admin-page.agen.tambah', [
            'menu'   => 'Manajemen Agen',
            'agen'   => $agen,
            'mutasi' => true,
            'prov'   => $this->Lokasi->findProvinsi(),
            'kab'    => $this->Lokasi->setIDProv($agen->IDProv)->findKabupaten(),
            'kec'    => $this->Lokasi->setIDProv($agen->IDProv)
                ->setIDKab($agen->IDKab)
                ->findKecamatan(),
            'desa'   => $this->Lokasi->setIDProv($agen->IDProv)
                ->setIDKab($agen->IDKab)
                ->setIDKec($agen->IDKec)
                ->findDesa(),
        ]);
    }

    public function simpan(Request $request)
    {
        DB::beginTransaction();

        try {
            $IDPerson = $request->id;
            $IsMutasi = $request->mutasi;
            $IDTravel = $this->IDTravel;
            $aksi = null;

            $LevelWilayah = 'Provinsi';
            if ($request->IDKab) $LevelWilayah = 'Kabupaten';
            if ($request->IDKec) $LevelWilayah = 'Kecamatan';
            if ($request->IDDesa) $LevelWilayah = 'Desa';

            $jamaah = [
                'NamaJamaah'    => $request->NamaJamaah,
                'NIK'           => $request->NIK,
                'TempatLahir'   => $request->TempatLahir,
                'TanggalLahir'  => $request->TanggalLahir,
                'NoHP'          => $request->NoHP,
                'NoPasspor'     => $request->NoPasspor,
                'UserName'      => $request->NoHP,
                'JenisKelamin'  => $request->JenisKelamin,
                'Email'         => $request->Email,
                'IDProv'        => $request->IDProv,
                'IDKab'         => $request->IDKab ?: null,
                'IDKec'         => $request->IDKec ?: null,
                'IDDesa'        => $request->IDDesa ?: null,
                'LastModified'  => now(),
            ];

            $agentravel = [
                'IDTravel'     => $IDTravel,
                'LevelWilayah' => $LevelWilayah,
                'IDProv'       => $request->IDProv,
                'IDKab'        => $request->IDKab ?: null,
                'IDKec'        => $request->IDKec ?: null,
                'IDDesa'       => $request->IDDesa ?: null,
                'NoWAAgen'     => $request->NoHP,
            ];

            if ($IDPerson && $IsMutasi) {

                unset(
                    $jamaah['IDProv'],
                    $jamaah['IDKab'],
                    $jamaah['IDKec'],
                    $jamaah['IDDesa']
                );

                $cekAgen = AgenTravel::where('IDPerson', $IDPerson)
                    ->where('IDTravel', $IDTravel)
                    ->first();

                if ($cekAgen) {
                    throw new UserException('Jamaah telah terdaftar sebagai agen travel');
                }

                if ($request->hasFile('FotoProfil')) {
                    $jamaah['FotoProfil'] = $this->doUpload(
                        $request,
                        'FotoProfil',
                        'assets/foto-profil',
                        ['jpg', 'jpeg', 'png']
                    );

                    $this->deleteFile('assets/foto-profil/' . $request->old_FotoProfil);
                }

                if ($request->hasFile('DokMoU')) {
                    $agentravel['DokMoU'] = $this->doUpload(
                        $request,
                        'DokMoU',
                        'assets/dokumen-mou',
                        ['pdf']
                    );
                }

                $jamaah['StatusPerson'] = 'Agen';

                MstPerson::where('IDPerson', $IDPerson)->update($jamaah);

                $agentravel['IDPerson'] = $IDPerson;
                $agentravel['IsAktif'] = 1;
                $agentravel['TglMulaiAgen'] = now()->toDateString();

                AgenTravel::create($agentravel);
                $this->ServerLog->insertLog($IDPerson, 'Tambah', 'Agen Travel');

                $aksi = 'mutasi';
            } elseif ($IDPerson) {

                if ($request->hasFile('FotoProfil')) {
                    $jamaah['FotoProfil'] = $this->doUpload(
                        $request,
                        'FotoProfil',
                        'assets/foto-profil',
                        ['jpg', 'jpeg', 'png']
                    );

                    $this->deleteFile('assets/foto-profil/' . $request->old_FotoProfil);
                }

                if ($request->hasFile('DokMoU')) {
                    $agentravel['DokMoU'] = $this->doUpload(
                        $request,
                        'DokMoU',
                        'assets/dokumen-mou',
                        ['pdf']
                    );

                    $this->deleteFile('assets/dokumen-mou/' . $request->old_DokMoU);
                }

                if ($request->Password) {
                    $jamaah['Password'] = md5($request->Password);
                }

                MstPerson::where('IDPerson', $IDPerson)->update($jamaah);

                AgenTravel::where('IDPerson', $IDPerson)
                    ->where('IDTravel', $IDTravel)
                    ->update($agentravel);

                $this->ServerLog->insertLog($IDPerson, 'Edit', 'Agen Travel');

                $aksi = 'edit';
            } else {

                $cekEmail = MstPerson::where('Email', $request->Email)->exists();
                if ($cekEmail) {
                    throw new UserException('Email sudah digunakan');
                }

                $cekNoHP = MstPerson::where('NoHP', $request->NoHP)->exists();
                if ($cekNoHP) {
                    throw new UserException('No HP sudah digunakan');
                }

                if ($request->hasFile('FotoProfil')) {
                    $jamaah['FotoProfil'] = $this->doUpload(
                        $request,
                        'FotoProfil',
                        'assets/foto-profil',
                        ['jpg', 'jpeg', 'png']
                    );
                }

                if ($request->hasFile('DokMoU')) {
                    $agentravel['DokMoU'] = $this->doUpload(
                        $request,
                        'DokMoU',
                        'assets/dokumen-mou',
                        ['pdf']
                    );
                }

                $jamaah['IDPerson']     = MstPerson::generateIDPerson();
                $jamaah['Password']     = md5($request->Password);
                $jamaah['IsAktif']      = 1;
                $jamaah['IsVerified']   = 1;
                $jamaah['Tgl_Register'] = now();
                $jamaah['StatusPerson'] = 'Agen';

                $agentravel['IDPerson']      = $jamaah['IDPerson'];
                $agentravel['IsAktif']       = 1;
                $agentravel['TglMulaiAgen']  = now()->toDateString();

                MstPerson::create($jamaah);
                AgenTravel::create($agentravel);

                $this->ServerLog->insertLog($jamaah['IDPerson'], 'Tambah', 'Agen Travel');

                $aksi = 'create';
            }
            DB::commit();

            return match ($aksi) {
                'mutasi' => response()->json([
                    'status' => true,
                    'message' => 'Berhasil mutasi jamaah menjadi agen',
                    'redirect' => route('admin.agen.index'),
                ]),
                'edit' => response()->json([
                    'status' => true,
                    'message' => 'Berhasil mengedit data',
                    'redirect' => route('admin.agen.index'),
                ]),
                default => response()->json([
                    'status' => true,
                    'message' => 'Berhasil menambah data',
                    'redirect' => route('admin.agen.index'),
                ]),
            };
        } catch (UserException $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e);

            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan data'
            ]);
        }
    }

    public function setAktif(Request $request)
    {
        $isAktif = $request->query('isaktif');
        $id      = $request->query('id');

        if ($isAktif == 1) {

            AgenTravel::where('IDPerson', $id)
                ->where('IDTravel', $this->IDTravel)
                ->update([
                    'IsAktif'      => 0,
                    'TglAkhirAgen' => now()->toDateString()
                ]);

            $this->ServerLog->insertLog($id, 'Nonaktifkan', 'Agen Travel');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil menonaktifkan data'
            ]);
        } else {
            // Aktifkan
            AgenTravel::where('IDPerson', $id)
                ->where('IDTravel', $this->IDTravel)
                ->update([
                    'IsAktif'      => 1,
                    'TglAkhirAgen' => null
                ]);

            $this->ServerLog->insertLog($id, 'Aktifkan', 'Agen Travel');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil mengaktifkan data'
            ]);
        }
    }

    public function hapus(Request $request)
    {
        try {
            $id  = $request->query('id');
            $dok = $request->query('dok');

            AgenTravel::where('IDPerson', $id)
                ->where('IDTravel', $this->IDTravel)
                ->delete();

            if ($dok) {
                $this->deleteFile('assets/dokumen-mou/' . $dok);
            }

            $this->ServerLog->insertLog($id, 'Hapus', 'Agen');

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
        $start = (int) $request->post('start', 0);
        $draw  = (int) $request->post('draw', 1);


        // Pagination
        $list = $this->AgenTravel->get_datatables();

        $data = [];
        $no = $start;

        foreach ($list as $row) {
            $no++;
            $row->No = $no;
            $data[] = $row;
        }

    //    Log::info('Data Agen Travel', [
    //         'draw' => $draw,
    //         'recordsTotal' => $this->AgenTravel->count_all(),
    //         'recordsFiltered' => $this->AgenTravel->count_filtered(),
    //         'data' => $list
    //     ]);
        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $this->AgenTravel->count_all(),
            'recordsFiltered' => $this->AgenTravel->count_filtered(),
            'data'            => $data
        ]);
    }
}
