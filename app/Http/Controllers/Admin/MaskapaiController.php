<?php

namespace App\Http\Controllers\Admin;

use App\Models\MstMaskapai;
use App\Models\ServerLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\UploadFileTrait;

class MaskapaiController extends Controller
{
    use UploadFileTrait;

    public function __construct() {}

    public function index()
    {
        return view('admin-page.maskapai.index', [
            'menu' => 'Data Maskapai'
        ]);
    }

    public function tambah()
    {
        return view('admin-page.maskapai.tambah', [
            'menu' => 'Data Maskapai'
        ]);
    }

    public function edit(Request $request)
    {
        $IDMaskapai = base64_decode($request->id);

        $dataMaskapai = MstMaskapai::where('id_maskapai', $IDMaskapai)->first();

        return view('admin-page.maskapai.tambah', [
            'menu' => 'Data Maskapai',
            'data' => $dataMaskapai
        ]);
    }



    public function setaktif(Request $request)
    {
        $isAktif = $request->isaktif;
        $id      = $request->id;

        if ($isAktif == 1) {
            MstMaskapai::where('id_maskapai', $id)->update([
                'isactive' => 0
            ]);

            (new ServerLog)->insertLog($id, 'Nonaktifkan', 'Data Maskapai');

            return response()->json([
                'status'  => true,
                'message' => 'Berhasil menonaktifkan data Maskapai'
            ]);
        }

        MstMaskapai::where('id_maskapai', $id)->update([
            'isactive' => 1
        ]);

        (new ServerLog)->insertLog($id, 'Aktifkan', 'Data Maskapai');

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil mengaktifkan data maskapai'
        ]);
    }

    public function hapus(Request $request)
    {
        try {
            $id = $request->id;

            $maskapai = MstMaskapai::where('id_maskapai', $id)->first();

            if (!$maskapai) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Data kota tidak ditemukan'
                ]);
            }

            MstMaskapai::where('id_maskapai', $id)->delete();

            (new ServerLog)->insertLog($id, 'Hapus', 'Data maskapai');

            return response()->json([
                'status'  => true,
                'message' => 'Berhasil menghapus data maskapai'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menghapus data maskapai: ' . $th->getMessage()
            ]);
        }
    }

    public function get(Request $request)
    {
        $start = $request->start ?? 0;

        $list = MstMaskapai::getDatatables($request);

        $data = [];
        $no   = $start;

        foreach ($list as $row) {
            $no++;
            $row->No = $no;
            $data[] = $row;
        }

        return response()->json([
            "draw"            => intval($request->draw),
            "recordsTotal"    => MstMaskapai::countAllDatatables(),
            "recordsFiltered" => MstMaskapai::countFiltered($request),
            "data"            => $data,
        ]);
    }



    public function simpan(Request $request)
    {
        $IDMaskapai = $request->id;

        $maskapaiData = [
            'maskapai' => $request->maskapai,
            'isactive'  => 1,
        ];

        if ($request->hasFile('logo')) {
            $upload = $this->doUpload(
                $request,
                'logo',
                'assets/maskapai',
                [
                    'png',
                    'jpg',
                    'jpeg'
                ]
            );

            if ($upload === false) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Gagal mengupload logo! Pastikan format file sesuai dan tidak lebih dari 2MB'
                ]);
            }

            $maskapaiData['logo'] = $upload;

            if ($IDMaskapai && $request->filled('old_logo')) {
                $this->deleteFile('assets/maskapai/' . $request->old_logo);
            }
        }

        if ($IDMaskapai) {

            MstMaskapai::where('id_maskapai', $IDMaskapai)->update($maskapaiData);

            (new ServerLog)->insertLog($IDMaskapai, 'Edit', 'Data Maskapai');

            return response()->json([
                'status'   => true,
                'message'  => 'Berhasil mengedit data maskapai',
                'redirect' => url('admin/maskapai')
            ]);
        }

        $result = MstMaskapai::create($maskapaiData);

        if ($result) {
            (new ServerLog)->insertLog($result->id_maskapai, 'Tambah', 'Data Maskapai');

            return response()->json([
                'status'   => true,
                'message'  => 'Berhasil menambah data maskapai',
                'redirect' => url('admin/maskapai')
            ]);
        }

        if ($upload) {

            $this->deleteFile('assets/maskapai/' . $upload);
        }
        return response()->json([
            'status'  => false,
            'message' => 'Gagal menambah data maskapai'
        ]);
    }
}
