<?php

namespace App\Http\Controllers\Admin;

use App\Models\MstTravel;
use App\Models\ServerLog;
use App\Models\UserLogin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{


    public function index()
    {
        return view('admin-page.user.index', [
            'menu' => 'Manajemen User'
        ]);
    }

    public function tambah()
    {
        return view('admin-page.user.tambah', [
            'menu' => 'Manajemen User',
            'travel' => MstTravel::where('StatusAkun', 'Aktif')->get()
        ]);
    }

    public function edit(Request $request)
    {
        $username = base64_decode($request->query('u'));

        $userlogin = UserLogin::where('UserName', $username)->first();

        return view('admin-page.user.tambah', [
            'menu' => 'Manajemen User',
            'travel' => MstTravel::where('StatusAkun', 'Aktif')->get(),
            'userlogin' => $userlogin
        ]);
    }

    public function simpan(Request $request)
    {
        $data = $request->all();
        $isUpdate = !empty($data['id']);
        $oldFoto = $data['old_Foto'] ?? null;

        unset($data['id'], $data['old_Foto'],$data['_token']);

        if ($isUpdate) {

            if ($request->hasFile('Foto')) {
                $file = $request->file('Foto');
                if (!$file->isValid()) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Gagal mengupload file'
                    ]);
                }

                $filename = uniqid() . '.' . $file->extension();
                $file->move(public_path('assets/foto-profil'), $filename);
                $data['Foto'] = $filename;

                if ($oldFoto && File::exists(public_path('assets/foto-profil/' . $oldFoto))) {
                    File::delete(public_path('assets/foto-profil/' . $oldFoto));
                }
            } else {
                unset($data['Foto']);
            }

            if (!empty($data['IDTravel'])) {
                $data['LevelID'] = 2;
            } else {
                $data['LevelID'] = 1;
                $data['IDTravel'] = null;
            }

            if (!empty($data['UserPsw'])) {
                $data['UserPsw'] = md5($data['UserPsw']);
            } else {
                unset($data['UserPsw']);
            }

            UserLogin::where('UserName', $data['UserName'])->update($data);
            (new ServerLog)->insertLog($data['UserName'], 'Edit', 'User Login');
            return response()->json([
                'status' => true,
                'message' => 'Berhasil mengedit data',
                'redirect' => url('admin/User')
            ]);
        }

        if (UserLogin::where('UserName', $data['UserName'])->exists()) {
            return response()->json(['status' => false, 'message' => 'Username sudah digunakan']);
        }

        if (UserLogin::where('Email', $data['Email'])->exists()) {
            return response()->json(['status' => false, 'message' => 'Email sudah digunakan']);
        }

        if (UserLogin::where('HPNo', $data['HPNo'])->exists()) {
            return response()->json(['status' => false, 'message' => 'No HP sudah digunakan']);
        }

        if ($request->hasFile('Foto')) {
            $file = $request->file('Foto');
            if (!$file->isValid()) {
                return response()->json(['status' => false, 'message' => 'Gagal mengupload file']);
            }

            $filename = uniqid() . '.' . $file->extension();
            $file->move(public_path('assets/foto-profil'), $filename);
            $data['Foto'] = $filename;
        }

        if (!empty($data['IDTravel'])) {
            $data['LevelID'] = 2;
        } else {
            $data['LevelID'] = 1;
            $data['IDTravel'] = null;
        }

        $data['UserStatus'] = 1;
        $data['IsAktif'] = 1;
        $data['UserPsw'] = md5($data['UserPsw']);

        UserLogin::create($data);
        (new ServerLog)->insertLog($data['UserName'], 'Tambah', 'User Login');
        return response()->json([
            'status' => true,
            'message' => 'Berhasil menambah data',
            'redirect' => url('admin/User')
        ]);
    }

    public function setaktif(Request $request)
    {
        $isAktif = $request->query('isaktif');
        $username = $request->query('username');

        if ($isAktif == 1) {
            UserLogin::where('UserName', $username)->update(['IsAktif' => 0]);
            (new ServerLog)->insertLog($username, 'Nonaktifkan', 'User Login');
            return response()->json([
                'status' => true,
                'message' => 'Berhasil menonaktifkan ' . $username
            ]);
        }

        UserLogin::where('UserName', $username)->update(['IsAktif' => 1]);
        (new ServerLog)->insertLog($username, 'Aktifkan', 'User Login');
        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengaktifkan ' . $username
        ]);
    }

    public function hapus(Request $request)
    {
        try {
            $username = $request->query('username');
            $foto = $request->query('foto');

            UserLogin::where('UserName', $username)->delete();

            if ($foto && File::exists(public_path('assets/foto-profil/' . $foto))) {
                File::delete(public_path('assets/foto-profil/' . $foto));
            }

            (new ServerLog)->insertLog($username, 'Hapus', 'User Login');
            return response()->json([
                'status' => true,
                'message' => 'Berhasil menghapus ' . $username
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => true,
                'message' => 'Gagal menghapus data'
            ]);
        }
    }

    public function get(Request $request)
    {
        $list = UserLogin::getDatatables();

        $data = [];
        $no = $request->input('start');

        foreach ($list as $row) {
            $no++;
            $row->No = $no;
            $data[] = $row;
        }

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => UserLogin::countAll(),
            'recordsFiltered' => UserLogin::countFiltered(),
            'data' => $data
        ]);
    }
}
