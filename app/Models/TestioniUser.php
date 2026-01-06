<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestimoniUser extends Model
{
    use HasFactory;

    protected $table = 'testioniuser';
    protected $primaryKey = 'IDTestimoni';
    public $incrementing = false; // varchar, jadi tidak auto increment
    public $timestamps = false;

    protected $fillable = [
        'IDTestimoni',
        'IDPaket',
        'IDPerson',
        'IDTravel',
        'JudulTesti',
        'NarasiTesti',
        'Bintang',
        'TglSubmit',
    ];

    // Relasi ke JamaahPaket (composite key)
    // public function jamaahPaket()
    // {
    //     return $this->belongsTo(JamaahPaket::class, 'IDPaket', 'IDPaket')
    //         ->whereColumn('testimoniuser.IDPerson', 'jamaahpaket.IDPerson')
    //         ->whereColumn('testimoniuser.IDTravel', 'jamaahpaket.IDTravel');
    // }

    // // Relasi ke person
    // public function person()
    // {
    //     return $this->belongsTo(MstPerson::class, 'IDPerson', 'IDPerson');
    // }

    // // Relasi ke paket
    // public function paket()
    // {
    //     return $this->belongsTo(MstPaket::class, 'IDPaket', 'IDPaket')
    //         ->whereColumn('testimoniuser.IDTravel', 'mstpaket.IDTravel');
    // }
}
