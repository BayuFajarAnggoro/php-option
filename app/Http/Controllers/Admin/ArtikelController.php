<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MstKonten as Konten;
use App\Models\MstKategoriKonten;
use App\Models\ServerLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\UploadFileTrait;

class ArtikelController extends Controller
{
    use UploadFileTrait;

    protected string $jenisKonten = 'ARTIKEL';

    protected Konten $konten;
    protected MstKategoriKonten $katkonten;
    protected ServerLog $serverlog;

    public function __construct(Konten $konten, MstKategoriKonten $katkonten, ServerLog $serverlog)
    {
        $this->konten = $konten;
        $this->katkonten = $katkonten;
        $this->serverlog = $serverlog;
    }

    public function index()
    {
        return view('admin-page.artikel.index', [
            'menu' => 'Manajemen Artikel',
            'kategori_konten' => $this->katkonten
                ->where('JenisKonten', $this->jenisKonten)
                ->get()
        ]);
    }

    public function tambah()
    {
        return view('admin-page.artikel.tambah', [
            'menu' => 'Manajemen Artikel',
            'kategori_konten' => $this->katkonten
                ->where('JenisKonten', $this->jenisKonten)
                ->get()
        ]);
    }

    public function edit(Request $request)
    {
        $id = base64_decode($request->query('id'));

        return view('admin-page.artikel.tambah', [
            'menu' => 'Manajemen Artikel',
            'data' => $this->konten->find($id),
            'kategori_konten' => $this->katkonten
                ->where('JenisKonten', $this->jenisKonten)
                ->get()
        ]);
    }

    public function simpan(Request $request)
    {
        $id = $request->input('id');

        $data = [
            'JudulKonten'   => $request->JudulKonten,
            'IsiKonten'     => $request->IsiKonten,
            'Author'        => $request->Author ?? Auth::user()->NamaUser,
            'JenisKonten'   => $this->jenisKonten,
            'TanggalKonten' => $request->TanggalKonten,
            'IsAktif'       => 1,
            'IDKatKonten'   => $request->IDKatKonten,
            'Lat'           => $request->Lat,
            'Lng'           => $request->Lng,
        ];

        if ($request->hasFile('GambarKonten')) {
            $upload = $this->doUpload(
                $request,
                'GambarKonten',
                'assets/konten',
                ['jpg', 'jpeg', 'png', 'gif']
            );

            if ($upload === 'error') {
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal mengupload gambar! Maksimal 2MB'
                ]);
            }

            $data['GambarKonten'] = $upload;

            if ($id && $request->filled('old_GambarKonten')) {
                $this->deleteFile('assets/konten/' . $request->old_GambarKonten);
            }
        }

        if ($request->is_remove == 1) {

            if ($request->filled('old_GambarKonten')) {
                $this->deleteFile('assets/konten/' . $request->old_GambarKonten);
            }

            $data['GambarKonten'] = null;
        }

        if ($id) {

            $this->konten->where('IDKonten', $id)->update($data);
            $this->serverlog->insertLog($id, 'Edit', 'Artikel');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil mengedit artikel',
                'redirect' => route('admin.artikel.index')
            ]);
        }

        $data['IDKonten'] = $this->konten->generateIDKonten();
        $data['IsRekomendasi'] = 0;

        $this->konten->create($data);
        $this->serverlog->insertLog($data['IDKonten'], 'Tambah', 'Artikel');

        return response()->json([
            'status' => true,
            'message' => 'Berhasil menambah artikel',
            'redirect' => route('admin.artikel.index')
        ]);
    }

    public function setRekomendasi(Request $request)
    {
        $id = $request->query('id');
        $isRekomendasi = $request->query('isrekomendasi');

        $this->konten
            ->where('IDKonten', $id)
            ->update([
                'IsRekomendasi' => $isRekomendasi == 1 ? 0 : 1
            ]);

        $status = $isRekomendasi == 1 ? 'Nonaktifkan Rekomendasi' : 'Aktifkan Rekomendasi';
        $this->serverlog->insertLog($id, $status, 'Artikel');

        return response()->json([
            'status' => true,
            'message' => $isRekomendasi == 1
                ? 'Artikel tidak lagi direkomendasikan'
                : 'Artikel berhasil direkomendasikan'
        ]);
    }

    public function setAktif(Request $request)
    {
        $id = $request->query('id');
        $isAktif = $request->query('isaktif');

        $this->konten
            ->where('IDKonten', $id)
            ->update([
                'IsAktif' => $isAktif == 1 ? 0 : 1
            ]);

        $status = $isAktif == 1 ? 'Nonaktifkan' : 'Aktifkan';
        $this->serverlog->insertLog($id, $status, 'Artikel');
        return response()->json([
            'status' => true,
            'message' => $isAktif == 1
                ? 'Berhasil menonaktifkan artikel'
                : 'Berhasil mengaktifkan artikel'
        ]);
    }

    public function hapus(Request $request)
    {
        try {
            $id = $request->query('id');

            $artikel = $this->konten->where('IDKonten', $id)->first();

            if (!$artikel) {
                return response()->json([
                    'status' => false,
                    'message' => 'Artikel tidak ditemukan'
                ]);
            }

            if (!empty($artikel->GambarKonten)) {
                $this->deleteFile('assets/konten/' . $artikel->GambarKonten);
            }

            $artikel->delete();
            $this->serverlog->insertLog($id, 'Hapus', 'Artikel');

            return response()->json([
                'status' => true,
                'message' => 'Berhasil menghapus artikel'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus artikel: ' . $e->getMessage()
            ], 409);
        }
    }

    public function get(Request $request)
    {

        $IDKatKonten = $request->input('IDKatKonten', '');

        if (!empty($IDKatKonten)) {
            $this->konten->setIDKatKonten($IDKatKonten);
        }

        $list = $this->konten
            ->setJenisKonten($this->jenisKonten)
            ->get_datatables();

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
