<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserFitur extends Model
{
    use HasFactory;

    protected $table = 'userfitur';
    public $incrementing = false;
    public $timestamps = false;

    // protected $primaryKey = null;
    // Karena PK gabungan (UserName + FiturID)
    protected $fillable = [
        'UserName',
        'FiturID',
        'ViewData',
        'AddData',
        'EditData',
        'DeleteData',
        'PrintData',
    ];

    // Relasi: User
    // public function user()
    // {
    //     return $this->belongsTo(UserLogin::class, 'UserName', 'UserName');
    // }

    // // Relasi: Fitur
    // public function fitur()
    // {
    //     return $this->belongsTo(ServerFitur::class, 'FiturID', 'FiturID');
    // }

    // // Supaya Laravel bisa handle composite key secara manual
    // public function setKeysForSaveQuery($query)
    // {
    //     return $query->where('UserName', $this->UserName)
    //                  ->where('FiturID', $this->FiturID);
    // }
}
