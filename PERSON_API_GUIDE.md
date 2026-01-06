# Quick Start Guide - Person API

## 🎯 Endpoint Summary

Base URL: `/api/Person`

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/detail/{IDPerson}` | Get person detail |
| PUT | `/` | Update person data |
| PUT | `/hapus` | Deactivate person (soft delete) |
| POST | `/` | Register new person |
| GET | `/login` | Login authentication |
| POST | `/verifikasi` | Verify account with code |
| POST | `/forgotpass` | Request password reset |
| PUT | `/password` | Change password |
| POST | `/photo` | Upload profile photo |

---

## 📋 Request Examples

### Register New Person
```http
POST /api/Person
Content-Type: application/json

{
    "NamaJamaah": "Ahmad Zaini",
    "Email": "ahmad@example.com",
    "NoHP": "081234567890",
    "Password": "password123",
    "NIK": "3578012345678901",
    "TempatLahir": "Surabaya",
    "TanggalLahir": "1990-01-15",
    "IDProv": "35",
    "IDKab": "3578",
    "KodeReferral": "REF-ABCD1234"
}
```

### Login
```http
GET /api/Person/login?StatusPerson=JAMAAH&UserName=081234567890&Password=password123
```

### Update Location
```http
PUT /api/Person
Content-Type: application/json

{
    "IDPerson": "PRS-2024-0000000001",
    "KoorLat": "-7.250445",
    "KoorLong": "112.768845"
}
```

### Upload Photo
```http
POST /api/Person/photo
Content-Type: multipart/form-data

IDPerson: PRS-2024-0000000001
FotoProfil: [image file]
```

---

## ✅ Response Format

### Success Response
```json
{
    "status": true,
    "message": "Operation successful",
    "data": { }
}
```

### Error Response
```json
{
    "status": false,
    "message": "Error description"
}
```

---

## 🔑 Status Codes

| Code | Meaning |
|------|---------|
| 200 | Success |
| 201 | Created |
| 304 | Not Modified |
| 400 | Bad Request |
| 401 | Unauthorized |
| 404 | Not Found |
| 406 | Not Acceptable |
| 500 | Internal Server Error |

---

## 🛠️ Setup Checklist

- [ ] Configure mail settings in `.env`
- [ ] Create required directories:
  - `public/assets/foto-profil/`
  - `storage/logs/`
- [ ] Set directory permissions (775 or writable)
- [ ] Configure database connection
- [ ] Run migrations (if any)
- [ ] Test email sending functionality

---

## 📝 Notes

1. **Email Verification**: Auto-verified by default (`IsVerified = 1`)
2. **Password**: Currently using MD5 (consider upgrading to bcrypt)
3. **Referral System**: Creates vouchers for both referrer and referee
4. **Person Types**: JAMAAH, AGEN, KELUARGA

---

## 🐛 Common Issues

### Email Not Sending
- Check SMTP credentials in `.env`
- Verify firewall/port settings (587)
- Test with `php artisan tinker` and Mail facade

### File Upload Fails
- Check directory permissions
- Verify file size limits in `php.ini`
- Ensure allowed file types match

### Login Returns 404
- Verify credentials (username/password)
- Check if person is active (`IsAktif = 1`)
- For KELUARGA type, also check `IsVerified = 1`

---

**For detailed migration documentation, see:** `MIGRATION_PERSON_CONTROLLER.md`
