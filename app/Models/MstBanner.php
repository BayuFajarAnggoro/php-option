<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MstBanner extends Model
{
    use HasFactory;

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

    private function datatablesQuery()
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

    public function getDatatables()
    {
        $query = $this->datatablesQuery();

        if (request('length') != -1) {
            $query->offset(request('start'))
                ->limit(request('length'));
        }

        return $query->get();
    }

    public function countFiltered()
    {
        return $this->datatablesQuery()->count();
    }

    public function countAll()
    {
        return self::count();
    }

    public function generateID()
    {
        $lastID = self::max('KodeBanner');

        if (!$lastID) {
            return 'BNR-0000001';
        }

        $lastDigit = substr($lastID, -7);
        $newDigit = str_pad(((int)$lastDigit) + 1, 7, '0', STR_PAD_LEFT);

        return substr_replace($lastID, $newDigit, -7);
    }
    // protected $casts = [
    //     'IsAktif' => 'boolean',
    // ];
}
