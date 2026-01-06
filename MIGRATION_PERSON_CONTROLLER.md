# Dokumentasi Migrasi Person Controller dari CodeIgniter ke Laravel

## 📋 Ringkasan Migrasi

File controller `Person.php` telah berhasil dimigrasikan dari CodeIgniter ke Laravel dengan mengikuti pola dan konvensi Laravel.

### File yang Dibuat/Dimodifikasi:

1. **Controller API**: `/app/Http/Controllers/Api/PersonController.php`
2. **Model MstPerson**: Ditambahkan method custom:
   - `updatePersonData()`
   - `deactivatePerson()`
3. **Model SistemSetting**: Ditambahkan method:
   - `getVoucherSettings()`
4. **View Email**:
   - `/resources/views/emails/verification.blade.php`
   - `/resources/views/emails/forgot_password.blade.php`
5. **Routes**: `/routes/api.php` - Ditambahkan route untuk Person API

---

## 🔄 Mapping Endpoint

| Method CI | Endpoint CI | Method Laravel | Endpoint Laravel | Status |
|-----------|-------------|----------------|------------------|--------|
| `detail_get()` | GET `/person/detail/{id}` | `detail()` | GET `/api/Person/detail/{IDPerson}` | ✅ |
| `index_put()` | PUT `/person` | `update()` | PUT `/api/Person` | ✅ |
| `hapus_put()` | PUT `/person/hapus` | `hapus()` | PUT `/api/Person/hapus` | ✅ |
| `index_post()` | POST `/person` | `store()` | POST `/api/Person` | ✅ |
| `login_get()` | GET `/person/login` | `login()` | GET `/api/Person/login` | ✅ |
| `verifikasi_post()` | POST `/person/verifikasi` | `verifikasi()` | POST `/api/Person/verifikasi` | ✅ |
| `forgotpass_post()` | POST `/person/forgotpass` | `forgotpass()` | POST `/api/Person/forgotpass` | ✅ |
| `password_put()` | PUT `/person/password` | `password()` | PUT `/api/Person/password` | ✅ |
| `photo_post()` | POST `/person/photo` | `photo()` | POST `/api/Person/photo` | ✅ |
| `testkirim_get()` | GET `/person/testkirim` | - | - | ❌ Tidak dimigrasikan (testing) |

---

## 🎯 Perubahan Utama

### 1. **Struktur Controller**

**CodeIgniter:**
```php
class Person extends BaseApi {
    public function detail_get($IDPerson) { }
}
```

**Laravel:**
```php
class PersonController extends Controller {
    use UploadFileTrait;
    
    public function __construct(
        protected MstPerson $MstPerson,
        protected VoucherPerson $VoucherPerson,
        protected SistemSetting $SistemSetting
    ) {}
    
    public function detail($IDPerson) { }
}
```

### 2. **Dependency Injection**

- ✅ Menggunakan constructor injection untuk semua dependencies
- ✅ Menggunakan Laravel Service Container
- ✅ Type hinting untuk semua dependencies

### 3. **Response Format**

**CodeIgniter:**
```php
return $this->response([
    'status' => true,
    'data' => $result
], RestController::HTTP_OK);
```

**Laravel:**
```php
return response()->json([
    'status' => true,
    'data' => $result
], 200);
```

### 4. **Request Handling**

**CodeIgniter:**
```php
$data = json_decode(file_get_contents('php://input'), true);
$email = $this->iPost('Email');
```

**Laravel:**
```php
$data = $request->all();
$email = $request->input('Email');
```

### 5. **Model Usage**

**Semua query database dipindahkan ke model dengan method custom:**

#### Model MstPerson - Method Baru:
```php
public function updatePersonData($IDPerson, array $data)
{
    unset($data['IDPerson']);
    return DB::table('mstperson')
        ->where('IDPerson', $IDPerson)
        ->update($data);
}

public function deactivatePerson($IDPerson)
{
    return DB::table('mstperson')
        ->where('IDPerson', $IDPerson)
        ->update(['IsAktif' => 0]);
}
```

#### Model SistemSetting - Method Baru:
```php
public function getVoucherSettings()
{
    return DB::table($this->table)
        ->whereIn('KodeSetting', ['VOUCHER_REFERRAL', 'VOUCHER_PENDAFTARAN'])
        ->get();
}
```

### 6. **Email Handling**

**CodeIgniter:**
```php
require_once(APPPATH . 'third_party/phpmailer/src/PHPMailer.php');
$mail = new PHPMailer\PHPMailer\PHPMailer(true);
// Manual SMTP setup
```

**Laravel:**
```php
Mail::send('emails.verification', $data, function($message) use ($data, $appName) {
    $message->to($data['Email'])
            ->subject("Verifikasi Pendaftaran Akun $appName");
});
```

### 7. **File Upload**

