<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DokumenTravel extends Model
{
    use HasFactory;

    protected $table = 'dokumentravel';
    // protected $primaryKey = 'IDDokumen';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IDDokumen',
        'IDTravel',
        'NamaDokumen',
        'FileDokumen',
        'MasaAktifSampai',
        'IsVerified',
        'KeteranganVerifikasi',
        'TglDokumen',
        'VerifyUser',
        'VerifyDate'
    ];

    // protected $casts = [
    //     'TglDokumen' => 'datetime',
    //     'VerifyDate' => 'datetime',
    // ];

    public function generateID()
    {
        $lastID = DB::table($this->table)
            ->max('IDDokumen');

        if (!$lastID) {
            return 'DOC-0000001';
        }

        $lastDigit = substr($lastID, -7);
        $newLastDigit = str_pad(((int) $lastDigit) + 1, 7, '0', STR_PAD_LEFT);

        return substr_replace($lastID, $newLastDigit, -7);
    }
}
