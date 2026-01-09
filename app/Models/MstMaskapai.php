<?php

namespace App\Models;

use App\Traits\HasDatatableParams;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class MstMaskapai extends Model
{
    use HasDatatableParams;
    protected $table = 'mstmaskapai';
    protected $primaryKey = 'id_maskapai';

    protected $fillable = [
        'maskapai',
        'logo',
        'isactive',
    ];

    public $timestamps = false;

    protected static $columnOrder  = [null, 'id_maskapai', 'maskapai','logo', 'isactive'];
    protected static $columnSearch = ['maskapai'];
    protected static $order        = ['maskapai' => 'asc'];

    private $IDMaskapai = null;


    public static function findByID($id)
    {
        return self::select('id_maskapai', 'maskapai','logo', 'isactive')
            ->where('id_maskapai', $id)
            ->first();
    }

    public function setIDMaskapai(?string $IDMaskapai)
    {
        $this->IDMaskapai = $IDMaskapai;
        return $this;
    }
    public function getIDMaskapai(): ?string
    {
        return $this->IDMaskapai;
    }

    public function findAll(): array
    {
        $query = DB::table($this->table)
            ->select('id_maskapai', 'maskapai','logo', 'isactive')
            ->orderBy('maskapai', 'ASC');

        if ($this->getCari()) {
            $query->where('maskapai', 'like', '%' . $this->getCari() . '%');
        }

        if ($this->getIDMaskapai()) {
            $query->where('id_maskapai', $this->getIDMaskapai());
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
            $query->where('maskapai', 'like', '%' . $this->getCari() . '%');
        }

        if ($this->getIDMaskapai()) {
            $query->where('IDKota', $this->getIDMaskapai());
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
