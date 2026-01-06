<?php

namespace App\Http\Controllers\Admin\Tagihan;

use DateTime;
use DateTimeZone;
use GuzzleHttp\Client;
use App\Models\TrKasTravel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    protected $IDTravel;

    public function __construct()
    {

        $this->IDTravel = Auth::user()->IDTravel;
    }

    private function getBank()
    {
        return [
            [
                "name" => "Bank Negara Indonesia (BNI)",
                "code" => "BNI",
            ],
            [
                "name" => "Bank Mandiri",
                "code" => "MANDIRI",
            ],
            [
                "name" => "Bank Rakyat Indonesia (BRI)",
                "code" => "BRI",
            ],
            [
                "name" => "Bank Syariah Indonesia (BSI)",
                "code" => "BSI",
            ],
            [
                "name" => "Bank Permata",
                "code" => "PERMATA",
            ],
        ];
    }

    public function index(Request $request)
    {
        $invoice = base64_decode($request->query('inv'));

        $transaksitravel = (new TrKasTravel)->findJoinTravel([
            'NoInvoice' => $invoice,
            'trkastravel.IsVerified' => 0,
        ]);

        return view('admin-page.tagihan.generate_va', [
            'menu' => 'Tagihan Biaya',
            'transaksitravel' => $transaksitravel,
            'NamaBank' => $this->getNamaBank(optional($transaksitravel)->Bank),
        ]);
    }

    public function generateVirtualAccount(Request $request)
    {
        $invoice = $request->query('inv');
        $bank = $request->query('bank');

        $transaksitravel = (new TrKasTravel)->findJoinTravel([
            'NoInvoice' => $invoice,
            'trkastravel.IsVerified' => 0,
        ]);

        $va = $this->createFVA(
            $transaksitravel->NamaTravel,
            $bank,
            $transaksitravel->Kredit
        );

        if (isset($va['id'])) {
            $expired = new DateTime($va['expiration_date']);
            $expired = $expired->format('Y-m-d H:i:s');

            TrKasTravel::where('NoInvoice', $invoice)->update([
                'IDVA' => $va['id'],
                'ExpiredVA' => $expired,
                'Bank' => $va['bank_code'],
                'NoVa' => $va['account_number'],
            ]);

            return response()->json([
                'status' => 'success',
                'redirect' => url('admin/tagihan/Pembayaran?inv=' . base64_encode($invoice)),
                'data' => $va,
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Gagal mendapatkan data',
        ]);
    }

    private function createFVA($nama, $bank, $nominalbayar)
    {
        date_default_timezone_set('Asia/Jakarta');

        $expired_date = new DateTime();
        $expired_date->modify('+1 day');
        $expired_date->setTimezone(new DateTimeZone('UTC'));

        $payload = [
            'external_id' => 'VA_fixed-' . time(),
            'bank_code' => $bank,
            'name' => $nama,
            'is_closed' => true,
            'expected_amount' => (int) $nominalbayar,
            'expiration_date' => $expired_date->format(DateTime::ISO8601),
            'is_single_use' => true,
        ];

        $client = new Client([
            'base_uri' => 'https://api.xendit.co/',
            'headers' => [
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic eG5kX2RldmVsb3BtZW50X09vbUFmT1V0aCtHb3dzWTZMZUpPSHpMQ1p0U2o4NEo5a1hEbitSeGovbUhXK2J5aERRVnhoZz09Og==',
            ],
        ]);

        $response = $client->post('callback_virtual_accounts', [
            'json' => $payload,
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    private function getNamaBank($kodeBank)
    {
        foreach ($this->getBank() as $val) {
            if ($val['code'] === $kodeBank) {
                return $val['name'];
            }
        }
    }
}
