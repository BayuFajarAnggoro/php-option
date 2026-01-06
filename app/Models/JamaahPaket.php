<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JamaahPaket extends Model
{
    use HasFactory;

    protected $table = 'jamaahpaket';
    // protected $primaryKey = null; // karena composite key
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'TanggalBooking',
        'IDPaket',
        'IDPerson',
        'IDTravel',
        'IDCabang',
        'Keterangan',
        'IsPaid',
        'NoInvoice',
        'TglAwalTrack',
        'TglAkhirTrack',
        'VerifyPaidDate',
        'VerifyPaidUser',
        'IDPersonAgen',
        'StatusJamaah',
        'NarasiTestimoni',
        'InfoTagihan',
        'InfoTerbayar',
        'InfoSisaTagihan',
        'NominalPaid',
        'NoTransaksi',
        'JumlahTrip',
        'PotonganVoucher',
        'RatingTestimoni',
        'TypeKamar',
        'TanggalInvoice',
        'TanggalTestimoni'
    ];
    protected array $column_order = [null];
    protected array $column_search = ['mstperson.NamaJamaah'];
    protected array $order = ['IDPerson' => 'desc'];
    // paging / query helpers
    protected int $limit = 0;
    protected int $page = 0;
    protected $cari = null;

    public function getDetail($IDTravel, $IDPaket, $IDPerson)
    {
        $result = $this->findAll(function ($query) use ($IDTravel, $IDPaket, $IDPerson) {
            $query->where([
                'jp.IDTravel' => $IDTravel,
                'jp.IDPaket' => $IDPaket,
                'jp.IDPerson' => $IDPerson
            ]);
        });

        if (count($result) <= 0) return null;
        return $result[0];
    }

    public function findAllPaidJamaah($IDTravel, $IDPaket)
    {
        return $this->findAll(function ($query) use ($IDTravel, $IDPaket) {
            $query->whereRaw("(pk.TglPulang IS NULL OR DATE(pk.TglPulang) >= CURDATE())")
                ->where([
                    'jp.IsPaid'   => 1,
                    'jp.IDTravel' => $IDTravel,
                    'jp.IDPaket'  => $IDPaket,
                ]);
        });
    }

    public function findPaidJamaah($IDPerson)
    {
        return $this->findAll(function ($query) use ($IDPerson) {
            $query->whereRaw("(pk.TglPulang IS NULL OR DATE(pk.TglPulang) >= CURDATE())")
                ->where([
                    'jp.IsPaid'   => 1,
                    'jp.IDPerson' => $IDPerson,
                ])
                ->orderByRaw("
                        CASE
                            WHEN CURDATE() BETWEEN pk.TglBerangkat AND pk.TglPulang THEN 0
                            ELSE 1
                        END,
                        ABS(DATEDIFF(pk.TglBerangkat, CURDATE())) ASC
                  ");
        });
    }

    public function findByPaket($IDTravel, $IDPaket)
    {
        return $this->findAll(function ($query) use ($IDTravel, $IDPaket) {
            $query->where([
                'jp.IDTravel' => $IDTravel,
                'jp.IDPaket'  => $IDPaket
            ]);
        });
    }

    public function findByAgen($IDPerson)
    {
        return $this->findAll(function ($query) use ($IDPerson) {
            $query->whereRaw(
                "DATE(pk.TglBerangkat) < CURDATE()
                 OR (pk.TglPulang IS NULL OR DATE(pk.TglPulang) < CURDATE())"
            )
                ->where(['jp.IDPersonAgen' => $IDPerson]);
        });
    }

    public function findByPerson($IDPerson)
    {
        return $this->findAll(function ($query) use ($IDPerson) {
            $query->where(['jp.IDPerson' => $IDPerson]);
        });
    }

    public function findHistoryPerson($IDPerson)
    {
        return $this->findAll(function ($query) use ($IDPerson) {
            $query->whereRaw("((pk.TglBerangkat IS NOT NULL AND DATE(pk.TglBerangkat) < CURDATE()) AND (pk.TglPulang IS NOT NULL AND DATE(pk.TglPulang) <= CURDATE()))")
                ->where(['jp.IDPerson' => $IDPerson]);
        });
    }

    public function findHistoryAgen($IDPerson)
    {
        return $this->findAll(function ($query) use ($IDPerson) {
            $query->whereRaw("((pk.TglBerangkat IS NOT NULL AND DATE(pk.TglBerangkat) < CURDATE()) AND (pk.TglPulang IS NOT NULL AND DATE(pk.TglPulang) <= CURDATE()))")
                ->where(['jp.IDPersonAgen' => $IDPerson]);
        });
    }

    public function cekPersonTerdaftar($IDTravel, $IDPaket, $IDPerson)
    {
        return $this->findAll(function ($query) use ($IDTravel, $IDPaket, $IDPerson) {
            $query->where([
                'jp.IDTravel' => $IDTravel,
                'jp.IDPaket'  => $IDPaket,
                'jp.IDPerson' => $IDPerson
            ]);
        });
    }

    public function findPeserta($IDTravel, $IDPaket)
    {
        return $this->findAll(function ($query) use ($IDTravel, $IDPaket) {
            $query->where([
                'jp.IDTravel' => $IDTravel,
                'jp.IDPaket'  => $IDPaket
            ]);
        });
    }

    public function getDokumenSyarat($IDTravel, $IDPaket, $IDPerson)
    {
        return DB::table('syaratpaket as sp')
            ->leftJoin('dokumensyarat as ds', function ($join) {
                $join->on('ds.IDTravel', '=', 'sp.IDTravel')
                    ->on('ds.IDPaket', '=', 'sp.IDPaket')
                    ->on('ds.NoUrutSyarat', '=', 'sp.NoUrutSyarat');
            })
            ->leftJoin('mstperson as p', 'p.IDPerson', '=', 'ds.IDPerson')
            ->where('sp.IDTravel', $IDTravel)
            ->where('sp.IDPaket', $IDPaket)
            ->where('ds.IDPerson', $IDPerson)
            ->select(
                'sp.*',
                'ds.Keterangan as KeteranganUpload',
                'ds.FileDokumen',
                'ds.TglUpload',
                'ds.IDPerson',
                'p.NamaJamaah'
            )
            ->get()
            ->toArray();
    }


    private function findAll($callback = null)
    {
        $query = DB::table('jamaahpaket as jp')
            ->selectRaw("
                jp.*,
                pk.NamaPaket,
                pk.KotaTujuan,
                tv.NamaTravel,
                pk.TglBerangkat,
                pk.TglMaxBayar,
                pk.TglMaxBooking,
                pk.TglPulang,
                pk.TglMaxDokumen,
                pj.NamaJamaah,
                pj.FotoProfil AS FotoProfilJamaah,
                pj.Alamat,
                pj.NoHP AS NoHPJamaah,
                pa.NamaJamaah AS NamaAgen,
                (
                    SELECT IF(COUNT(sp.NoUrutSyarat) = COUNT(ds.NoUrutSyarat), 1, 0)
                    FROM syaratpaket sp
                    LEFT JOIN dokumensyarat ds
                        ON ds.IDTravel=sp.IDTravel
                       AND ds.IDPaket=sp.IDPaket
                       AND ds.NoUrutSyarat=sp.NoUrutSyarat
                    WHERE sp.IDTravel=jp.IDTravel
                      AND sp.IDPaket=jp.IDPaket
                ) AS IsSyaratLengkap,
                NOW() AS ThisTime,
                pk.Gambar1,
                pk.Gambar2,
                pk.Gambar3,
                pk.Gambar4,
                pk.Gambar5,
                prov.IDProv,
                prov.NamaProv,
                kab.IDKab,
                kab.NamaKab,
                kec.IDKec,
                kec.NamaKec,
                desa.IDDesa,
                desa.NamaDesa
            ")
            ->join('mstpaket as pk', function ($join) {
                $join->on('pk.IDTravel', '=', 'jp.IDTravel')
                    ->on('pk.IDPaket', '=', 'jp.IDPaket');
            })
            ->join('msttravel as tv', 'pk.IDTravel', '=', 'tv.IDTravel')
            ->join('mstperson as pj', 'pj.IDPerson', '=', 'jp.IDPerson')
            ->leftJoin('mstperson as pa', 'pa.IDPerson', '=', 'jp.IDPersonAgen')
            ->leftJoin('mstprov as prov', 'prov.IDProv', '=', 'pj.IDProv')
            ->leftJoin('mstkab as kab', function ($join) {
                $join->on('kab.IDProv', '=', 'pj.IDProv')
                    ->on('kab.IDKab', '=', 'pj.IDKab');
            })
            ->leftJoin('mstkec as kec', function ($join) {
                $join->on('kec.IDProv', '=', 'pj.IDProv')
                    ->on('kec.IDKab', '=', 'pj.IDKab')
                    ->on('kec.IDKec', '=', 'pj.IDKec');
            })
            ->leftJoin('mstdesa as desa', function ($join) {
                $join->on('desa.IDProv', '=', 'pj.IDProv')
                    ->on('desa.IDKab', '=', 'pj.IDKab')
                    ->on('desa.IDKec', '=', 'pj.IDKec')
                    ->on('desa.IDDesa', '=', 'pj.IDDesa');
            });

        if ($this->getLimit() > 0) {
            $query->limit($this->getLimit())->offset($this->getPage());
        }

        if ($this->getCari()) {
            $query->where(function ($q) {
                $q->like('jp.Keterangan', $this->getCari())
                    ->orWhere('pk.Keterangan', 'like', '%' . $this->getCari() . '%')
                    ->orWhere('pk.Deskripsi', 'like', '%' . $this->getCari() . '%')
                    ->orWhere('pk.NarasiPaket', 'like', '%' . $this->getCari() . '%')
                    ->orWhere('tv.NamaTravel', 'like', '%' . $this->getCari() . '%');
            });
        }

        if ($callback) {
            $callback($query);
        }

        return $query->get()->toArray();
    }

    // helpers for paging / search
    public function setLimit($limit)
    {
        $this->limit = (int) $limit;
        return $this;
    }

    public function getLimit()
    {
        return $this->limit;
    }

    public function setPage($page)
    {
        $this->page = (int) $page;
        return $this;
    }

    public function getPage()
    {
        return $this->page;
    }

    public function setCari($cari)
    {
        $this->cari = $cari;
        return $this;
    }

    public function getCari()
    {
        return $this->cari;
    }


    public function findDokumen($IDTravel, $IDPaket, $IDPerson, $NoUrutSyarat)
    {
        return DB::table('dokumensyarat')
            ->where([
                'IDTravel'      => $IDTravel,
                'IDPaket'       => $IDPaket,
                'IDPerson'      => $IDPerson,
                'NoUrutSyarat'  => $NoUrutSyarat
            ])
            ->first();
    }

    public function gantiDokumen($IDTravel, $IDPaket, $IDPerson, $NoUrutSyarat, $FileDokumen, $Keterangan = null)
    {
        $data = ['FileDokumen' => $FileDokumen];
        if ($Keterangan !== null) {
            $data['Keterangan'] = $Keterangan;
        }

        return DB::table('dokumensyarat')
            ->where([
                'IDTravel'     => $IDTravel,
                'IDPaket'      => $IDPaket,
                'IDPerson'     => $IDPerson,
                'NoUrutSyarat' => $NoUrutSyarat
            ])
            ->update($data);
    }

    public function getJoinPerson($where)
    {
        return DB::table('jamaahpaket')
            ->select(
                'jamaahpaket.IDPaket',
                'jamaahpaket.IDPerson',
                'NoHP',
                'IDTravel',
                'NamaJamaah',
                'NoInvoice',
                'InfoTagihan',
                'InfoTerbayar',
                'IsPaid',
                'NominalPaid'
            )
            ->join('mstperson', 'jamaahpaket.IDPerson', '=', 'mstperson.IDPerson')
            ->where($where)
            ->get()
            ->toArray();
    }

    public function getJoinPersonPaging($where, $limit, $offset)
    {
        return DB::table('jamaahpaket')
            ->select(
                'jamaahpaket.IDPaket',
                'jamaahpaket.IDPerson',
                'IDTravel',
                'NamaJamaah',
                'NoInvoice',
                'InfoTagihan',
                'IsPaid'
            )
            ->join('mstperson', 'jamaahpaket.IDPerson', '=', 'mstperson.IDPerson')
            ->where($where)
            ->limit($limit)
            ->offset($offset)
            ->get()
            ->toArray();
    }

    public function getJoinAll($where)
    {
        return DB::table('jamaahpaket')
            ->select(
                'jamaahpaket.IDPaket',
                'jamaahpaket.IDPerson',
                'jamaahpaket.IDTravel',
                'NamaJamaah',
                'NoInvoice',
                'InfoTagihan',
                'IsPaid',
                'NamaPaket',
                'NamaTravel',
                'IDCabang',
                'NominalPaid'
            )
            ->join('mstperson', 'jamaahpaket.IDPerson', '=', 'mstperson.IDPerson')
            ->join('mstpaket', 'jamaahpaket.IDPaket', '=', 'mstpaket.IDPaket')
            ->join('msttravel', 'jamaahpaket.IDTravel', '=', 'msttravel.IDTravel')
            ->where($where)
            ->get()
            ->toArray();
    }

    public function getTracking($where)
    {
        return DB::table('jamaahpaket')
            ->select(
                'TglAwalTrack',
                'TglAkhirTrack',
                'NamaJamaah',
                'NIK',
                'KoorLat',
                'KoorLong',
                'FotoProfil',
                'LastModified',
                'jamaahpaket.IDPerson'
            )
            ->join('mstperson', 'mstperson.IDPerson', '=', 'jamaahpaket.IDPerson')
            ->where($where)
            ->get()
            ->toArray();
    }

    public function total($where)
    {
        return DB::table($this->table)
            ->where($where)
            ->distinct()
            ->count(DB::raw('CONCAT(IDTravel, IDPerson)'));
    }

    public function totalBooking($where)
    {
        $query = DB::table('jamaahpaket');

        foreach ($where as $w) {
            if ($w[0] === 'MONTH(TanggalBooking)') {
                $query->whereMonth('TanggalBooking', $w[1]);
            } elseif ($w[0] === 'YEAR(TanggalBooking)') {
                $query->whereYear('TanggalBooking', $w[1]);
            } else {
                $query->where($w[0], $w[1]);
            }
        }

        return $query->distinct()->count('IDPerson');
    }


    public function totalTracking($where)
    {
        $query = DB::table('jamaahpaket')
            ->leftJoin('trkastravel', 'trkastravel.NoInvoice', '=', 'jamaahpaket.NoInvoice');

        foreach ($where as $w) {
            if ($w[0] === 'MONTH(trkastravel.TanggalInvoice)') {
                $query->whereMonth('trkastravel.TanggalInvoice', $w[1]);
            } elseif ($w[0] === 'YEAR(trkastravel.TanggalInvoice)') {
                $query->whereYear('trkastravel.TanggalInvoice', $w[1]);
            } else {
                $query->where($w[0], $w[1]);
            }
        }

        return $query->distinct()->count('jamaahpaket.IDPerson');
    }


    private function _get_datatables_query($where)
    {
        $whereDate = false;
        if (isset($where['whereDate'])) {
            $whereDate = $where['whereDate'];
            unset($where['whereDate']);
        }
        $query = DB::table('jamaahpaket')
            ->select(
                'jamaahpaket.IDPerson',
                'jamaahpaket.IDTravel',
                'jamaahpaket.IDPaket',
                'mstperson.NamaJamaah',
                'mstperson.Alamat',
                'NamaPaket',
                'NamaCabang',
                'jamaahpaket.IDPersonAgen',
                DB::raw('agen.NamaJamaah AS NamaAgen'),
                'mstpaket.TglBerangkat',
                'mstprov.NamaProv',
                'mstkab.NamaKab',
                'jamaahpaket.InfoTerbayar',
                'jamaahpaket.VerifyPaidDate',
                'jamaahpaket.IsPaid',
                'mstpaket.TglMaxBayar',
                'jamaahpaket.InfoTagihan',
                'jamaahpaket.InfoSisaTagihan',
                'mstpaket.TglMaxDokumen',
                'mstperson.UserName',
                'mstperson.NoHP',
                'mstperson.IsAktif',
                'trkastravel.TanggalTransaksi',
                'mstperson.FotoProfil',
                'mstperson.Tgl_Register'
            )
            ->join('mstperson', 'jamaahpaket.IDPerson', '=', 'mstperson.IDPerson')
            ->join('mstpaket', 'mstpaket.IDPaket', '=', 'jamaahpaket.IDPaket')
            ->join('mstcabang', 'mstcabang.IDCabang', '=', 'jamaahpaket.IDCabang')
            ->leftJoin('mstperson as agen', 'agen.IDPerson', '=', 'jamaahpaket.IDPersonAgen')
            ->leftJoin('mstprov', 'mstprov.IDProv', '=', 'mstperson.IDProv')
            ->leftJoin('mstkab', 'mstkab.IDKab', '=', 'mstperson.IDKab')
            ->leftJoin('trkastravel', 'trkastravel.NoTransaksi', '=', 'jamaahpaket.NoTransaksi')
            ->where($where);

        if ($whereDate && count($whereDate) === 3) {
            $query->whereDate($whereDate[0], $whereDate[1], $whereDate[2]);
        }

        // Log::error($where);

        if (!empty($_POST['search']['value'])) {
            $query->where('mstperson.NamaJamaah', 'like', '%' . $_POST['search']['value'] . '%');
        }

        if (isset($_POST['order'])) {
            $query->orderBy(
                $this->column_order[$_POST['order'][0]['column']],
                $_POST['order'][0]['dir']
            );
        } else {
            foreach ($this->order as $col => $dir) {
                $query->orderBy($col, $dir);
            }
        }

        return $query;
    }

    public function get_datatables($where)
    {
        $query = $this->_get_datatables_query($where);

        if ($_POST['length'] != -1) {
            $query->limit($_POST['length'])->offset($_POST['start']);
        }

        return $query->get()->toArray();
    }

    public function count_filtered($where)
    {
        return $this->_get_datatables_query($where)->count();
    }

    public function count_all()
    {
        return DB::table($this->table)->count();
    }

    public function totalTagihan($where)
    {
        return DB::table($this->table)
            ->join('mstperson', 'jamaahpaket.IDPerson', '=', 'mstperson.IDPerson')
            ->join('mstpaket', 'mstpaket.IDPaket', '=', 'jamaahpaket.IDPaket')
            ->where($where)
            ->selectRaw('SUM(InfoSisaTagihan) AS jml')
            ->first();
    }

    public function listTestimoni($where, $limit, $offset)
    {
        return DB::table($this->table)
            ->select(
                'TanggalTestimoni',
                'NarasiTestimoni',
                'RatingTestimoni',
                'NamaJamaah',
                'NamaPaket'
            )
            ->join('mstperson', 'jamaahpaket.IDPerson', '=', 'mstperson.IDPerson')
            ->join('mstpaket', 'mstpaket.IDPaket', '=', 'jamaahpaket.IDPaket')
            ->where($where)
            ->whereNotNull('RatingTestimoni')
            ->orderBy('TanggalTestimoni', 'desc')
            ->limit($limit)
            ->offset($offset)
            ->get()
            ->toArray();
    }

    public function updateTestimoni($IDTravel, $IDPaket, $IDPerson, $NarasiTestimoni = null, $RatingTestimoni = null, $TanggalTestimoni = null)
    {
        $data = ['TanggalTestimoni' => $TanggalTestimoni ?? date('Y-m-d')];
        if ($NarasiTestimoni !== null) $data['NarasiTestimoni'] = $NarasiTestimoni;
        if ($RatingTestimoni !== null) $data['RatingTestimoni'] = $RatingTestimoni;

        return DB::table($this->table)
            ->where([
                'IDTravel' => $IDTravel,
                'IDPaket'  => $IDPaket,
                'IDPerson' => $IDPerson
            ])
            ->update($data);
    }

    public function registerJamaah(array $person, array $jamaahPaket, array $dokumenSyarat = [], bool $isPersonTerdaftar = false)
    {
        try {
            DB::beginTransaction();

            if (!$isPersonTerdaftar) {
                DB::table('mstperson')->insert($person);
            }

            DB::table($this->table)->insert($jamaahPaket);

            if (!empty($dokumenSyarat)) {
                DB::table('dokumensyarat')->insert($dokumenSyarat);
            }

            DB::commit();
            return true;
        } catch (\Throwable $th) {
            DB::rollBack();
            return false;
        }
    }

    public function toggleAlert($IDTravel, $IDPaket, $IDPerson)
    {
        $updated = DB::table($this->table)
            ->where([
                'IDTravel' => $IDTravel,
                'IDPaket' => $IDPaket,
                'IDPerson' => $IDPerson,
            ])
            ->update(['IsAlert' => DB::raw("IF(IsAlert='1','0','1')")]);

        return (bool) $updated;
    }

    public function getAvgTestimoni($IDTravel)
    {
        return DB::table($this->table)
            ->selectRaw('AVG(RatingTestimoni) AS avgRating, COUNT(IDTravel) AS jmlJamaah, SUM(IF(RatingTestimoni IS NULL,0,1)) AS jmlReviewer')
            ->where('IDTravel', $IDTravel)
            ->first();
    }

    public function getLeader($IDTravel, $IDPaket)
    {
        return DB::table($this->table)
            ->select('mstperson.NoHP', DB::raw('mstperson.NamaJamaah AS NamaLeader'))
            ->join('mstperson', 'jamaahpaket.IDPerson', '=', 'mstperson.IDPerson')
            ->where([
                'jamaahpaket.IDTravel' => $IDTravel,
                'jamaahpaket.IDPaket'  => $IDPaket,
                'StatusJamaah'         => 'Leader'
            ])
            ->first();
    }

    // protected $casts = [
    //     'TanggalBooking' => 'datetime',
    //     'TglAwalTrack' => 'datetime',
    //     'TglAkhirTrack' => 'datetime',
    //     'VerifyPaidDate' => 'datetime',
    //     'TanggalInvoice' => 'datetime',
    //     'TanggalTestimoni' => 'date',
    //     'IsPaid' => 'boolean',
    //     'IsAlert' => 'boolean',
    //     'JumlahTrip' => 'integer',
    //     'InfoTagihan' => 'float',
    //     'InfoTerbayar' => 'float',
    //     'InfoSisaTagihan' => 'float',
    //     'NominalPaid' => 'float',
    //     'PotonganVoucher' => 'double',
    //     'RatingTestimoni' => 'float',
    // ];
}
