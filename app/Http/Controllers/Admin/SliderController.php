<?php

namespace App\Http\Controllers\Admin;

use App\Models\MstBanner;
use App\Models\MstKonten;
use App\Models\ServerLog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Traits\UploadFileTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{

    use UploadFileTrait;
    private $JenisKonten;
    protected $banner;
    protected $konten;
    public function __construct()
    {
        $this->JenisKonten = 'SLIDER';
        $this->banner = new MstBanner();
        $this->konten = new MstKonten();
    }

    public function index()
    {
        return view('admin-page.slider.index', [
            'menu' => 'Manajemen Slider',
        ]);
    }

    public function tambah()
    {
        return view('admin-page.slider.tambah', [
            'menu' => 'Manajemen Slider',
            'KodeBanner' => $this->banner->generateID(), // pastikan ada method generateID di model
        ]);
    }

    public function edit(Request $request)
    {
        $IDKonten = base64_decode($request->query('id'));
        $konten = MstKonten::find($IDKonten);

        return view('admin-page.slider.tambah', [
            'menu' => 'Manajemen Slider',
            'banner' => $konten,
        ]);
    }

    public function simpan(Request $request)
    {
        $isUpdate = !empty($request->id);
        $IDKonten = $isUpdate ? base64_decode($request->id) : null;

        $insertData = [
            'Author' => auth()->user()->NamaUser,
            'JenisKonten' => $this->JenisKonten
        ];

        // Upload & validasi gambar
        if ($request->hasFile('slider')) {

            $upload = $this->doUpload(
                $request,
                'slider',
                'assets/konten',
                ['jpg', 'jpeg', 'png']
            );

            if ($upload === 'error') {
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal mengupload file! Pastikan format file sesuai dan tidak lebih dari 2MB'
                ]);
            }

            $insertData['GambarKonten'] = $upload;

            // Hapus gambar lama jika update
            if ($isUpdate) {
                $konten = MstKonten::find($IDKonten);
                if ($konten && $konten->GambarKonten) {
                    $this->deleteFile('assets/konten/' . $konten->GambarKonten);
                }
            }
        } else {
            if (!$isUpdate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Gambar tidak boleh kosong',
                ]);
            }
            // jika update tanpa upload baru, biarkan tetap menggunakan gambar lama
        }

        if ($isUpdate) {
            // Update data
            MstKonten::where('IDKonten', $IDKonten)->update($insertData);

            (new ServerLog)->insertLog($IDKonten, 'Edit', 'Slider');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil mengedit data',
                'redirect' => url('admin/Slider')
            ]);
        } else {
            // Tambah data baru
            $insertData['IDKonten'] = MstKonten::generateIDKonten();
            $insertData['IsAktif'] = 1;
            $insertData['TanggalKonten'] = now();

            MstKonten::create($insertData);

            (new ServerLog)->insertLog($insertData['IDKonten'], 'Tambah', 'Slider');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil menambah data',
                'redirect' => url('admin/Slider')
            ]);
        }
    }


    public function setaktif(Request $request)
    {
        $isAktif = $request->query('isaktif');
        $id = $request->query('id');

        $banner = MstBanner::where('KodeBanner', $id)->first();
        if (!$banner) {
            return response()->json([
                'status' => false,
                'message' => 'Banner tidak ditemukan'
            ]);
        }

        $banner->IsAktif = $isAktif == 1 ? 0 : 1;
        $banner->save();

        (new ServerLog)->insertLog($id, $isAktif == 1 ? 'Nonaktifkan' : 'Aktifkan', 'Banner');

        return response()->json([
            'status' => true,
            'message' => $isAktif == 1 ? 'Berhasil menonaktifkan data' : 'Berhasil mengaktifkan data'
        ]);
    }

    public function hapus(Request $request)
    {
        try {
            $id = base64_decode($request->query('id'));

            $konten = MstKonten::find($id);

            if (!$konten) {
                return response()->json([
                    'status' => false,
                    'message' => 'Slider tidak ditemukan'
                ]);
            }

            if ($konten && $konten->GambarKonten) {
                $this->deleteFile('assets/konten/' . $konten->GambarKonten);
            }

            $konten->delete();
            (new ServerLog)->insertLog($id, 'Hapus', 'Slider');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil menghapus slider'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus slider: ' . $th->getMessage()
            ]);
        }
    }

    public function get(Request $request)
    {
        $IDKatKonten = $request->post('IDKatKonten', null);

        if ($IDKatKonten) {
            $this->konten->setIDKatKonten($IDKatKonten);
            // $query->where('IDKatKonten', $IDKatKonten);
        }

        $list = $this->konten
            ->setJenisKonten($this->JenisKonten)
            ->get_datatables();

        // if ($request->post('search.value')) {
        //     $search = $request->post('search.value');
        //     $query->where(function ($q) use ($search) {
        //         $q->where('NamaKonten', 'like', "%$search%")
        //             ->orWhere('GambarKonten', 'like', "%$search%");
        //     });
        // }

        // $totalData = $query->count();

        // if ($request->post('length') != -1) {
        //     $query->skip($request->post('start'))->take($request->post('length'));
        // }

        $data = [];
        $no = $request->post('start');
        foreach ($list as $row) {
            $no++;
            $row->No = $no;
            $data[] = $row;
        }

        return response()->json([
            'draw' => $request->post('draw'),
            'recordsTotal' => $this->konten->count_all_datatables(),
            'recordsFiltered' => $this->konten->count_filtered(),
            'data' => $data
        ]);
    }
}
