<?php

namespace App\Models;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MstKota extends Model
{
    use HasFactory;

    protected $table = 'mstkota';
    protected $primaryKey = 'IDKota';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IDKota',
        'NamaKota',
        'IsAktif',
    ];

    protected static $columnOrder  = [null, 'IDKota', 'NamaKota', 'IsAktif'];
    protected static $columnSearch = ['NamaKota'];
    protected static $order        = ['NamaKota' => 'asc'];


    public static function generateIDKota()
    {
        $today  = date('Ymd');
        $prefix = 'KOT-' . $today . '-';

        $last = self::where('IDKota', 'like', $prefix . '%')
            ->orderBy('IDKota', 'desc')
            ->first();

        if (!$last) {
            return $prefix . '0001';
        }

        $lastSeq = substr($last->IDKota, -4);
        $newSeq  = str_pad(((int) $lastSeq) + 1, 4, '0', STR_PAD_LEFT);

        return $prefix . $newSeq;
    }

    public static function findByID($id)
    {
        return self::select('IDKota', 'NamaKota', 'IsAktif')
            ->where('IDKota', $id)
            ->first();
    }

    public static function findAllData($params = [])
    {
        $query = self::select('IDKota', 'NamaKota', 'IsAktif');

        if (!empty($params['IDKota'])) {
            $query->where('IDKota', $params['IDKota']);
        }

        if (!empty($params['cari'])) {
            $query->where('NamaKota', 'like', '%' . $params['cari'] . '%');
        }

        if (!empty($params['limit'])) {
            $query->limit($params['limit'])
                ->offset($params['offset'] ?? 0);
        }

        return $query->orderBy('NamaKota', 'asc')->get();
    }

    public static function countAllData($params = [])
    {
        $query = self::query();

        if (!empty($params['IDKota'])) {
            $query->where('IDKota', $params['IDKota']);
        }

        if (!empty($params['cari'])) {
            $query->where('NamaKota', 'like', '%' . $params['cari'] . '%');
        }

        return $query->count();
    }

    private static function datatablesQuery(Request $request)
    {
        $query = self::query();

        /* SEARCH */
        if ($request->input('search.value')) {
            $query->where(function ($q) use ($request) {
                foreach (self::$columnSearch as $column) {
                    $q->orWhere($column, 'like', '%' . $request->input('search.value') . '%');
                }
            });
        }

        /* ORDER */
        if ($request->has('order')) {
            $colIndex = $request->input('order.0.column');
            $dir      = $request->input('order.0.dir');
            $column   = self::$columnOrder[$colIndex] ?? null;

            if ($column) {
                $query->orderBy($column, $dir);
            }
        } else {
            foreach (self::$order as $col => $dir) {
                $query->orderBy($col, $dir);
            }
        }

        return $query;
    }

    public static function getDatatables(Request $request)
    {
        $query = self::datatablesQuery($request);

        if ($request->length != -1) {
            $query->offset($request->start)
                ->limit($request->length);
        }

        return $query->get();
    }

    public static function countFiltered(Request $request)
    {
        return self::datatablesQuery($request)->count();
    }

    public static function countAllDatatables()
    {
        return self::count();
    }
}
