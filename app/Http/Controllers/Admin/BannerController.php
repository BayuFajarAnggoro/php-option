<?php

namespace App\Http\Controllers\Admin;

use App\Models\MstBanner;
use App\Models\ServerLog;
use Illuminate\Http\Request;
use App\Traits\UploadFileTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    use UploadFileTrait;

    protected $banner;
    protected $serverlog;
    public function __construct()
    {
        $this->banner = new MstBanner();
        $this->serverlog = new ServerLog();
    }

    public function index()
    {
        return view('admin-page.banner.index', [
            'menu' => 'Manajemen Banner'
        ]);
    }

    public function tambah()
    {
        return view('admin-page.banner.tambah', [
            'menu' => 'Manajemen Banner',
            'KodeBanner' => $this->banner->generateID()
        ]);
    }

    public function edit(Request $request)
    {
        $id = base64_decode($request->id);

        return view('admin-page.banner.tambah', [
            'menu' => 'Manajemen Banner',
            'banner' => MstBanner::where('KodeBanner', $id)->first()
        ]);
    }

    public function simpan(Request $request)
    {
        $data = $request->all();

        $isUpdate   = !empty($data['id']);
        $kodeBanner = $data['id'] ?? null;
        $oldFoto    = $data['old_Gambar'] ?? '';

        $bannerData = [
            'Keterangan1' => $data['Keterangan1'] ?? null,
            'Keterangan2' => $data['Keterangan2'] ?? null,
        ];

        if ($isUpdate) {

            // upload gambar jika ada
             if ($request->file('Gambar')) {

                $upload = $this->doUpload(
                    $request,
                    'Gambar',
                    'assets/banner',
                    ['jpg', 'png', 'jpeg']
                );

                if ($upload === 'error') {
                    return response()->json([
                        'status'  => false,
                        'message' => 'Gagal mengupload file! Pastikan format file sesuai dan tidak lebih dari 2MB'
                    ]);
                }

                $bannerData['Gambar'] = $upload;

                if ($oldFoto) {
                    $this->deleteFile('assets/banner/' . $oldFoto);
                }
            }

            MstBanner::where('KodeBanner', $kodeBanner)->update($bannerData);

            (new ServerLog)->insertLog($kodeBanner, 'Edit', 'Banner');

            return response()->json([
                'status'   => true,
                'message'  => 'Berhasil mengedit data',
                'redirect' => url('admin/Banner')
            ]);
        }

        if (!$request->file('Gambar')) {
            return response()->json([
                'status'  => false,
                'message' => 'Gambar tidak boleh kosong'
            ]);
        }


        $upload = $this->doUpload(
            $request,
            'Gambar',
            'assets/banner',
            ['jpg', 'png', 'jpeg']
        );

        if ($upload === 'error') {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal mengupload file! Pastikan format file sesuai dan tidak lebih dari 2MB'
            ]);
        }

        $bannerData['KodeBanner'] = $this->banner->generateID();
        $bannerData['Gambar']     = $upload;
        $bannerData['IsAktif']    = 1;

        MstBanner::create($bannerData);

        // log
        (new ServerLog)->insertLog($bannerData['KodeBanner'], 'Tambah', 'Banner');

        return response()->json([
            'status'   => true,
            'message'  => 'Berhasil menambah data',
            'redirect' => url('admin/Banner')
        ]);
    }

    public function setaktif(Request $request)
    {
        $isAktif = $request->isaktif;
        $id = $request->id;

        if ($isAktif == 1) {
            MstBanner::where('KodeBanner', $id)->update(['IsAktif' => 0]);
            $this->serverlog->insertLog($id, 'Nonaktifkan', 'Banner');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil menonaktifkan data'
            ]);
        }

        MstBanner::where('KodeBanner', $id)->update(['IsAktif' => 1]);
        $this->serverlog->insertLog($id, 'Aktifkan', 'Banner');


        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengaktifkan data'
        ]);
    }

    public function hapus(Request $request)
    {
        try {
            $id = $request->id;
            $foto = $request->foto;

            MstBanner::where('KodeBanner', $id)->delete();

            if ($foto && File::exists(public_path('assets/banner/' . $foto))) {
                File::delete(public_path('assets/banner/' . $foto));
            }
            $this->serverlog->insertLog($id, 'Hapus', 'Banner');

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
        $columns = ['KodeBanner', 'Keterangan1', 'Keterangan2'];

        $query = MstBanner::query();

        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($q) use ($search) {
                $q->where('KodeBanner', 'like', "%$search%")
                    ->orWhere('Keterangan1', 'like', "%$search%")
                    ->orWhere('Keterangan2', 'like', "%$search%");
            });
        }

        $recordsFiltered = $query->count();
        $recordsTotal = MstBanner::count();

        if ($request->order) {
            $colIndex = $request->order[0]['column'];
            $dir = $request->order[0]['dir'];
            $query->orderBy($columns[$colIndex], $dir);
        }

        $data = $query
            ->offset($request->start)
            ->limit($request->length)
            ->get();

        $no = $request->start;
        foreach ($data as $row) {
            $no++;
            $row->No = $no;
        }

        return response()->json([
            'draw' => intval($request->draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }
}
