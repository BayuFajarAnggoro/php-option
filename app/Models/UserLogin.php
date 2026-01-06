<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UserLogin extends Authenticatable
{
    use HasFactory;

    protected $table = 'userlogin';
    protected $primaryKey = 'UserName';
    public $incrementing = false;
    public $timestamps = false;

    protected $keyType = 'string';

    protected $fillable = [
        'UserName',
        'UserPsw',
        'Email',
        'HPNo',
        'Alamat',
        'NamaLengkap',
        'IsAktif',
        'UserStatus',
        'LevelID',
        'IDTravel',
        'IDCabang',
        'TempatLahir',
        'TanggalLahir',
        'JenisKelamin',
        'Foto',
    ];

    protected $hidden = [
        'UserPsw',
    ];


    protected static array $columnOrder = [
        null,
        'NamaLengkap',
        'Email',
        'UserName',
        'HPNo',
        'NamaTravel'
    ];

    protected static array $columnSearch = [
        'NamaLengkap',
        'Email',
        'UserName',
        'HPNo',
        'NamaTravel'
    ];

    protected static array $order = [
        'NamaLengkap' => 'asc'
    ];

    protected static function datatablesQuery()
    {
        $query = DB::table('userlogin')
            ->leftJoin('msttravel', 'userlogin.IDTravel', '=', 'msttravel.IDTravel')
            ->select('userlogin.*', 'msttravel.NamaTravel');

        $user = Auth::user();

        if ($user && $user->LevelID == 2) {
            $query->where('userlogin.IDTravel', $user->IDTravel);
        }

        if (request('search.value')) {
            $query->where(function ($q) {
                foreach (self::$columnSearch as $i => $item) {
                    if ($i === 0) {
                        $q->where($item, 'like', '%' . request('search.value') . '%');
                    } else {
                        $q->orWhere($item, 'like', '%' . request('search.value') . '%');
                    }
                }
            });
        }

        if (request('order')) {
            $colIndex = request('order.0.column');
            $dir = request('order.0.dir');
            $query->orderBy(self::$columnOrder[$colIndex], $dir);
        } else {
            $query->orderBy(
                array_key_first(self::$order),
                self::$order[array_key_first(self::$order)]
            );
        }

        return $query;
    }

    public static function getDatatables()
    {
        $query = self::datatablesQuery();

        if (request('length') != -1) {
            $query->limit(request('length'))->offset(request('start'));
        }

        return $query->get();
    }

    public static function countFiltered()
    {
        return self::datatablesQuery()->count();
    }

    public static function countAll()
    {
        return DB::table('userlogin')->count();
    }

    public function getAuthPassword()
    {
        return $this->UserPsw;
    }



    public static function findOne(array $where)
    {
        return self::where($where)->first();
    }

    public static function updateData(array $where, array $data)
    {
        return self::where($where)->update($data);
    }

    public static function deleteData(array $where)
    {
        return self::where($where)->delete();
    }

    public static function insertData(array $data)
    {
        return self::create($data);
    }

    public static function login($keyword, $password)
    {
        return self::where(function ($q) use ($keyword) {
            $q->where('UserName', $keyword)
                ->orWhere('HPNo', $keyword);
        })
            ->where('UserPsw', $password)
            ->where('IsAktif', 1)
            ->first();
    }

    public static function findByUsernameHP($keyword)
    {
        return self::where(function ($q) use ($keyword) {
            $q->where('UserName', $keyword)
                ->orWhere('HPNo', $keyword);
        })
            ->where('IsAktif', 1)
            ->first();
    }

    // Relasi ke accesslevel
    // public function accessLevel()
    // {
    //     return $this->belongsTo(AccessLevel::class, 'LevelID', 'LevelID');
    // }

    // // Relasi ke travel
    // public function travel()
    // {
    //     return $this->belongsTo(MstTravel::class, 'IDTravel', 'IDTravel');
    // }

    // // Relasi ke cabang
    // public function cabang()
    // {
    //     return $this->belongsTo(MstCabang::class, 'IDCabang', 'IDCabang');
    // }

    // // Relasi ke fitur user (userfitur)
    // public function fitur()
    // {
    //     return $this->hasMany(UserFitur::class, 'UserName', 'UserName');
    // }
}
