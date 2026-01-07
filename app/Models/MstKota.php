<?php

namespace App\Models;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    private $limit = -1;
    private $page = 0;
    private $cari = null;
    private $IDKota = null;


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

    public function setLimit(int $limit)
    {
        $this->limit = $limit;
        return $this;
    }
    public function getLimit(): int
    {
        return $this->limit;
    }

    public function setPage(int $page)
    {
        $this->page = $page;
        return $this;
    }
    public function getPage(): int
    {
        return $this->page;
    }

    public function setCari(?string $cari)
    {
        $this->cari = $cari;
        return $this;
    }
    public function getCari(): ?string
    {
        return $this->cari;
    }

    public function setIDKota(?string $IDKota)
    {
        $this->IDKota = $IDKota;
        return $this;
    }
    public function getIDKota(): ?string
    {
        return $this->IDKota;
    }

    public function findAll(): array
    {
        $query = DB::table($this->table)
            ->select('IDKota', 'NamaKota', 'IsAktif')
            ->orderBy('NamaKota', 'ASC');

        if ($this->getCari()) {
            $query->where('NamaKota', 'like', '%' . $this->getCari() . '%');
        }

        if ($this->getIDKota()) {
            $query->where('IDKota', $this->getIDKota());
        }

        if ($this->getLimit() > 0) {
            $query->limit($this->getLimit())->offset($this->getPage());
        }

        return $query->get()->toArray();
    }

    public function countAll(): int
    {
        $query = DB::table($this->table);

        if ($this->getCari()) {
            $query->where('NamaKota', 'like', '%' . $this->getCari() . '%');
        }

        if ($this->getIDKota()) {
            $query->where('IDKota', $this->getIDKota());
        }

        return $query->count();
    }

    private static function datatablesQuery(Request $request)
    {
        $query = self::query();


        if ($request->input('search.value')) {
            $query->where(function ($q) use ($request) {
                foreach (self::$columnSearch as $column) {
                    $q->orWhere($column, 'like', '%' . $request->input('search.value') . '%');
                }
            });
        }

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
