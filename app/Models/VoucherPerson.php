<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherPerson extends Model
{
    use HasFactory;

    protected $table = 'voucherperson';
    // protected $primaryKey = 'IDVoucher';
    public $incrementing = false; // karena VARCHAR
    protected $keyType = 'string';

    protected $fillable = [
        'IDVoucher',
        'IDPerson',
        'IDPaket',
        'IDTravel',
        'NamaVoucher',
        'Debet',
        'Kredit',
        'Keterangan',
        'IsKlaim',
    ];

    protected $casts = [
        'Debet' => 'double',
        'Kredit' => 'double',
        'IsKlaim' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    // Relasi ke tabel jamaahpaket (composite key)
    public function jamaahPaket()
    {
        return $this->belongsTo(JamaahPaket::class, [
            'IDPaket', 'IDPerson', 'IDTravel'
        ]);
    }

    // Jika mau relasi ke Person
    // public function person()
    // {
    //     return $this->belongsTo(Person::class, 'IDPerson', 'IDPerson');
    // }

    // // Relasi ke travel
    // public function travel()
    // {
    //     return $this->belongsTo(Travel::class, 'IDTravel', 'IDTravel');
    // }

    /*
    |--------------------------------------------------------------------------
    | CUSTOM METHODS
    |--------------------------------------------------------------------------
    */

    /**
     * Override create method to auto-generate IDVoucher
     */
    public static function create(array $attributes = [])
    {
        if (!isset($attributes['IDVoucher'])) {
            $attributes['IDVoucher'] = self::generateIDVoucher();
        }
        return parent::create($attributes);
    }

    /**
     * Generate unique IDVoucher
     */
    public static function generateIDVoucher(): string
    {
        $year = now()->format('Y');
        
        $last = self::selectRaw('RIGHT(IDVoucher, 10) AS kode')
            ->where('IDVoucher', 'like', "%$year%")
            ->orderByRaw('CAST(RIGHT(IDVoucher, 10) AS UNSIGNED) DESC')
            ->limit(1)
            ->first();

        $nextNumber = $last ? ((int) $last->kode + 1) : 1;

        return 'VCH-' . $year . '-' . str_pad($nextNumber, 10, '0', STR_PAD_LEFT);
    }
}
