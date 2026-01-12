<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SyaratPaket extends Model
{
    use HasFactory;

    protected $table = 'syaratpaket';
    protected $primaryKey = 'NoUrutSyarat';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'NoUrutSyarat',
        'IDPaket',
        'IDTravel',
        'NamaSyarat',
        'Keterangan',
    ];

    public function totalMonitor(array $where)
    {
        return $this->where($where)->count();
    }

    public function totalUploadMonitor(array $where)
    {
        return DB::table('dokumensyarat')
            ->where($where)
            ->count();
    }

    public function generateIDMonitor()
    {
        $lastID = $this->max('NoUrutSyarat');

        if (!$lastID) {
            return 1;
        }

        return (int)$lastID + 1;
    }

    /**
     * Get syarat paket by IDPaket
     * 
     * @param string $IDPaket
     * @return \Illuminate\Support\Collection
     */
    public function getByPaket($IDPaket)
    {
        return DB::table($this->table)
            ->where('IDPaket', $IDPaket)
            ->orderBy('NoUrutSyarat', 'ASC')
            ->get();
    }
}
