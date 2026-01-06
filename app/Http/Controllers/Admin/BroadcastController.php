<?php

namespace App\Http\Controllers\Admin;

use App\Models\Lokasi;
use GuzzleHttp\Client;
use App\Models\MstBanner;
use App\Models\MstKonten;
use App\Models\ServerLog;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Google\Auth\CredentialsLoader;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BroadcastController extends Controller
{
    protected $banner;
    protected $konten;
    protected $pengumuman;
    protected $lokasi;
    protected $token = null;
    protected $topic = null;

    public function __construct()
    {
        $this->banner = new MstBanner();
        $this->konten = new MstKonten();
        $this->pengumuman = new Pengumuman();
        $this->lokasi = new Lokasi();
    }

    public function index()
    {
        return view('admin-page.broadcast.index', [
            'menu' => 'Broadcast'
        ]);
    }

    public function tambah()
    {
        return view('admin-page.broadcast.tambah', [
            'menu'       => 'Broadcast',
            'KodeBanner' => $this->banner->generateID()
        ]);
    }

    public function edit(Request $request)
    {
        $id = e(base64_decode($request->query('id')));

        return view('admin-page.broadcast.tambah', [
            'menu'        => 'Broadcast',
            'pengumuman'  => $this->pengumuman->find($id),
            'prov'        => $this->lokasi->setIDProv(null)->findProvinsi()
        ]);
    }

    public function simpan(Request $request)
    {
        $data = $request->all();
        $isUpdate = !empty($data['id']);
        $IDPengumuman = e($data['id'] ?? null);

        $datainsert = [
            'IDProv' => e($data['prov']),
            'Isi'    => e($data['narasi'])
        ];

        $IDProv = $datainsert['IDProv'];
        $Isi    = $datainsert['Isi'];

        if ($isUpdate) {

            Pengumuman::where('IDPengumuman', $IDPengumuman)
                ->update($datainsert);

            (new ServerLog)->insertLog($IDPengumuman, 'Edit', 'Broadcast');

            return response()->json([
                'status'   => true,
                'message'  => 'Berhasil mengedit data',
                'redirect' => url('admin/Broadcast')
            ]);
        }

        $datainsert['DiBaca']  = "0";
        $datainsert['Tanggal'] = now();

        Pengumuman::create($datainsert);

        $kode = $this->pengumuman->getIdLast();

        (new ServerLog)->insertLog($kode, 'Tambah', 'Broadcast');

        $topic = 'prov_' . $IDProv;

       $t =  $this->sendNotifBroadcast(
            'pengumuman',
            $Isi,
            $topic
        );

        return response()->json([
            'status'   => true,
            'message'  => 'Berhasil menambah data',
            'redirect' => url('admin/Broadcast'),
            't'    => $t,
        ]);
    }

    public function hapus(Request $request)
    {
        try {
            $id = e(base64_decode($request->query('id')));

            Pengumuman::where('IDPengumuman', $id)->delete();

            (new ServerLog)->insertLog($id, 'Hapus', 'Banner');

            return response()->json([
                'status'  => true,
                'message' => 'Berhasil menghapus data'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menghapus data'
            ]);
        }
    }

    public function get(Request $request)
    {
        $where = 'pengumuman.IDProv IS NOT NULL';

        $list = $this->pengumuman->get_datatables($where);

        $data = [];
        $no = $request->post('start');

        foreach ($list as $row) {
            $no++;
            $row->No = $no;
            $data[] = $row;
        }

        return response()->json([
            'draw'            => $request->post('draw'),
            'recordsTotal'    => $this->pengumuman->count_all($where),
            'recordsFiltered' => $this->pengumuman->count_filtered($where),
            'data'            => $data
        ]);
    }

    public function getTopic()
    {
        return $this->topic;
    }

    public function setTopic($topic)
    {
        $this->topic = $topic;
        return $this;
    }

    public function getToken()
    {
        return $this->token;
    }

    public function setToken($token)
    {
        $this->token = $token;
        return $this;
    }

    public function sendNotifBroadcast($title, $message, $topic)
    {
        $this->topic = $topic;
        $this->token = null;

        return $this->sendNotifV2($title, $message);
    }

    private function sendNotifV2($title, $message)
    {
        $credentialPath = storage_path('app/firebase/haromain-afindo-firebase-adminsdk-qzlal-87b11d086c.json');


        $scope = 'https://www.googleapis.com/auth/firebase.messaging';

        $credentials = CredentialsLoader::makeCredentials(
            [$scope],
            json_decode(file_get_contents($credentialPath), true)
        );


        $authToken = $credentials->fetchAuthToken();
        $accessToken = $authToken['access_token'] ?? null;

        if (!$accessToken) {
            return false;
        }

        $client = new Client([
            'base_uri' => 'https://fcm.googleapis.com',
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type'  => 'application/json',
            ],
        ]);

        $payload = [
            'message' => [
                'notification' => [
                    'title' => $title,
                    'body'  => $message,
                ],
            ],
        ];

        if ($this->getToken()) {
            $payload['message']['token'] = $this->getToken();
        } elseif ($this->getTopic()) {
            $payload['message']['topic'] = $this->getTopic();
        } else {
            return false;
        }

        $response = $client->post(
            '/v1/projects/haromain-afindo/messages:send',
            ['json' => $payload]
        );

        return $response->getBody()->getContents();
    }
}
