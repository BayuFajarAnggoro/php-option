<?php

namespace App\Models\MobileModels;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Paket extends Model
{
    protected $table = 'mstpaket';
    protected $primaryKey = ['IDTravel', 'IDPaket'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IDTravel',
        'IDPaket',
        'NamaPaket',
        'KotaTujuan',
        'TglBerangkat',
        'TglPulang',
        'TglMaxBooking',
        'TglMaxBayar',
        'TglMaxDokumen',
        'BiayaTrip',
        'BiayaQuad',
        'BiayaTriple',
        'BiayaDouble',
        'Keterangan',
        'Deskripsi',
        'NarasiPaket',
        'KategoriPaket',
        'Gambar1',
        'Gambar2',
        'Gambar3',
        'Gambar4',
        'Gambar5',
        'IsAktif',
    ];

    // Konstanta untuk Setting
    public const KODE_BIAYA_TRIP = 'BIAYA_TRIP';

    /**
     * Base query builder
     */
    private static function baseQuery(
        ?string $IDTravel = null,
        ?string $KotaTujuan = null,
        ?string $TglBerangkat = null,
        ?string $KategoriPaket = null,
        ?string $cari = null,
        ?int $limit = null,
        ?int $page = null
    ) {
        $query = self::select(
            'pk.*',
            'tv.NamaTravel',
            DB::raw("IF(DATE(pk.TglMaxBooking) > CURDATE(), 1, 0) AS EnableBook"),
            DB::raw("(SELECT COUNT(*) FROM jamaahpaket jp WHERE jp.IDTravel=pk.IDTravel AND jp.IDPaket=pk.IDPaket AND jp.StatusJamaah IN ('Jamaah', 'Leader')) AS JumlahPeserta"),
            'bt.Value as BiayaTrip',
            'tv.TelpCP',
            'tv.NamaCP'
        )
            ->from('mstpaket as pk')
            ->join('msttravel as tv', 'pk.IDTravel', '=', 'tv.IDTravel')
            ->leftJoin('transaksipromo as pr', function ($join) {
                $join->on('pr.IDTravel', '=', 'pk.IDTravel')
                    ->on('pr.IDPaket', '=', 'pk.IDPaket')
                    ->whereRaw('(NOW() BETWEEN pr.TglMulai AND pr.TglBerakhir)');
            })
            ->leftJoin('sistemsetting as bt', 'bt.KodeSetting', '=', DB::raw("'" . self::KODE_BIAYA_TRIP . "'"));

        if ($IDTravel) {
            $query->where('pk.IDTravel', $IDTravel);
        }

        if ($KotaTujuan) {
            $query->where('pk.KotaTujuan', 'like', "%{$KotaTujuan}%");
        }

        if ($TglBerangkat) {
            $query->whereDate('pk.TglBerangkat', $TglBerangkat);
        }

        if ($KategoriPaket) {
            $query->where('pk.KategoriPaket', $KategoriPaket);
        }

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('pk.Keterangan', 'like', "%{$cari}%")
                    ->orWhere('pk.Deskripsi', 'like', "%{$cari}%")
                    ->orWhere('pk.NarasiPaket', 'like', "%{$cari}%")
                    ->orWhere('tv.NamaTravel', 'like', "%{$cari}%");
            });
        }

        if ($limit && $limit > 0) {
            $query->limit($limit)->offset($page ?? 0);
        }

        return $query->orderBy('pk.TglBerangkat', 'ASC');
    }

    /**
     * Get paket detail
     */
    public static function getDetail(string $IDTravel, string $IDPaket): ?array
    {
        return self::baseQuery()
            ->where('pk.IDPaket', $IDPaket)
            ->where('pk.IDTravel', $IDTravel)
            ->first()
                ?->toArray();
    }

    /**
     * Find katalog paket
     */
    public static function findKatalog(
        ?string $IDTravel = null,
        ?string $KotaTujuan = null,
        ?string $TglBerangkat = null,
        ?string $KategoriPaket = null,
        ?string $cari = null,
        ?int $limit = null,
        ?int $page = null
    ): array {
        return self::baseQuery($IDTravel, $KotaTujuan, $TglBerangkat, $KategoriPaket, $cari, $limit, $page)
            ->whereRaw("(tv.TglBerlakuPPIU >= NOW() AND tv.IsVerified = 1 AND tv.IsShow = 1 AND tv.StatusAkun = 'Aktif')")
            ->whereRaw("((pk.TglBerangkat IS NULL OR DATE(pk.TglBerangkat) > CURDATE()) AND (pk.TglPulang IS NULL OR DATE(pk.TglPulang) > CURDATE())) AND pk.IsAktif = 1")
            ->get()
            ->toArray();
    }

    /**
     * Find by Agen
     */
    public static function findByAgen(
        string $IDPerson,
        bool $isKatalog = false,
        ?string $IDTravel = null,
        ?string $KotaTujuan = null,
        ?string $TglBerangkat = null,
        ?string $KategoriPaket = null,
        ?string $cari = null,
        ?int $limit = null,
        ?int $page = null
    ): ?array {
        // Get agen travel IDs
        $agenTravel = DB::table('agentravel as agt')
            ->select('agt.IDTravel')
            ->whereRaw('(IF(agt.TglAkhirAgen IS NULL, NOW() >= agt.TglMulaiAgen, NOW() BETWEEN agt.TglMulaiAgen AND agt.TglAkhirAgen))')
            ->where('agt.IsAktif', 1)
            ->where('agt.IDPerson', $IDPerson)
            ->pluck('IDTravel')
            ->toArray();

        if (empty($agenTravel)) {
            return null;
        }

        $query = self::baseQuery($IDTravel, $KotaTujuan, $TglBerangkat, $KategoriPaket, $cari, $limit, $page)
            ->whereIn('pk.IDTravel', $agenTravel);

        if ($isKatalog) {
            $query->whereRaw("(tv.TglBerlakuPPIU >= NOW() AND tv.IsVerified = 1 AND tv.IsShow = 1 AND tv.StatusAkun = 'Aktif')")
                ->whereRaw("((pk.TglBerangkat IS NULL OR DATE(pk.TglBerangkat) > CURDATE()) AND (pk.TglPulang IS NULL OR DATE(pk.TglPulang) > CURDATE())) AND pk.IsAktif = 1");
        }

        return $query->get()->toArray();
    }

    /**
     * Find Agen Monitoring
     */
    public static function findAgenMonitoring(
        string $IDPerson,
        ?string $IDTravel = null,
        ?string $KotaTujuan = null,
        ?string $TglBerangkat = null,
        ?string $KategoriPaket = null,
        ?string $cari = null,
        ?int $limit = null,
        ?int $page = null
    ): ?array {
        $agenTravel = DB::table('agentravel as at')
            ->select('at.IDTravel')
            ->whereRaw('(IF(at.TglAkhirAgen IS NULL, NOW() >= at.TglMulaiAgen, NOW() BETWEEN at.TglMulaiAgen AND at.TglAkhirAgen))')
            ->where('at.IsAktif', 1)
            ->where('at.IDPerson', $IDPerson)
            ->pluck('IDTravel')
            ->toArray();

        if (empty($agenTravel)) {
            return null;
        }

        return self::baseQuery($IDTravel, $KotaTujuan, $TglBerangkat, $KategoriPaket, $cari, $limit, $page)
            ->whereIn('pk.IDTravel', $agenTravel)
            ->whereRaw("(tv.TglBerlakuPPIU >= NOW() AND tv.IsVerified = 1 AND tv.StatusAkun = 'Aktif')")
            ->whereRaw("(pk.TglBerangkat IS NOT NULL AND (pk.TglPulang IS NULL OR DATE(pk.TglPulang) > CURDATE()))")
            ->get()
            ->toArray();
    }

    /**
     * Find Agen History
     */
    public static function findAgenHistory(
        string $IDPerson,
        ?string $IDTravel = null,
        ?string $KotaTujuan = null,
        ?string $TglBerangkat = null,
        ?string $KategoriPaket = null,
        ?string $cari = null,
        ?int $limit = null,
        ?int $page = null
    ): ?array {
        $agenTravel = DB::table('agentravel as at')
            ->select('at.IDTravel')
            ->where('at.IDPerson', $IDPerson)
            ->pluck('IDTravel')
            ->toArray();

        if (empty($agenTravel)) {
            return null;
        }

        return self::baseQuery($IDTravel, $KotaTujuan, $TglBerangkat, $KategoriPaket, $cari, $limit, $page)
            ->whereIn('pk.IDTravel', $agenTravel)
            ->whereRaw("(tv.TglBerlakuPPIU >= NOW() AND tv.IsVerified = 1 AND tv.StatusAkun = 'Aktif')")
            ->whereRaw("((pk.TglBerangkat IS NOT NULL AND DATE(pk.TglBerangkat) < CURDATE()) AND (pk.TglPulang IS NOT NULL AND DATE(pk.TglPulang) <= CURDATE()))")
            ->get()
            ->toArray();
    }

    /**
     * Get Jenis/Kategori Paket
     */
    public static function getJenisPaket(): array
    {
        return self::select('KategoriPaket')
            ->distinct()
            ->pluck('KategoriPaket')
            ->toArray();
    }

    /**
     * Get Syarat Paket
     */
    public static function getSyaratPaket(string $IDTravel, string $IDPaket): array
    {
        return DB::table('syaratpaket')
            ->where('IDTravel', $IDTravel)
            ->where('IDPaket', $IDPaket)
            ->orderBy('NoUrutSyarat', 'ASC')
            ->get()
            ->toArray();
    }

    /**
     * Generate ID
     */
    public static function generateID(): string
    {
        $lastRow = self::selectRaw('MAX(IDPaket) as IDPaket')->first();
        $lastID = $lastRow?->IDPaket;

        if (!$lastID) {
            return 'PKT-0000001';
        }

        $lastDigit = substr($lastID, -7);
        $newLastDigit = str_pad((int) $lastDigit + 1, 7, '0', STR_PAD_LEFT);
        return substr_replace($lastID, $newLastDigit, -7);
    }
}
