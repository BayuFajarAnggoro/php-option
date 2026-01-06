<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServerLog extends Model
{
    use HasFactory;

    protected $table = 'serverlog';
    protected $primaryKey = 'LogID';
    public $incrementing = false; // karena LogID varchar
    public $timestamps = false;   // tidak ada created_at / updated_at

    protected $fillable = [
        'DateTimeLog',
        'LogID',
        'Action',
        'Description',
        'UserName',
        'NoTransaksi',
        'JenisTransaksi',
    ];

    public function generateID()
    {
        $ID = 'LogID';
        $table = 'serverlog';

        // Ambil MAX(LogID) untuk tanggal hari ini
        $lastRow = DB::table($table)
            ->select(DB::raw("MAX($ID) as $ID"))
            ->whereDate('DateTimeLog', date('Y-m-d'))
            ->first();

        $lastID = $lastRow->$ID ?? null;

        // Jika belum ada data hari ini
        if (!$lastID) {
            return 'LOG-' . date('Ymd') . '-0000001';
        }

        // Ambil 7 digit terakhir
        $lastDigit = substr($lastID, -7);

        // Tambah 1
        $newLastDigit = str_pad(((int) $lastDigit + 1), 7, '0', STR_PAD_LEFT);

        // Replace 7 digit terakhir
        $newID = substr_replace($lastID, $newLastDigit, -7);

        return $newID;
    }

    public function insertLog($NoTransaksi, $Action, $JenisTransaksi)
    {

        $username=auth()->user()->UserName;
        $data = [
            'LogID'        => $this->generateID(),
            'DateTimeLog'  => now(),
            'Action'       => $Action,
            'UserName'     => $username,
            'NoTransaksi'  => $NoTransaksi,
            'JenisTransaksi' => $JenisTransaksi,
        ];



        $data['Description'] = "{$username} {$Action} {$JenisTransaksi} {$NoTransaksi}";

        // dd($data);

        return DB::table($this->table)->insert($data);
    }
}
