<?php

namespace App\Http\Controllers\Admin;

use App\Models\MstKota;
use App\Models\ServerLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KotaController extends Controller
{

    public function __construct(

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

        $dataKota = MstKota::where('IDKota', $IDKota)->first();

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

        /* === UPDATE === */
        if ($IDKota) {

            MstKota::where('IDKota', $IDKota)->update($kotaData);

            (new ServerLog)->insertLog($IDKota, 'Edit', 'Data Kota');

            return response()->json([
                'status'   => true,
                'message'  => 'Berhasil mengedit data kota',
                'redirect' => url('admin/kota')
            ]);
        }

        $newID = MstKota::generateIDKota();
        $kotaData['IDKota'] = $newID;

        $result = MstKota::create($kotaData);

        if ($result) {
            (new ServerLog)->insertLog($newID, 'Tambah', 'Data Kota');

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
            MstKota::where('IDKota', $id)->update([
                'IsAktif' => 0
            ]);

            (new ServerLog)->insertLog($id, 'Nonaktifkan', 'Data Kota');

            return response()->json([
                'status'  => true,
                'message' => 'Berhasil menonaktifkan data kota'
            ]);
        }

        MstKota::where('IDKota', $id)->update([
            'IsAktif' => 1
        ]);

        (new ServerLog)->insertLog($id, 'Aktifkan', 'Data Kota');

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil mengaktifkan data kota'
        ]);
    }

    public function hapus(Request $request)
    {
        try {
            $id = $request->id;

            $kota = MstKota::where('IDKota', $id)->first();

            if (!$kota) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Data kota tidak ditemukan'
                ]);
            }

            MstKota::where('IDKota', $id)->delete();

            (new ServerLog)->insertLog($id, 'Hapus', 'Data Kota');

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
        $start = $request->start ?? 0;

        $list = MstKota::getDatatables($request);

        $data = [];
        $no   = $start;

        foreach ($list as $row) {
            $no++;
            $row->No = $no;
            $data[] = $row;
        }

        return response()->json([
            "draw"            => intval($request->draw),
            "recordsTotal"    => MstKota::countAllDatatables(),
            "recordsFiltered" => MstKota::countFiltered($request),
            "data"            => $data,
        ]);
    }
}
