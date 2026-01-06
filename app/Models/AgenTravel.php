<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class AgenTravel extends Model
{

    protected $table = 'agentravel';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IDTravel',
        'LevelWilayah',
        'IDProv',
        'IDKab',
        'IDKec',
        'IDDesa',
        'IDPerson',
        'TglMulaiAgen',
        'TglAkhirAgen',
        'IsAktif',
        'DokMoU',
        'NoWAAgen'
    ];

    protected int $IsAktif = 1;
    protected bool $TugasAktif = true;

    protected array $column_order = [
        null,
        'NamaJamaah',
        'NoHP',
        'TglMulaiAgen',
        'TglAkhirAgen',
        'LevelWilayah'
    ];

    protected array $column_search = [
        'NamaJamaah',
        'NoHP',
        'TglMulaiAgen',
        'TglAkhirAgen',
        'LevelWilayah'
    ];

    protected array $order = [
        'IDPerson' => 'asc'
    ];


    public function findByAgen($IDPerson)
    {
        $this->setLimit(-1);

        return $this->findAll(function ($query) use ($IDPerson) {
            $query->where('agt.IDPerson', $IDPerson);
        });
    }

    private function findAll($callback = null)
    {
        $query = DB::table('agentravel as agt')
            ->select(
                'agt.*',
                'p.NamaJamaah AS NamaAgen',
                'prov.NamaProv',
                'kab.NamaKab',
                'kec.NamaKec',
                'desa.NamaDesa'
            )
            ->join('mstperson as p', 'p.IDPerson', '=', 'agt.IDPerson')
            ->leftJoin('mstprov as prov', 'prov.IDProv', '=', 'agt.IDProv')
            ->leftJoin('mstkab as kab', function ($join) {
                $join->on('kab.IDKab', '=', 'agt.IDKab')
                    ->on('kab.IDProv', '=', 'agt.IDProv');
            })
            ->leftJoin('mstkec as kec', function ($join) {
                $join->on('kec.IDKec', '=', 'agt.IDKec')
                    ->on('kec.IDKab', '=', 'agt.IDKab')
                    ->on('kec.IDProv', '=', 'agt.IDProv');
            })
            ->leftJoin('mstdesa as desa', function ($join) {
                $join->on('desa.IDDesa', '=', 'agt.IDDesa')
                    ->on('desa.IDKec', '=', 'agt.IDKec')
                    ->on('desa.IDKab', '=', 'agt.IDKab')
                    ->on('desa.IDProv', '=', 'agt.IDProv');
            });

        if ($this->getTugasAktif()) {
            $query->whereRaw("
                (
                    IF(
                        agt.TglMulaiAgen IS NOT NULL
                        AND agt.TglAkhirAgen IS NOT NULL,
                        (NOW() BETWEEN agt.TglMulaiAgen AND agt.TglAkhirAgen),
                        NOW() >= agt.TglMulaiAgen
                    )
                )
            ");
        }

        if ($this->IsAktif !== null) {
            $query->where('agt.IsAktif', $this->IsAktif);
        }

        if ($callback) {
            $callback($query);
        }

        if ($this->getLimit() > 0) {
            $query->limit($this->getLimit())
                ->offset($this->getPage());
        }

        if ($this->getCari()) {
            $query->where(function ($q) {
                $q->like('agt.LevelWilayah', $this->getCari())
                    ->orWhere('agt.NoWAAgen', 'like', '%' . $this->getCari() . '%')
                    ->orWhere('p.NamaJamaah', 'like', '%' . $this->getCari() . '%');
            });
        }

        return $query->get()->toArray();
    }



    public function getIsAktif()
    {
        return $this->IsAktif;
    }

    public function setIsAktif($IsAktif)
    {
        $this->IsAktif = $IsAktif;
        return $this;
    }

    public function getTugasAktif()
    {
        return $this->TugasAktif;
    }

    public function setTugasAktif($TugasAktif)
    {
        $this->TugasAktif = $TugasAktif;
        return $this;
    }

    public function total($where)
    {
        return DB::table($this->table)
            ->where($where)
            ->count();
    }

    public function findJoinPerson($where)
    {
        return DB::table('agentravel')
            ->select(
                'agentravel.IDProv',
                'agentravel.IDKab',
                'agentravel.IDKec',
                'agentravel.IDDesa',
                'TglMulaiAgen',
                'TglAkhirAgen',
                'DokMoU',
                'agentravel.IDPerson',
                'NamaJamaah',
                'NIK',
                'TempatLahir',
                'TanggalLahir',
                'Alamat',
                'NoPasspor',
                'UserName',
                'JenisKelamin',
                'FotoProfil',
                'Email',
                'NoHP',
                'agentravel.IsAktif',
                'agentravel.LevelWilayah'
            )
            ->join('mstperson', 'mstperson.IDPerson', '=', 'agentravel.IDPerson')
            ->where($where)
            ->first();
    }

    public function getJoinPerson($where)
    {
        return DB::table('agentravel')
            ->select(
                'agentravel.IDProv',
                'agentravel.IDKab',
                'agentravel.IDKec',
                'agentravel.IDDesa',
                'TglMulaiAgen',
                'TglAkhirAgen',
                'DokMoU',
                'agentravel.IDPerson',
                'NamaJamaah',
                'NIK',
                'TempatLahir',
                'TanggalLahir',
                'Alamat',
                'NoPasspor',
                'UserName',
                'JenisKelamin',
                'FotoProfil',
                'Email',
                'NoHP',
                'agentravel.IsAktif'
            )
            ->join('mstperson', 'mstperson.IDPerson', '=', 'agentravel.IDPerson')
            ->where($where)
            ->get();
    }

    public function getByLevelWilayah($IDTravel, $prov, $kab, $kec, $desa)
    {
        return DB::table('agentravel')
            ->select(
                'agentravel.IDProv',
                'agentravel.IDKab',
                'agentravel.IDKec',
                'agentravel.IDDesa',
                'TglMulaiAgen',
                'TglAkhirAgen',
                'DokMoU',
                'agentravel.IDPerson',
                'NamaJamaah',
                'NIK',
                'TempatLahir',
                'TanggalLahir',
                'Alamat',
                'NoPasspor',
                'UserName',
                'JenisKelamin',
                'FotoProfil',
                'Email',
                'NoHP',
                'agentravel.IsAktif'
            )
            ->join('mstperson', 'mstperson.IDPerson', '=', 'agentravel.IDPerson')
            ->where('agentravel.IDTravel', $IDTravel)
            ->where('agentravel.IsAktif', 1)
            ->where(function ($q) use ($prov) {
                $q->where('agentravel.IDProv', $prov)
                    ->orWhere('agentravel.LevelWilayah', 'NASIONAL');
            })
            ->where(function ($q) use ($kab) {
                $q->where('agentravel.IDKab', $kab)
                    ->orWhereNull('agentravel.IDKab');
            })
            ->where(function ($q) use ($kec) {
                $q->where('agentravel.IDKec', $kec)
                    ->orWhereNull('agentravel.IDKec');
            })
            ->where(function ($q) use ($desa) {
                $q->where('agentravel.IDDesa', $desa)
                    ->orWhereNull('agentravel.IDDesa');
            })
            ->get();
    }

    /**
     * Find agent travel record for a given agen person and booking date.
     * Replicates the CI query that joins agentravel with msttravel and location tables
     * and checks whether the booking date falls between agent start/end dates.
     */
    public function findAgentForAgenAndBooking($IDPersonAgen, $TanggalBooking)
    {
        return DB::table('agentravel as agt')
            ->distinct()
            ->select(
                'agt.IDTravel',
                'agt.LevelWilayah',
                'agt.IDPerson',
                'tv.NamaTravel',
                'tv.IDProv',
                'prov.NamaProv',
                'tv.IDKab',
                'kab.NamaKab',
                'tv.IDKec',
                'kec.NamaKec',
                'tv.IDDesa',
                'desa.NamaDesa'
            )
            ->leftJoin('jamaahpaket as jp', function ($join) {
                $join->on('jp.IDTravel', '=', 'agt.IDTravel')
                    ->on('jp.IDPersonAgen', '=', 'agt.IDPerson');
            })
            ->leftJoin('msttravel as tv', 'tv.IDTravel', '=', 'agt.IDTravel')
            ->leftJoin('mstprov as prov', 'prov.IDProv', '=', 'tv.IDProv')
            ->leftJoin('mstkab as kab', function ($join) {
                $join->on('kab.IDKab', '=', 'tv.IDKab')
                    ->on('kab.IDProv', '=', 'tv.IDProv');
            })
            ->leftJoin('mstkec as kec', function ($join) {
                $join->on('kec.IDKec', '=', 'tv.IDKec')
                    ->on('kec.IDKab', '=', 'tv.IDKab')
                    ->on('kec.IDProv', '=', 'tv.IDProv');
            })
            ->leftJoin('mstdesa as desa', function ($join) {
                $join->on('desa.IDDesa', '=', 'tv.IDDesa')
                    ->on('desa.IDKec', '=', 'tv.IDKec')
                    ->on('desa.IDKab', '=', 'tv.IDKab')
                    ->on('desa.IDProv', '=', 'tv.IDProv');
            })
            ->whereRaw('DATE(jp.TanggalBooking) >= agt.TglMulaiAgen')
            ->WhereRaw('DATE(jp.TanggalBooking) <= agt.TglAkhirAgen')
            // ->where(function ($q) {
            //     $q->whereNull('agt.TglAkhirAgen')
            //         ->orWhereRaw('DATE(jp.TanggalBooking) <= agt.TglAkhirAgen');
            // })

            ->where('agt.IDPerson', $IDPersonAgen)
            ->limit(1)
            ->first();
    }

    private function _get_datatables_query()
    {
        $query = DB::table('agentravel')
            ->select(
                'agentravel.IDProv',
                'agentravel.IDKab',
                'agentravel.IDKec',
                'agentravel.IDDesa',
                'TglMulaiAgen',
                'TglAkhirAgen',
                'DokMoU',
                'agentravel.IDPerson',
                'NamaJamaah',
                'NIK',
                'TempatLahir',
                'TanggalLahir',
                'Alamat',
                'NoPasspor',
                'UserName',
                'JenisKelamin',
                'FotoProfil',
                'Email',
                'NoHP',
                'agentravel.IsAktif',
                'LevelWilayah'
            )
            ->join('mstperson', 'mstperson.IDPerson', '=', 'agentravel.IDPerson')
            ->where('IDTravel', Auth::user()->IDTravel);

        if (!empty($_POST['search']['value'])) {
            $query->where(function ($q) {
                foreach ($this->column_search as $item) {
                    $q->orWhere($item, 'like', '%' . $_POST['search']['value'] . '%');
                }
            });
        }

        if (isset($_POST['order'])) {
            $query->orderBy(
                $this->column_order[$_POST['order'][0]['column']],
                $_POST['order'][0]['dir']
            );
        } else {
            $order = $this->order;
            $query->orderBy(key($order), current($order));
        }

        return $query;
    }

    public function get_datatables()
    {
        $query = $this->_get_datatables_query();

        if ($_POST['length'] != -1) {
            $query->limit($_POST['length'])
                ->offset($_POST['start']);
        }

        return $query->get();
    }

    public function count_filtered()
    {
        return $this->_get_datatables_query()->count();
    }

    public function count_all()
    {
        return DB::table($this->table)->count();
    }
}
