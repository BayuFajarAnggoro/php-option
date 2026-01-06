<?php

namespace App\Models;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MstKategoriKonten extends Model
{
    use HasFactory;

    protected $table = 'mstkategorikonten';
    protected $primaryKey = 'IDKatKonten';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IDKatKonten',
        'NamaKategori',
        'IconKategori',
        'JenisKonten',
        'IsAktif',
    ];

    protected $limit;
    protected $page;
    protected $cari;
    protected $jenisKonten;

    protected $defaultOrder = ['NamaKategori' => 'asc'];

    protected $columnSearch = [
        'NamaKategori'
    ];

    protected $order = [
        'NamaKategori' => 'asc'
    ];

    protected $IDKatKonten;


    public function setLimit($limit)
    {
        $this->limit = $limit;
        return $this;
    }

    public function setPage($page)
    {
        $this->page = $page;
        return $this;
    }

    public function setCari($cari)
    {
        $this->cari = $cari;
        return $this;
    }

    public function setJenisKonten($jenis)
    {
        $this->jenisKonten = $jenis;
        return $this;
    }

    public function generateIDKatKonten()
    {
        $today = date('Ymd');
        $prefix = 'KAT-' . $today . '-';

        $last = DB::table($this->table)
            ->where('IDKatKonten', 'like', $prefix . '%')
            ->orderBy('IDKatKonten', 'desc')
            ->value('IDKatKonten');

        if (!$last) {
            return $prefix . '0001';
        }

        $seq = substr($last, -4);
        return $prefix . str_pad(((int)$seq) + 1, 4, '0', STR_PAD_LEFT);
    }

    public function findOne()
    {
        return $this->select(
            'IDKatKonten',
            'NamaKategori',
            'IconKategori',
            'JenisKonten',
            'IsAktif'
        )
            ->when(
                $this->primaryKey,
                fn($q) =>
                $q->where('IDKatKonten', $this->primaryKey)
            )
            ->first();
    }

    public function findAllData()
    {
        return $this->select(
            'IDKatKonten',
            'NamaKategori',
            'IconKategori',
            'JenisKonten',
            'IsAktif'
        )
            ->when(
                $this->cari,
                fn($q) =>
                $q->where('NamaKategori', 'like', '%' . $this->cari . '%')
            )
            ->when(
                $this->jenisKonten,
                fn($q) =>
                $q->where('JenisKonten', $this->jenisKonten)
            )
            ->when(
                $this->limit,
                fn($q) =>
                $q->limit($this->limit)->offset($this->page)
            )
            ->orderBy('IDKatKonten', 'asc')
            ->get();
    }

    private function getDatatablesQuery()
    {
        // $query = DB::table($this->table);

        // if ($this->jenisKonten) {
        //     $query->where('JenisKonten', $this->jenisKonten);
        // }

        // $searchValue = Request::input('search.value');

        // if ($searchValue) {
        //     $query->where(function ($q) use ($searchValue) {
        //         foreach ($this->columnSearch as $i => $column) {
        //             if ($i === 0) {
        //                 $q->where($column, 'like', "%{$searchValue}%");
        //             } else {
        //                 $q->orWhere($column, 'like', "%{$searchValue}%");
        //             }
        //         }
        //     });
        // }

        // if (Request::has('order')) {
        //     $orderColumnIndex = Request::input('order.0.column');
        //     $orderDir = Request::input('order.0.dir');
        //     $orderColumn = $this->columnOrder[$orderColumnIndex] ?? null;

        //     if ($orderColumn) {
        //         $query->orderBy($orderColumn, $orderDir);
        //     }
        // } else {
        //     foreach ($this->order as $col => $dir) {
        //         $query->orderBy($col, $dir);
        //     }
        // }

          $query = self::query();

           if ($this->jenisKonten) {
            $query->where('JenisKonten', $this->jenisKonten);
        }


        if (!empty(request('search.value'))) {
            $query->where(function ($q) {
                foreach ($this->columnSearch as $item) {
                    $q->orWhere($item, 'like', '%' . request('search.value') . '%');
                }
            });
        }

        if (request()->has('order')) {
            $colIndex = request('order.0.column');
            $dir = request('order.0.dir');
            $query->orderBy($this->columnOrder[$colIndex], $dir);
        } else {
            foreach ($this->defaultOrder as $col => $dir) {
                $query->orderBy($col, $dir);
            }
        }

        return $query;
    }

    public function getDatatables()
    {
        $query = $this->getDatatablesQuery();

        if (request('length') != -1) {
            $query->offset(request('start'))
                ->limit(request('length'));
        }

        return $query->get();
    }

    public function countFiltered()
    {
        return $this->getDatatablesQuery()->count();
    }

    public function countAllDatatables()
    {
        $query = DB::table($this->table);

        if ($this->jenisKonten) {
            $query->where('JenisKonten', $this->jenisKonten);
        }

        return $query->count();
    }

    public function getIDKatKonten()
    {
        return $this->IDKatKonten;
    }

    public function setIDKatKonten($id)
    {
        $this->IDKatKonten = $id;
        return $this;
    }

    public function getJenisKonten()
    {
        return $this->jenisKonten;
    }
}
