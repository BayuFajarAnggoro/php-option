<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransaksiPromo extends Model
{
    use HasFactory;

    protected $table = 'transaksipromo';
    protected $primaryKey = 'IDTransaksi';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IDTransaksi',
        'HargaPromo',
        'IDPaket',
        'IDTravel',
        'IsVerified',
        'TglBerakhir',
        'TglMulai',
    ];

    public function getPromoAktif()
    {
        return DB::table('transaksipromo')
            ->select(
                'Gambar1',
                'NamaPaket',
                'KategoriPaket',
                'TglBerangkat',
                'NamaTravel',
                'NamaKab',
                'TglMulai',
                'TglBerakhir',
                'transaksipromo.IDPaket'
            )
            ->join('mstpaket', 'mstpaket.IDPaket', '=', 'transaksipromo.IDPaket')
            ->join('msttravel', 'msttravel.IDTravel', '=', 'transaksipromo.IDTravel')
            ->join('mstkab', 'mstkab.IDKab', '=', 'msttravel.IDKab')
            ->where('transaksipromo.IsVerified', 1)
            ->whereRaw('DATE(transaksipromo.TglMulai) <= CURRENT_DATE')
            ->whereRaw('DATE(transaksipromo.TglBerakhir) >= CURRENT_DATE')
            ->get();
    }

    // Relasi ke Paket (IDPaket + IDTravel)
    // public function paket()
    // {
    //     return $this->belongsTo(MstPaket::class, 'IDPaket', 'IDPaket')
    //         ->whereColumn('transaksipromo.IDTravel', 'mstpaket.IDTravel');
    // }
}
