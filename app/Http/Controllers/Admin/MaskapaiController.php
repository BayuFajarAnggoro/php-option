<?php

namespace App\Http\Controllers\Admin;

use App\Models\MstMaskapai;
use App\Models\ServerLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\DatatablesResponse;
use App\Traits\UploadFileTrait;

class MaskapaiController extends Controller
{
    use UploadFileTrait, DatatablesResponse;

    public function __construct(
        protected MstMaskapai $MstMaskapai,
        protected ServerLog $ServerLog
    ) {}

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

        $dataMaskapai = $this->MstMaskapai->where('id_maskapai', $IDMaskapai)->first();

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
            $this->MstMaskapai->where('id_maskapai', $id)->update([
                'isactive' => 0
            ]);

            $this->ServerLog->insertLog($id, 'Nonaktifkan', 'Data Maskapai');

            return response()->json([
                'status'  => true,
                'message' => 'Berhasil menonaktifkan data Maskapai'
            ]);
        }

        $this->MstMaskapai->where('id_maskapai', $id)->update([
            'isactive' => 1
        ]);

        $this->ServerLog->insertLog($id, 'Aktifkan', 'Data Maskapai');

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil mengaktifkan data maskapai'
        ]);
    }

    public function hapus(Request $request)
    {
        try {
            $id = $request->id;

            $maskapai = $this->MstMaskapai->where('id_maskapai', $id)->first();

            if (!$maskapai) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Data kota tidak ditemukan'
                ]);
            }

            $this->MstMaskapai->where('id_maskapai', $id)->delete();

            $this->ServerLog->insertLog($id, 'Hapus', 'Data maskapai');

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
        $list = $this->MstMaskapai->getDatatables($request);

        return $this->datatablesResponse(
            $request,
            $list,
            $this->MstMaskapai->countAllDatatables(),
            $this->MstMaskapai->countFiltered($request)
        );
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

            $this->MstMaskapai->where('id_maskapai', $IDMaskapai)->update($maskapaiData);

            $this->ServerLog->insertLog($IDMaskapai, 'Edit', 'Data Maskapai');

            return response()->json([
                'status'   => true,
                'message'  => 'Berhasil mengedit data maskapai',
                'redirect' => url('admin/maskapai')
            ]);
        }

        $result = $this->MstMaskapai->create($maskapaiData);

        if ($result) {
            $this->ServerLog->insertLog($result->id_maskapai, 'Tambah', 'Data Maskapai');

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
