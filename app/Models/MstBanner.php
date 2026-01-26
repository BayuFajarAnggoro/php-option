<?php

namespace App\Models;

use App\Traits\HasDatatablesPagination;
use App\Traits\HasSequentialId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MstBanner extends Model
{
    use HasFactory, HasDatatablesPagination, HasSequentialId;

    protected $table = 'mstbanner';
    protected $primaryKey = 'KodeBanner';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'KodeBanner',
        'Keterangan1',
        'Keterangan2',
        'Gambar',
        'IsAktif',
    ];

    protected $columnOrder = [
        null,
        'KodeBanner',
        'Keterangan1',
        'Keterangan2'
    ];

    protected $columnSearch = [
        'KodeBanner',
        'Keterangan1',
        'Keterangan2'
    ];

    protected $defaultOrder = [
        'KodeBanner' => 'asc'
    ];

    private function getDatatablesQuery()
    {
        $query = self::query();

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

    public function countFiltered()
    {
        return $this->getDatatablesQuery()->count();
    }

    public function countAll()
    {
        return self::count();
    }

     public function generateID()
    {
        return $this->generateSequentialId([
            'column' => 'KodeBanner',
            'prefix' => 'BNR-',
            'pad'    => 7,
        ]);
    }

}
