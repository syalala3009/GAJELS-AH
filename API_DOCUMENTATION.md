# API Documentation - Seleksi Bakat & Minat

## Base URL
```
http://localhost:8000/api
```

## Authentication
API menggunakan Laravel Sanctum untuk authentication. Setelah login, gunakan token yang diberikan di header:
```
Authorization: Bearer {your-token}
```

---

## Endpoints

### 1. Login
**POST** `/login`

Login dan mendapatkan API token.

**Request Body:**
```json
{
  "email": "admin@sbm.test",
  "password": "password"
}
```

**Response Success (200):**
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "Admin SBM",
    "email": "admin@sbm.test",
    "role": "admin"
  },
  "token": "1|abc123..."
}
```

**Response Error (422):**
```json
{
  "message": "The provided credentials are incorrect.",
  "errors": {
    "email": ["The provided credentials are incorrect."]
  }
}
```

---

### 2. Logout
**POST** `/logout`

Logout dan revoke token saat ini.

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Logged out successfully"
}
```

---

### 3. Get Current User
**GET** `/me`

Mendapatkan informasi user yang sedang login.

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "user": {
    "id": 1,
    "name": "Admin SBM",
    "email": "admin@sbm.test",
    "role": "admin",
    "is_active": true,
    "peserta": null
  }
}
```

---

### 4. Get All Peserta (Admin Only)
**GET** `/peserta`

Mendapatkan daftar semua peserta dengan pagination.

**Headers:**
```
Authorization: Bearer {token}
```

**Query Parameters:**
- `tahun` (optional): Filter by tahun (e.g., 2026)
- `gelombang` (optional): Filter by gelombang (1-4)
- `kelulusan` (optional): Filter by kelulusan (lulus/tidak_lulus)
- `search` (optional): Search by nama or no_peserta
- `per_page` (optional): Items per page (default: 15)
- `page` (optional): Page number

**Example:**
```
GET /api/peserta?tahun=2026&gelombang=1&per_page=20&page=1
```

**Response (200):**
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "no_peserta": "001/SPMB/1/2026",
      "nama": "John Doe",
      "sekolah_asal": "SMA Negeri 1",
      "jurusan": "Teknik Informatika",
      "gelombang": 1,
      "tahun": 2026,
      "kelulusan": "lulus",
      "created_at": "2026-03-10T10:00:00.000000Z",
      "updated_at": "2026-03-10T10:00:00.000000Z"
    }
  ],
  "per_page": 15,
  "total": 100
}
```

---

### 5. Get Single Peserta
**GET** `/peserta/{id}`

Mendapatkan detail peserta berdasarkan ID.

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "peserta": {
    "id": 1,
    "no_peserta": "001/SPMB/1/2026",
    "nama": "John Doe",
    "sekolah_asal": "SMA Negeri 1",
    "jurusan": "Teknik Informatika",
    "gelombang": 1,
    "tahun": 2026,
    "kelulusan": "lulus",
    "nilai_akademik": 85,
    "nilai_psikotes": 90,
    "nilai_wawancara": 88,
    "created_at": "2026-03-10T10:00:00.000000Z",
    "updated_at": "2026-03-10T10:00:00.000000Z"
  }
}
```

**Response Error (403) - Siswa accessing other's data:**
```json
{
  "message": "Unauthorized. You can only view your own data."
}
```

---

### 6. Get My Data (Siswa)
**GET** `/peserta/my-data`

Mendapatkan data peserta untuk user siswa yang sedang login.

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "peserta": {
    "id": 1,
    "no_peserta": "001/SPMB/1/2026",
    "nama": "John Doe",
    "sekolah_asal": "SMA Negeri 1",
    "jurusan": "Teknik Informatika",
    "gelombang": 1,
    "tahun": 2026,
    "kelulusan": "lulus",
    "nilai_akademik": 85,
    "nilai_psikotes": 90,
    "nilai_wawancara": 88
  }
}
```

**Response Error (404):**
```json
{
  "message": "No peserta data found for this user."
}
```

---

### 7. Get Statistics (Admin Only)
**GET** `/peserta/statistics`

Mendapatkan statistik peserta.

**Headers:**
```
Authorization: Bearer {token}
```

**Query Parameters:**
- `tahun` (optional): Filter by tahun (default: current year)

**Example:**
```
GET /api/peserta/statistics?tahun=2026
```

**Response (200):**
```json
{
  "total_peserta": 150,
  "total_lulus": 120,
  "total_tidak_lulus": 30,
  "per_gelombang": [
    {
      "gelombang": 1,
      "total": 50
    },
    {
      "gelombang": 2,
      "total": 40
    },
    {
      "gelombang": 3,
      "total": 35
    },
    {
      "gelombang": 4,
      "total": 25
    }
  ]
}
```

---

## Error Responses

### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
  "message": "Unauthorized. Admin access required."
}
```

### 404 Not Found
```json
{
  "message": "Resource not found."
}
```

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

---

## Testing dengan cURL

### Login
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@sbm.test","password":"password"}'
```

### Get Peserta (dengan token)
```bash
curl -X GET http://localhost:8000/api/peserta \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"
```

### Get Statistics
```bash
curl -X GET "http://localhost:8000/api/peserta/statistics?tahun=2026" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"
```

---

## Testing dengan Postman

1. Import collection atau buat request baru
2. Set base URL: `http://localhost:8000/api`
3. Untuk endpoint yang memerlukan auth:
   - Pilih tab "Authorization"
   - Type: Bearer Token
   - Token: paste token dari response login

---

## Notes

- Semua endpoint kecuali `/login` memerlukan authentication
- Token tidak memiliki expiry time (bisa diatur di config/sanctum.php)
- Admin dapat mengakses semua data peserta
- Siswa hanya dapat mengakses data mereka sendiri
- Gunakan `Accept: application/json` header untuk response JSON yang konsisten