**CodeIgniter:**
```php
$this->load->library('upload');
$config['upload_path'] = $targetdir;
$this->upload->do_upload($param);
```

**Laravel:**
```php
use UploadFileTrait;

$upload = $this->doUpload($request, $param, $targetDir, $allowedFile);
```

### 8. **Logging**

**CodeIgniter:**
```php
file_put_contents('./logs/log_location_' . date("j.n.Y") . '.txt', $log, FILE_APPEND);
```

**Laravel:**
```php
// Method helper di controller
private function logToFile($prefix, $content)
{
    $filename = $prefix . '_' . now()->format('j.n.Y') . '.txt';
    $path = storage_path('logs/' . $filename);
    file_put_contents($path, $content, FILE_APPEND);
}

// Atau menggunakan Laravel Log facade:
Log::info('Message here');
```

---

## 📝 Konstanta yang Digunakan

```php
// Di PersonController
const PERSON_JAMAAH = 'JAMAAH';
const PERSON_AGEN = 'AGEN';
const PERSON_KELUARGA = 'KELUARGA';

const KODE_VOUCHER_REFERRAL = 'VOUCHER_REFERRAL';
const KODE_VOUCHER_PENDAFTARAN = 'VOUCHER_PENDAFTARAN';
```

**Catatan:** Bisa juga dipindahkan ke `config/constants.php` untuk konsistensi.

---

## 🔐 Keamanan

1. ✅ **Password Hashing**: Tetap menggunakan `md5()` untuk kompatibilitas dengan data lama
   - ⚠️ **Rekomendasi**: Migrasi ke `bcrypt` atau `Hash::make()` di masa depan
2. ✅ **Input Validation**: Menggunakan Laravel Request
3. ✅ **SQL Injection Protection**: Menggunakan Query Builder Laravel
4. ✅ **XSS Protection**: Built-in Laravel protection

---

## 📧 Email Templates

### verification.blade.php
Template email untuk verifikasi akun dengan kode verifikasi.

### forgot_password.blade.php
Template email untuk reset password dengan link reset.

**Konfigurasi yang dibutuhkan di `.env`:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 🧪 Testing Endpoint

### 1. Detail Person
```bash
GET /api/Person/detail/{IDPerson}
```

### 2. Update Person
```bash
PUT /api/Person
Content-Type: application/json

{
    "IDPerson": "PRS-2024-0000000001",
    "NamaJamaah": "John Doe",
    "KoorLat": "-7.250445",
    "KoorLong": "112.768845"
}
```

### 3. Registrasi Person
```bash
POST /api/Person
Content-Type: application/json

{
    "NamaJamaah": "Jane Doe",
    "Email": "jane@example.com",
    "NoHP": "081234567890",
    "Password": "password123",
    "KodeReferral": "REF-ABCD1234"
}
```

### 4. Login
```bash
GET /api/Person/login?StatusPerson=JAMAAH&UserName=081234567890&Password=password123
```

### 5. Upload Photo
```bash
POST /api/Person/photo
Content-Type: multipart/form-data

IDPerson: PRS-2024-0000000001
FotoProfil: [file]
```

---

## ⚠️ Catatan Penting

1. **Email Configuration**: Pastikan konfigurasi email di `.env` sudah benar
2. **File Upload Path**: Pastikan direktori `public/assets/foto-profil` dan `public/assets/dokumen_syarat` sudah ada dan writable
3. **Logging Path**: Pastikan direktori `storage/logs` writable
4. **Voucher System**: Method `processVouchers()` memerlukan tabel `sistemsetting` terisi dengan benar
5. **Password Encryption**: Masih menggunakan `md5()` untuk backward compatibility - pertimbangkan migrasi ke `bcrypt`

---

## 🚀 Langkah Selanjutnya

1. **Testing**: Lakukan testing menyeluruh untuk setiap endpoint
2. **Validation**: Tambahkan Form Request validation untuk input yang lebih robust
3. **Security**: Pertimbangkan untuk upgrade password hashing dari md5 ke bcrypt
4. **API Documentation**: Generate API documentation menggunakan tools seperti Swagger/OpenAPI
5. **Error Handling**: Implement global exception handler untuk response yang konsisten
6. **Rate Limiting**: Tambahkan rate limiting untuk endpoint authentication

---

## 📚 Referensi

- [Laravel HTTP Responses](https://laravel.com/docs/10.x/responses)
- [Laravel Mail](https://laravel.com/docs/10.x/mail)
- [Laravel Validation](https://laravel.com/docs/10.x/validation)
- [Laravel File Storage](https://laravel.com/docs/10.x/filesystem)

---

**Migrasi selesai! ✨**
Semua fungsi dari CodeIgniter Person Controller telah berhasil dimigrasikan ke Laravel dengan mengikuti best practices dan konvensi Laravel.
