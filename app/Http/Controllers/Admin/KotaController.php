<?php

namespace App\Http\Controllers\Admin;

use App\Models\MstKota;
use App\Models\ServerLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\DatatablesResponse;

class KotaController extends Controller
{
    use DatatablesResponse;

    public function __construct(
        protected MstKota $MstKota,
        protected ServerLog $ServerLog
    ) {}

    public function index()
    {
        return view('admin-page.kota.index', [
            'menu' => 'Data Kota'
        ]);
    }

    public function tambah()
    {
        return view('admin-page.kota.tambah', [
            'menu' => 'Data Kota'
        ]);
    }

    public function edit(Request $request)
    {
        $IDKota = base64_decode($request->id);

        $dataKota = $this->MstKota->where('IDKota', $IDKota)->first();

        return view('admin-page.kota.tambah', [
            'menu' => 'Data Kota',
            'data' => $dataKota
        ]);
    }

    public function simpan(Request $request)
    {
        $IDKota = $request->id;

        $kotaData = [
            'NamaKota' => $request->NamaKota,
            'IsAktif'  => 1
        ];

        if ($IDKota) {

            $this->MstKota->where('IDKota', $IDKota)->update($kotaData);

            $this->ServerLog->insertLog($IDKota, 'Edit', 'Data Kota');

            return response()->json([
                'status'   => true,
                'message'  => 'Berhasil mengedit data kota',
                'redirect' => url('admin/kota')
            ]);
        }

        $newID = $this->MstKota->generateID();
        $kotaData['IDKota'] = $newID;

        $result = $this->MstKota->create($kotaData);

        if ($result) {
            $this->ServerLog->insertLog($newID, 'Tambah', 'Data Kota');

            return response()->json([
                'status'   => true,
                'message'  => 'Berhasil menambah data kota',
                'redirect' => url('admin/kota')
            ]);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Gagal menambah data kota'
        ]);
    }

    public function setaktif(Request $request)
    {
        $isAktif = $request->isaktif;
        $id      = $request->id;

        if ($isAktif == 1) {
            $this->MstKota->where('IDKota', $id)->update([
                'IsAktif' => 0
            ]);

            $this->ServerLog->insertLog($id, 'Nonaktifkan', 'Data Kota');

            return response()->json([
                'status'  => true,
                'message' => 'Berhasil menonaktifkan data kota'
            ]);
        }

        $this->MstKota->where('IDKota', $id)->update([
            'IsAktif' => 1
        ]);

        $this->ServerLog->insertLog($id, 'Aktifkan', 'Data Kota');

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil mengaktifkan data kota'
        ]);
    }

    public function hapus(Request $request)
    {
        try {
            $id = $request->id;

            $kota = $this->MstKota->where('IDKota', $id)->first();

            if (!$kota) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Data kota tidak ditemukan'
                ]);
            }

            $this->MstKota->where('IDKota', $id)->delete();

            $this->ServerLog->insertLog($id, 'Hapus', 'Data Kota');

            return response()->json([
                'status'  => true,
                'message' => 'Berhasil menghapus data kota'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menghapus data kota: ' . $th->getMessage()
            ]);
        }
    }

    public function get(Request $request)
    {
        $list = $this->MstKota->getDatatables($request);

         return $this->datatablesResponse(
            $request,
            $list,
            $this->MstKota->countAllDatatables(),
            $this->MstKota->countFiltered($request)
        );
    }
}
