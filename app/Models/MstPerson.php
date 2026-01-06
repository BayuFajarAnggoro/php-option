<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MstPerson extends Model
{
    use HasFactory;

    protected $table = 'mstperson';
    protected $primaryKey = 'IDPerson';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IDPerson',
        'NamaJamaah',
        'NIK',
        'TempatLahir',
        'TanggalLahir',
        'NoHP',
        'NoPasspor',
        'Password',
        'Keterangan',
        'IsAktif',
        'LastModified',
        'Tgl_Register',
        'JenisKelamin',
        'FotoProfil',
        'IDDesa',
        'IDKec',
        'IDKab',
        'IDProv',
        'StatusPerson',
        'IDPersonReferral',
        'KodeReferral',
        'KodeVerifikasi',
        'KoorLat',
        'KoorLong',
        'Email',
        'UserName',
        'Token',
        'IsVerified',
    ];

    protected array $columnOrder = [
        null,
        'NamaJamaah',
        'UserName',
        'NoHP'
    ];

    protected array $columnSearch = [
        'NamaJamaah',
        'UserName',
        'NoHP'
    ];

    protected array $defaultOrder = [
        'NamaJamaah' => 'asc'
    ];

    protected $limit = 0;
    protected $page = 0;
    protected $cari = null;

    private function baseDatatableQuery(array $where = [])
    {
        $query = DB::table('mstperson')
            ->select([
                'mstperson.NamaJamaah',
                'mstperson.Tgl_Register',
                'mstperson.NoHP',
                'mstperson.FotoProfil',
                'mstperson.IsAktif',
                'mstperson.IDPerson',
                DB::raw("GROUP_CONCAT(mstpaket.NamaPaket SEPARATOR ', ') AS NamaPaket"),
                DB::raw("GROUP_CONCAT(msttravel.NamaTravel SEPARATOR ', ') AS NamaTravel"),
            ])
            ->leftJoin('jamaahpaket', 'jamaahpaket.IDPerson', '=', 'mstperson.IDPerson')
            ->leftJoin('mstpaket', 'mstpaket.IDPaket', '=', 'jamaahpaket.IDPaket')
            ->leftJoin('msttravel', 'msttravel.IDTravel', '=', 'jamaahpaket.IDTravel')
            ->where($where)
            ->groupBy([
                'mstperson.NamaJamaah',
                'mstperson.Tgl_Register',
                'mstperson.NoHP',
                'mstperson.FotoProfil',
                'mstperson.IsAktif',
                'mstperson.IDPerson'
            ]);

        return $query;
    }

    private function getDatatablesQuery(array $where)
    {
        $query = DB::table('mstperson')
            ->selectRaw("
            mstperson.IDPerson,
            mstperson.NamaJamaah,
            mstperson.Tgl_Register,
            mstperson.NoHP,
            mstperson.FotoProfil,
            mstperson.IsAktif,
            GROUP_CONCAT(mstpaket.NamaPaket SEPARATOR ', ') AS NamaPaket,
            GROUP_CONCAT(msttravel.NamaTravel SEPARATOR ', ') AS NamaTravel
        ")
            ->leftJoin('jamaahpaket', 'jamaahpaket.IDPerson', '=', 'mstperson.IDPerson')
            ->leftJoin('mstpaket', 'mstpaket.IDPaket', '=', 'jamaahpaket.IDPaket')
            ->leftJoin('msttravel', 'msttravel.IDTravel', '=', 'jamaahpaket.IDTravel')
            ->where($where)
            ->groupBy(
                'mstperson.IDPerson',
                'mstperson.NamaJamaah',
                'mstperson.Tgl_Register',
                'mstperson.NoHP',
                'mstperson.FotoProfil',
                'mstperson.IsAktif'
            );

        if (!empty(request('search.value'))) {
            $search = request('search.value');
            $query->where(function ($q) use ($search) {
                foreach ($this->columnSearch as $i => $column) {
                    if ($i === 0) {
                        $q->where($column, 'like', "%{$search}%");
                    } else {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                }
            });
        }

        if (request()->has('order.0.column')) {
            $orderColumn = $this->columnOrder[request('order.0.column')];
            $orderDir = request('order.0.dir');
            $query->orderBy($orderColumn, $orderDir);
        } else {
            foreach ($this->defaultOrder as $col => $dir) {
                $query->orderBy($col, $dir);
            }
        }

        return $query;
    }


    public function getDatatables(array $where = [])
    {
        $query = $this->getDatatablesQuery($where);

        if (request('length') && request('length') != -1) {
            $query->offset(request('start'))
                ->limit(request('length'));
        }

        return $query->get();
    }


    public function countFiltered(array $where = [])
    {
        $request = request();
        $query   = $this->getDatatablesQuery($where);

        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                foreach ($this->columnSearch as $column) {
                    $q->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        return $query->get()->count();
    }

    public function countAll()
    {
        return DB::table('mstperson')->count();
    }

    public static function generateIDPerson(): string
    {
        $year = Carbon::now('Asia/Jakarta')->format('Y');

        $last = DB::table('mstperson')
            ->select(DB::raw('RIGHT(IDPerson, 10) AS kode'))
            ->where('IDPerson', 'like', "%$year%")
            ->orderByRaw('CAST(RIGHT(IDPerson, 10) AS UNSIGNED) DESC')
            ->limit(1)
            ->first();

        $nextNumber = $last ? ((int) $last->kode + 1) : 1;

        return 'PRS-' . $year . '-' . str_pad($nextNumber, 10, '0', STR_PAD_LEFT);
    }

    public function findJoinJamaahPaket(array $where)
    {
        return DB::table('mstperson')
            ->select([
                'mstperson.IDPerson',
                'NamaJamaah',
                'NIK',
                'TempatLahir',
                'TanggalLahir',
                'Alamat',
                'NoHP',
                'NoPasspor',
                'UserName',
                'JenisKelamin',
                'FotoProfil',
                'IDDesa',
                'IDKec',
                'IDKab',
                'IDProv',
                'StatusPerson',
                'Email',
                'jamaahpaket.IDPaket',
                'jamaahpaket.IDTravel',
                'jamaahpaket.IDCabang',
                'jamaahpaket.IDPersonAgen',
                'jamaahpaket.JumlahTrip',
                'jamaahpaket.InfoTagihan',
                'jamaahpaket.InfoTerbayar',
            ])
            ->join('jamaahpaket', 'jamaahpaket.IDPerson', '=', 'mstperson.IDPerson')
            ->where($where)
            ->first();
    }

    public function total(array $where = []): int
    {
        return DB::table($this->table)
            ->where($where)
            ->count();
    }

    public function findJamaahPaket($IDTravel, $IDPaket, $IDPerson)
    {
        return DB::table('jamaahpaket')
            ->where([
                'IDTravel' => $IDTravel,
                'IDPaket'  => $IDPaket,
                'IDPerson' => $IDPerson,
            ])
            ->first();
    }
    public function setLimit($limit, $page = 0)
    {
        $this->limit = $limit;
        $this->page = $page;
        return $this;
    }

    public function setCari($cari)
    {
        $this->cari = $cari;
        return $this;
    }

    protected function getLimit()
    {
        return $this->limit;
    }

    protected function getPage()
    {
        return $this->page;
    }

    protected function getCari()
    {
        return $this->cari;
    }

    public function getDetail($IDPerson)
    {
        $result = DB::table('mstperson as p')
            ->where('p.IDPerson', $IDPerson);

        $data = $this->findAll($result);
        return count($data) > 0 ? $data[0] : null;
    }

    public function getByEmail($Email, $IsAktif = null)
    {
        $query = DB::table('mstperson as p')
            ->where('p.Email', $Email);

        if ($IsAktif !== null) {
            $query->where('p.IsAktif', $IsAktif);
        }

        return $this->findAll($query);
    }

    public function getByReferral($KodeReferral, $IsAktif = null)
    {
        $query = DB::table('mstperson as p')
            ->where('p.KodeReferral', $KodeReferral);

        if ($IsAktif !== null) {
            $query->where('p.IsAktif', $IsAktif);
        }

        return $this->findAll($query);
    }

    public function getByNoHP($NoHP, $IsAktif = null)
    {
        $query = DB::table('mstperson as p')
            ->where('p.NoHP', $NoHP);

        if ($IsAktif !== null) {
            $query->where('p.IsAktif', $IsAktif);
        }

        return $this->findAll($query);
    }

    public function getByNIK($NIK, $IsAktif = null)
    {
        $query = DB::table('mstperson as p')
            ->where('p.NIK', $NIK);

        if ($IsAktif !== null) {
            $query->where('p.IsAktif', $IsAktif);
        }

        return $this->findAll($query);
    }

    public function getByLogin($UserNameOrNoHP, $Password, $StatusPerson = null)
    {
        $query = DB::table('mstperson as p')
            ->where('p.Password', md5($Password))
            ->where(function ($q) use ($UserNameOrNoHP) {
                $q->where('p.UserName', $UserNameOrNoHP)
                    ->orWhere('p.NoHP', $UserNameOrNoHP);
            });

        if ($StatusPerson !== null) {
            $query->where('p.StatusPerson', $StatusPerson);
        }

        $data = $this->findAll($query);
        return count($data) > 0 ? $data[0] : null;
    }

    private function findAll($query)
    {
        if ($this->getCari()) {
            $query->where(function ($q) {
                $q->where('p.NamaJamaah', 'like', '%' . $this->getCari() . '%')
                    ->orWhere('p.Alamat', 'like', '%' . $this->getCari() . '%')
                    ->orWhere('p.Keterangan', 'like', '%' . $this->getCari() . '%')
                    ->orWhere('prov.NamaProv', 'like', '%' . $this->getCari() . '%')
                    ->orWhere('kab.NamaKab', 'like', '%' . $this->getCari() . '%')
                    ->orWhere('kec.NamaKec', 'like', '%' . $this->getCari() . '%')
                    ->orWhere('desa.NamaDesa', 'like', '%' . $this->getCari() . '%');
            });
        }

        if ($this->getLimit() > 0) {
            $query->limit($this->getLimit())
                ->offset($this->getPage());
        }

        return $query
            ->select(
                'p.*',
                'prov.NamaProv',
                'kab.NamaKab',
                'kec.NamaKec',
                'desa.NamaDesa'
            )
            ->leftJoin('mstprov as prov', 'prov.IDProv', '=', 'p.IDProv')
            ->leftJoin('mstkab as kab', function ($j) {
                $j->on('kab.IDKab', '=', 'p.IDKab')
                    ->on('kab.IDProv', '=', 'p.IDProv');
            })
            ->leftJoin('mstkec as kec', function ($j) {
                $j->on('kec.IDKec', '=', 'p.IDKec')
                    ->on('kec.IDKab', '=', 'p.IDKab')
                    ->on('kec.IDProv', '=', 'p.IDProv');
            })
            ->leftJoin('mstdesa as desa', function ($j) {
                $j->on('desa.IDDesa', '=', 'p.IDDesa')
                    ->on('desa.IDKec', '=', 'p.IDKec')
                    ->on('desa.IDKab', '=', 'p.IDKab')
                    ->on('desa.IDProv', '=', 'p.IDProv');
            })
            ->get()
            ->toArray();
    }



    public static function generateRandomString(int $length = 6): string
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function createPerson(array $data)
    {
        DB::table('mstperson')->insert($data);
        return $data['IDPerson'] ?? null;
    }

    public function updatePerson(string $IDPerson, array $data)
    {
        return DB::table('mstperson')
            ->where('IDPerson', $IDPerson)
            ->update($data);
    }

    // CI-compatible aliases and helpers
    public function insert(array $data)
    {
        return $this->createPerson($data);
    }

    public function update(array $attributes = [], array $options = [])
    {
        // Support CI-style call: update(['IDPerson'=>..., 'Field'=>...])
        if (isset($attributes['IDPerson'])) {
            $IDPerson = $attributes['IDPerson'];
            $payload = $attributes;
            unset($payload['IDPerson']);
            return $this->updatePerson($IDPerson, $payload);
        }
        // Fallback to Eloquent update signature
        return parent::update($attributes, $options);
    }

    public function generateKodeReferral(): string
    {
        do {
            $code = 'REF-' . strtoupper(substr(self::generateRandomString(8), 0, 8));
            $exists = DB::table('mstperson')->where('KodeReferral', $code)->exists();
        } while ($exists);
        return $code;
    }



    public function verifikasi($IDPerson, $KodeVerifikasi)
    {
        return DB::table('mstperson')
            ->where('IDPerson', $IDPerson)
            ->where('KodeVerifikasi', $KodeVerifikasi)
            ->update(['IsVerified' => 1]);
    }

    public function updatePassword($IDPerson, $Password)
    {
        return DB::table('mstperson')
            ->where('IDPerson', $IDPerson)
            ->update(['Password' => md5($Password)]);
    }

    public function updatePersonData($IDPerson, array $data)
    {
        unset($data['IDPerson']); // Remove IDPerson from data to update
        return DB::table('mstperson')
            ->where('IDPerson', $IDPerson)
            ->update($data);
    }

    public function deactivatePerson($IDPerson)
    {
        return DB::table('mstperson')
            ->where('IDPerson', $IDPerson)
            ->update(['IsAktif' => 0]);
    }
}
