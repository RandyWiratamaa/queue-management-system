# Queue Management System (QMS)

QMS adalah aplikasi Laravel untuk mengelola antrean layanan. Proyek ini juga memiliki integrasi Khanza.

## Isi dokumentasi

- [Kebutuhan dan instalasi](#kebutuhan-dan-instalasi)
- [Konfigurasi database](#konfigurasi-database)
- [Mapping tabel SIK dan QMS](#mapping-tabel-sik-dan-qms)
- [Dokumentasi API](#dokumentasi-api)
- [Struktur kode](#struktur-kode)
- [Catatan penggunaan](#catatan-penggunaan)

## Kebutuhan dan instalasi

Pastikan PHP 8.2 atau lebih baru, Composer, dan MySQL/MariaDB tersedia. Node.js dan npm diperlukan bila aset frontend proyek akan dijalankan.

```bash
cd queue-management-system
composer install
cp .env.example .env
php artisan key:generate
```

Di Windows PowerShell, salin file environment dengan:

```powershell
Copy-Item .env.example .env
```

Sesuaikan koneksi database pada `.env` seperti bagian berikut, lalu jalankan aplikasi:

```bash
php artisan serve
```

Aplikasi tersedia secara default di `http://127.0.0.1:8000`. Semua route pada `routes/api.php` memakai awalan `/api` dari Laravel.

## Konfigurasi database

Aplikasi menggunakan dua koneksi MySQL:

| Koneksi Laravel | Isi | Variabel `.env` |
| --- | --- | --- |
| `mysql` | Database QMS, default bernama `db_qms` | `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` |
| `khanza` | Database SIK/Khanza, default bernama `db_sik` | `DB_HOST`, `DB_PORT`, `KHANZA_DB_DATABASE`, `KHANZA_DB_USERNAME`, `KHANZA_DB_PASSWORD` |

Contoh konfigurasi jika kedua database berada di server MySQL yang sama:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_qms
DB_USERNAME=root
DB_PASSWORD=

KHANZA_DB_DATABASE=db_sik
KHANZA_DB_USERNAME=root
KHANZA_DB_PASSWORD=
```

Koneksi `khanza` pada konfigurasi saat ini menggunakan host dan port yang sama dengan `mysql`; nama database dan kredensial SIK dapat diatur terpisah. Jika server SIK berada di host atau port berbeda, konfigurasi koneksi `khanza` di `config/database.php` perlu disesuaikan.

Pastikan database QMS memiliki tabel `qms_services` dan `qms_queues`. Tabel SIK yang dipakai integrasi adalah `poliklinik`, `reg_periksa`, `pasien`, dan `dokter`. File `sik (1).sql` di repo merupakan dump skema/data SIK untuk referensi; file itu tidak otomatis diimpor saat aplikasi dijalankan.

## Mapping tabel SIK dan QMS

Mapping menghubungkan kode poli SIK dengan layanan QMS, lalu pendaftaran SIK dengan tiket antrean QMS:

| Tabel SIK | Kolom SIK | Tabel QMS | Kolom QMS | Kegunaan |
| --- | --- | --- | --- | --- |
| `poliklinik` | `kd_poli` | `qms_services` | `khanza_kd_poli` | Menemukan layanan antrean QMS untuk poli SIK. |
| `reg_periksa` | `no_rawat` | `qms_queues` | `khanza_no_rawat` | Mencocokkan pendaftaran dengan tiket antrean. |
| `pasien` | `no_rkm_medis` | `qms_queues` | `khanza_no_rkm_medis` | Identitas rekam medis pasien yang disimpan pada antrean. |
| `dokter` | `kd_dokter` melalui `reg_periksa` | — | — | Nama dokter ditampilkan dari relasi SIK; QMS tidak memiliki kolom kode dokter langsung di antrean. |

Pratinjau mapping pendaftaran menggunakan tanggal yang diminta (atau tanggal hari ini), memuat data pasien, poli, dokter, layanan, dan antrean. Data QMS dicari pada koneksi QMS dan data pendaftaran pada koneksi SIK secara terpisah.

Arti `mapping_status` pada hasil pendaftaran:

- `mapped`: antrean QMS ditemukan berdasarkan `no_rawat`.
- `service_mapped`: layanan untuk kode poli tersedia di QMS, tetapi antrean untuk pendaftaran tersebut belum ditemukan.
- `service_not_mapped`: layanan untuk kode poli belum ditemukan dan antrean untuk pendaftaran tersebut juga belum ditemukan.

Pratinjau poli yang terpisah menggunakan status:

- `mapped`: satu layanan QMS cocok dengan kode poli.
- `not_mapped`: belum ada layanan yang memakai kode poli tersebut.
- `duplicate`: lebih dari satu layanan QMS memakai kode poli yang sama.

Endpoint preview hanya membaca data. Endpoint ini tidak membuat layanan QMS, tiket antrean, atau mengubah database SIK/QMS.

## Dokumentasi API

### Ringkasan semua API yang tersedia

Semua endpoint berikut sudah didaftarkan di `routes/api.php`. Path ditulis setelah host aplikasi; contohnya, jika aplikasi berjalan di `http://127.0.0.1:8000`, endpoint `/api/v1/services` dapat diakses di `http://127.0.0.1:8000/api/v1/services`.

| Method | Endpoint | Kegunaan |
| --- | --- | --- |
| `GET` | `/api/v1/services` | Melihat daftar layanan QMS yang aktif. |
| `GET` | `/api/v1/services/{id}` | Melihat detail layanan, kategori, dan loket yang melayani. |
| `GET` | `/api/v1/categories` | Melihat kategori layanan yang aktif. |
| `GET` | `/api/v1/counters` | Melihat daftar loket aktif beserta layanan terkait. |
| `GET` | `/api/v1/doctors` | Melihat daftar dokter aktif dari SIK/Khanza. |
| `GET` | `/api/v1/patients/{rm}` | Memvalidasi nomor rekam medis dan melihat data ringkas pasien SIK. |
| `GET` | `/api/v1/registrations` | Melihat data pendaftaran SIK/Khanza. |
| `GET` | `/api/v1/table-mappings/preview` | Melihat definisi relasi tabel SIK-QMS dan status mapping pendaftaran per tanggal. |
| `GET` | `/api/v1/service-mappings/preview` | Melihat semua poli SIK dan layanan QMS yang cocok, termasuk poli yang belum dipetakan atau duplikat. |
| `GET` | `/api/v1/service-mappings/{kdPoli}` | Melihat layanan QMS aktif untuk satu kode poli SIK. |
| `GET` | `/api/khanza/pasien?no_rkm_medis={rm}` | Mencari pasien SIK berdasarkan nomor rekam medis. |
| `GET` | `/api/khanza/pendaftaran/{noRkmMedis}` | Melihat maksimal 20 pendaftaran terbaru pasien SIK. |

Daftar di atas adalah API yang saat ini tersedia. Endpoint kiosk, operator, display, dan administrator yang sempat direncanakan belum terdaftar di aplikasi.

### Master data

Endpoint master data menggunakan awalan `/api/v1` dan seluruhnya menggunakan method `GET`.

| Endpoint | Fungsi |
| --- | --- |
| `/api/v1/services` | Daftar layanan aktif beserta kategori. Mendukung filter `category_id`, `search`, dan `per_page`. |
| `/api/v1/services/{id}` | Detail layanan aktif, kategori, dan loket aktif yang melayani. |
| `/api/v1/categories` | Daftar kategori aktif beserta jumlah layanan aktif. |
| `/api/v1/counters` | Daftar loket aktif dan layanan aktif yang dilayani loket. |
| `/api/v1/doctors` | Daftar dokter aktif dari SIK/Khanza. Mendukung `search` dan `per_page`. |
| `/api/v1/patients/{rm}` | Validasi nomor rekam medis dan data ringkas pasien. |
| `/api/v1/registrations` | Daftar pendaftaran SIK/Khanza. Mendukung filter `date`, `no_rkm_medis`, `kd_poli`, dan `per_page`. |

Contoh pemanggilan:

```http
GET /api/v1/services?search=poli&per_page=10
GET /api/v1/services/3
GET /api/v1/categories
GET /api/v1/counters
GET /api/v1/doctors?search=andi
GET /api/v1/patients/000001
GET /api/v1/registrations?date=2026-12-08&kd_poli=U0003
```

Respons daftar layanan, dokter, dan pendaftaran menggunakan pagination Laravel di dalam properti `data`. Nilai `per_page` default 20 dan dapat diatur dari 1 sampai 100. Pasien hanya mengembalikan nomor rekam medis, nama, jenis kelamin, tanggal lahir, dan nomor telepon. Jika layanan atau pasien tidak ditemukan, endpoint detail mengembalikan HTTP `404`.

### Pratinjau mapping tabel dan pendaftaran

```http
GET /api/v1/table-mappings/preview
GET /api/v1/table-mappings/preview?date=2026-12-08
```

Parameter query `date` bersifat opsional dan harus berformat `YYYY-MM-DD`. Tanpa parameter ini, tanggal hari ini digunakan. Respons berisi `table_mappings`, ringkasan jumlah pendaftaran, dan `data` pendaftaran untuk tanggal tersebut.

Contoh ringkas:

```json
{
  "success": true,
  "date": "2026-12-08",
  "table_mappings": [
    {
      "sik_table": "poliklinik",
      "qms_table": "qms_services",
      "join": "poliklinik.kd_poli = qms_services.khanza_kd_poli",
      "purpose": "Menghubungkan poli SIK dengan layanan antrean QMS."
    }
  ],
  "total_registrations": 1,
  "mapped": 1,
  "service_mapped": 0,
  "service_not_mapped": 0,
  "data": [
    {
      "no_rawat": "2026/12/08/000001",
      "no_rkm_medis": "000001",
      "nm_pasien": "Contoh Pasien",
      "kd_poli": "U0003",
      "nm_poli": "Poliklinik Penyakit Dalam",
      "kd_dokter": "D0000004",
      "nm_dokter": "Contoh Dokter",
      "qms_queue_id": 12,
      "queue_number": "A001",
      "qms_status": "waiting",
      "qms_service_id": 3,
      "qms_service_name": "Poli Penyakit Dalam",
      "mapping_status": "mapped"
    }
  ]
}
```

Data contoh di atas hanya ilustrasi format respons.

### Pratinjau mapping semua poli

```http
GET /api/v1/service-mappings/preview
```

Mengembalikan seluruh poli SIK beserta layanan QMS yang memiliki `khanza_kd_poli` sama. Respons mencakup jumlah poli berstatus `mapped`, `not_mapped`, dan `duplicate`.

### Layanan QMS berdasarkan kode poli

```http
GET /api/v1/service-mappings/{kdPoli}
```

Contoh: `GET /api/v1/service-mappings/U0003`. Mengembalikan layanan QMS aktif yang sesuai. Respons `404` diberikan jika layanan belum dipetakan. Jika ada lebih dari satu layanan aktif untuk kode poli, service melempar `RuntimeException` agar duplikasi diketahui.

### Cari pasien SIK

```http
GET /api/khanza/pasien?no_rkm_medis=000001
```

Parameter `no_rkm_medis` wajib berupa string dengan panjang maksimal 20 karakter. Data ditemukan menghasilkan `200`; pasien yang tidak ditemukan menghasilkan `404`.

### Riwayat pendaftaran pasien

```http
GET /api/khanza/pendaftaran/{noRkmMedis}
```

Mengembalikan maksimal 20 pendaftaran terbaru pasien beserta nama poli dan dokter. Data diurutkan dari tanggal dan jam registrasi terbaru.

## Struktur kode

| File | Peran |
| --- | --- |
| `routes/api.php` | Definisi endpoint API. |
| `app/Services/MasterDataService.php` | Query master layanan, kategori, loket, dokter, pasien, dan pendaftaran. |
| `app/Http/Controllers/Api/MasterDataController.php` | Endpoint API master data dan validasi filter request. |
| `app/Services/ServiceMapping.php` | Query dan logika pencocokan poli, layanan, pendaftaran, serta antrean. |
| `app/Http/Controllers/Api/ServiceMappingController.php` | Validasi parameter dan format respons endpoint mapping. |
| `app/Services/KhanzaIntegrationService.php` | Query baca-saja untuk pasien dan pendaftaran pada database SIK. |
| `app/Http/Controllers/Api/PatientController.php` | Endpoint pencarian pasien dan riwayat pendaftaran. |
| `config/database.php` | Konfigurasi koneksi `mysql` dan `khanza`. |

## Catatan penggunaan

- Pastikan kedua database dapat diakses aplikasi sebelum memanggil API yang menggabungkan data QMS dan SIK.
- Mapping layanan membutuhkan nilai `qms_services.khanza_kd_poli` yang sama persis dengan `poliklinik.kd_poli`.
- Mapping tiket antrean membutuhkan nilai `qms_queues.khanza_no_rawat` yang sama persis dengan `reg_periksa.no_rawat`.
- Endpoint pendaftaran menampilkan informasi pasien dan dokter. Batasi akses endpoint ini sesuai kebijakan keamanan dan privasi rumah sakit.
- Kegagalan koneksi atau tabel yang tidak ditemukan akan menghasilkan error dari aplikasi/database; periksa konfigurasi `.env` dan keberadaan tabel terlebih dahulu.
