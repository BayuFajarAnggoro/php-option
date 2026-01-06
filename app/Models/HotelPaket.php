<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelPaket extends Model
{
    use HasFactory;

    protected $table = 'hotelpaket';
    // protected $primaryKey = 'IDHotel';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IDHotel',
        'NamaHotel',
        'AlamatHotel',
        'Bintang',
        'TglMasuk',
        'TglKeluar',
        'KoorLat',
        'KoorLong',
        'IDPaket',
        'IDTravel'
    ];

    protected $limit = -1;
    protected $page = 0;
    protected $cari = null;
    protected $whereConditions = [];
    protected $tglHariIni;

    public function setLimit(int $limit)
    {
        $this->limit = $limit;
        return $this;
    }

    public function getLimit()
    {
        return $this->limit;
    }

    public function setPage(int $page)
    {
        $this->page = $page;
        return $this;
    }

    public function getPage()
    {
        return $this->page;
    }

    public function setCari(?string $cari)
    {
        $this->cari = $cari;
        return $this;
    }

    public function getCari()
    {
        return $this->cari;
    }

    public function generateID()
    {
        $lastID = $this->max('IDHotel');

        if (!$lastID) {
            return 'HTL-0000001';
        }

        $lastDigit = substr($lastID, -7);
        $newLastDigit = str_pad((int)$lastDigit + 1, 7, '0', STR_PAD_LEFT);
        $newID = substr_replace($lastID, $newLastDigit, -7);

        return $newID;
    }

    public function findByPaket($IDTravel, $IDPaket)
    {
        date_default_timezone_set("Asia/Jakarta");
        $this->tglHariIni = date('Y-m-d');

        // Simpan kondisi sementara
        $this->whereConditions = [
            'hp.IDTravel' => $IDTravel,
            'hp.IDPaket' => $IDPaket
        ];

        return $this->findAll();
    }

    private function findAll()
    {
        $query = DB::table('hotelpaket as hp')
            ->join('mstpaket as pk', function ($join) {
                $join->on('pk.IDTravel', '=', 'hp.IDTravel')
                    ->on('pk.IDPaket', '=', 'hp.IDPaket');
            })
            ->select('hp.*', 'pk.NamaPaket');

        // Apply kondisi yang sudah disimpan
        if (!empty($this->whereConditions)) {
            $query->where($this->whereConditions);
        }

        // Filter tanggal
        if ($this->tglHariIni) {
            $tgl = $this->tglHariIni;
            $query->whereRaw("(DATE('$tgl') BETWEEN hp.TglMasuk AND hp.TglKeluar)");
        }

        // Search
        if ($this->getCari()) {
            $cari = $this->getCari();
            $query->where(function ($q) use ($cari) {
                $q->where('hp.NamaHotel', 'like', "%$cari%")
                    ->orWhere('hp.AlamatHotel', 'like', "%$cari%");
            });
        }

        // Pagination
        if ($this->getLimit() > 0) {
            $query->limit($this->getLimit())
                ->offset($this->getPage());
        }

        return $query->get()->toArray();
    }

    // protected $casts = [
    //     'Bintang' => 'integer',
    //     'TglMasuk' => 'date',
    //     'TglKeluar' => 'date',
    // ];
}
