# 📋 Tipe Tiket - Request & Response Examples

## CREATE - Tambah Tipe Tiket Baru

### Request
```http
POST /admin/tipe-tiket HTTP/1.1
Content-Type: application/x-www-form-urlencoded
X-CSRF-TOKEN: {csrf_token}

nama=Tiket VVIP&deskripsi=Tiket paling eksklusif dengan semua fasilitas premium
```

### Form Data
```
nama: Tiket VVIP
deskripsi: Tiket paling eksklusif dengan semua fasilitas premium
```

### Response (Success)
- **Status**: 302 Redirect ke `/admin/tipe-tiket`
- **Session Message**: "Tipe tiket berhasil ditambahkan."

### Response (Validation Error)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "nama": [
      "The nama field is required.",
      "The nama has already been taken."
    ]
  }
}
```

---

## READ - Ambil Daftar Tipe Tiket

### Request
```http
GET /admin/tipe-tiket HTTP/1.1
```

### Query Parameters
```
?page=1
```

### Response
HTML Page dengan:
- Tabel berisi: id, nama, deskripsi, waktu dibuat
- Tombol aksi: Lihat, Edit, Hapus
- Pagination links

### Database Query
```sql
SELECT * FROM tipe_tikets LIMIT 10 OFFSET 0;
```

---

## READ - Ambil Detail Satu Tipe Tiket

### Request
```http
GET /admin/tipe-tiket/1 HTTP/1.1
```

### Response
HTML Page dengan:
- Nama tipe tiket
- Deskripsi lengkap
- Waktu dibuat (created_at)
- Waktu diperbarui (updated_at)
- Tombol aksi: Edit, Hapus, Kembali

### Database Query
```sql
SELECT * FROM tipe_tikets WHERE id = 1;
```

---

## UPDATE - Perbarui Tipe Tiket

### Request (Display Form)
```http
GET /admin/tipe-tiket/1/edit HTTP/1.1
```

### Request (Submit Update)
```http
PUT /admin/tipe-tiket/1 HTTP/1.1
Content-Type: application/x-www-form-urlencoded
X-CSRF-TOKEN: {csrf_token}
X-HTTP-METHOD-OVERRIDE: PUT

nama=Tiket VVIP Updated&deskripsi=Deskripsi yang diperbarui
```

### Form Data
```
nama: Tiket VVIP Updated
deskripsi: Deskripsi yang diperbarui
_method: PUT
```

### Response (Success)
- **Status**: 302 Redirect ke `/admin/tipe-tiket`
- **Session Message**: "Tipe tiket berhasil diperbarui."

### Database Query
```sql
UPDATE tipe_tikets 
SET nama = 'Tiket VVIP Updated', 
    deskripsi = 'Deskripsi yang diperbarui',
    updated_at = NOW()
WHERE id = 1;
```

---

## DELETE - Hapus Tipe Tiket

### Request
```http
DELETE /admin/tipe-tiket/1 HTTP/1.1
X-CSRF-TOKEN: {csrf_token}
X-HTTP-METHOD-OVERRIDE: DELETE
```

### Form Method (HTML)
```html
<form method="POST" action="/admin/tipe-tiket/1">
    @csrf
    @method('DELETE')
    <button type="submit">Hapus</button>
</form>
```

### Response (Success)
- **Status**: 302 Redirect ke `/admin/tipe-tiket`
- **Session Message**: "Tipe tiket berhasil dihapus."

### Database Query
```sql
DELETE FROM tipe_tikets WHERE id = 1;
```

---

## Model Attributes

### TipeTicket Model
```php
{
    "id": 1,
    "nama": "Tiket Reguler",
    "deskripsi": "Tiket standar dengan fasilitas umum",
    "created_at": "2025-01-21T10:00:00Z",
    "updated_at": "2025-01-21T10:00:00Z"
}
```

---

## Validation Rules

### Create & Update
```php
[
    'nama' => 'required|string|max:255|unique:tipe_tikets,nama,' . $id,
    'deskripsi' => 'nullable|string'
]
```

### Error Messages
```
nama:
  - The nama field is required.
  - The nama must be a string.
  - The nama may not be greater than 255 characters.
  - The nama has already been taken.

deskripsi:
  - The deskripsi must be a string.
```

---

## Status Codes

| Code | Meaning | Action |
|------|---------|--------|
| 200 | OK | GET requests successful |
| 302 | Redirect | POST/PUT/DELETE successful, redirect to list |
| 404 | Not Found | Tipe tiket dengan ID tidak ditemukan |
| 401 | Unauthorized | User tidak login |
| 403 | Forbidden | User bukan admin |
| 422 | Unprocessable Entity | Validasi gagal |

---

## Authentication & Authorization

### Required Headers
```http
Cookie: XSRF-TOKEN=...;laravel_session=...
X-CSRF-TOKEN: {csrf_token}
```

### Middleware Chain
1. `auth` - User harus login
2. `admin` - User harus memiliki role admin
3. CSRF Protection - Request harus memiliki valid CSRF token

---

## Relationship

### TipeTicket → Tiket (One-to-Many)
```php
$tipeTicket->tikets(); // Get all tikets of this type
```

### Tiket → TipeTicket (Many-to-One)
```php
$tiket->tipeTicket; // Get the tipe tiket
```
