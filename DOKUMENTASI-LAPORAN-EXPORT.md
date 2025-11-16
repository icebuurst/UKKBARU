# Fitur Export Laporan Peminjaman Ruangan

## Deskripsi
Fitur export laporan peminjaman dalam bentuk Excel yang dapat diakses oleh role **Admin** dan **Petugas**. Fitur ini dilengkapi dengan filter tanggal dan preview data sebelum di-export.

## Teknologi yang Digunakan
- **Laravel Excel (Maatwebsite/Excel)**: Package untuk export data ke format Excel
- **PhpSpreadsheet**: Library underlying untuk manipulasi spreadsheet
- **Laravel Blade**: Template engine untuk tampilan

## Fitur Utama

### 1. Filter Tanggal
- Filter berdasarkan tanggal mulai dan tanggal selesai
- Default menampilkan data bulan berjalan
- Validasi tanggal selesai harus >= tanggal mulai
- Tombol reset untuk kembali ke filter default

### 2. Summary Cards
Menampilkan ringkasan data peminjaman:
- **Total Peminjaman**: Jumlah total booking dalam periode
- **Disetujui**: Jumlah booking yang sudah approved
- **Pending**: Jumlah booking yang menunggu persetujuan
- **Ditolak**: Jumlah booking yang rejected

### 3. Preview Data
Menampilkan tabel lengkap data yang akan di-export:
- No urut
- Tanggal booking
- Nama peminjam & email
- Ruangan & lokasi
- Keperluan
- Tanggal & jam peminjaman
- Jumlah peserta
- Status

### 4. Export ke Excel
File Excel yang di-export memiliki fitur:
- **Header berwarna** (biru dengan text putih)
- **Auto-width** kolom sesuai isi
- **Formatting status** (Pending/Disetujui/Ditolak dalam bahasa Indonesia)
- **Nama file dinamis** dengan timestamp (Laporan_Peminjaman_YYYYMMDD_HHMMSS.xlsx)

## Struktur File

### 1. Export Class
**File**: `app/Exports/BookingsExport.php`

```php
class BookingsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
```

**Methods**:
- `collection()`: Mengambil data booking berdasarkan filter tanggal
- `headings()`: Mendefinisikan header kolom Excel
- `map()`: Memformat data per row
- `styles()`: Styling header (warna background & font)
- `columnWidths()`: Mengatur lebar kolom

**Kolom Excel**:
1. No
2. Tanggal Booking
3. Nama Peminjam
4. Email
5. Ruangan
6. Lokasi
7. Keperluan
8. Tanggal Mulai
9. Tanggal Selesai
10. Jam Mulai
11. Jam Selesai
12. Jumlah Peserta
13. Status
14. Catatan Admin

### 2. Controller Methods
**File**: `app/Http/Controllers/BookingController.php`

#### Method `laporan(Request $request)`
- Menampilkan halaman laporan dengan filter
- Default periode: bulan berjalan
- Authorization: hanya admin & petugas
- Return: view dengan data bookings, startDate, endDate

#### Method `export(Request $request)`
- Melakukan export data ke Excel
- Validasi tanggal required
- Authorization: hanya admin & petugas
- Return: file download Excel

### 3. Routes
**File**: `routes/web.php`

```php
// Laporan Peminjaman - admin & petugas only
Route::get('/bookings-laporan', [BookingController::class, 'laporan'])
    ->name('bookings.laporan');
Route::get('/bookings-export', [BookingController::class, 'export'])
    ->name('bookings.export');
```

### 4. View
**File**: `resources/views/bookings/laporan.blade.php`

**Komponen**:
- Filter form dengan date picker
- Summary cards (Bootstrap cards dengan warna berbeda)
- Preview table (responsive table)
- Export button dengan konfirmasi jumlah data
- JavaScript validasi tanggal

### 5. Sidebar Menu
**File**: `resources/views/layouts/app.blade.php`

Menu "Laporan Peminjaman" ditambahkan di sidebar untuk role admin & petugas dengan icon `bi-file-earmark-text`.

## Cara Penggunaan

### 1. Akses Halaman Laporan
1. Login sebagai **admin** atau **petugas**
2. Klik menu "Laporan Peminjaman" di sidebar
3. Secara default akan menampilkan data bulan berjalan

### 2. Filter Data
1. Pilih **Tanggal Mulai**
2. Pilih **Tanggal Selesai**
3. Klik tombol **"Tampilkan"**
4. Data akan ter-filter sesuai periode yang dipilih

### 3. Export ke Excel
1. Setelah data ditampilkan, review data di tabel preview
2. Klik tombol **"Export ke Excel"** (warna hijau)
3. File Excel akan otomatis ter-download dengan nama:
   ```
   Laporan_Peminjaman_20251114_181430.xlsx
   ```

### 4. Reset Filter
Klik tombol **"Reset"** untuk kembali ke filter bulan berjalan

## Validasi & Security

### Authorization
- Halaman laporan hanya bisa diakses oleh role `admin` dan `petugas`
- Jika role lain mencoba akses akan mendapat error 403 Unauthorized

### Validasi Export
```php
$validated = $request->validate([
    'start_date' => 'required|date',
    'end_date' => 'required|date|after_or_equal:start_date',
]);
```

### Validasi Client-Side (JavaScript)
- Tanggal selesai tidak boleh < tanggal mulai
- Alert jika validasi gagal

## Database Query

### Laporan Method
```php
Booking::with(['user', 'room'])
    ->whereBetween('tanggal_mulai', [$startDate, $endDate])
    ->orderBy('tanggal_mulai', 'desc')
    ->get();
```

**Eager Loading**: Menggunakan `with(['user', 'room'])` untuk menghindari N+1 query problem

## Instalasi Package

### Install Laravel Excel
```bash
composer require maatwebsite/excel
```

### Publish Config
```bash
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider" --tag=config
```

## Konfigurasi Excel

File config: `config/excel.php`

**Default Settings**:
- Exports format: `.xlsx`
- Chunk size: 1000 rows
- Temporary path: `storage_path('framework/cache')`

## Testing

### Test Data
Seeder sudah menyertakan 10 booking tambahan untuk testing laporan dengan:
- Status random (pending/approved/rejected)
- Tanggal random dalam 7 hari terakhir
- Jumlah peserta random 10-40

### Test Scenario
1. **Filter Bulan Ini**: Harus menampilkan semua booking bulan berjalan
2. **Filter Custom**: Pilih 7 hari terakhir, harus menampilkan data yang sesuai
3. **Export Excel**: File harus ter-download dengan format correct
4. **Authorization**: Login sebagai peminjam, menu tidak muncul di sidebar

## Troubleshooting

### Error: Class 'Maatwebsite\Excel\Facades\Excel' not found
**Solusi**: Jalankan `composer dump-autoload`

### Export Kosong
**Solusi**: 
- Cek filter tanggal
- Pastikan ada data di database dalam periode tersebut

### Permission Denied saat Export
**Solusi**: 
- Cek permission folder `storage/framework/cache`
- Jalankan: `php artisan cache:clear`

## Improvement Ideas

### Future Enhancement
1. **Export PDF**: Tambah opsi export ke format PDF
2. **Chart/Grafik**: Tambah visualisasi data dengan chart
3. **Email Report**: Kirim laporan otomatis via email
4. **Scheduled Report**: Generate laporan otomatis per periode
5. **More Filters**: Filter by status, room, user
6. **Export Template**: Custom template Excel dengan logo sekolah

## Screenshots Reference

### Halaman Laporan
- Filter form di bagian atas
- 4 Summary cards (biru, hijau, kuning, merah)
- Tombol Export hijau dengan ikon Excel
- Tabel preview responsive

### File Excel
- Header row berwarna biru (#4A90E2)
- Text header putih dan bold
- Data ter-format rapi dengan auto-width
- Status dalam bahasa Indonesia

## Credential Testing

```
Admin:
Email: admin@sekolah.sch.id
Password: password123

Petugas:
Email: petugas@sekolah.sch.id
Password: password123

Petugas 2:
Email: petugas2@sekolah.sch.id
Password: password123
```

## Dependencies

### Package Versions
- maatwebsite/excel: ^3.1
- phpoffice/phpspreadsheet: ^1.30
- Laravel: ^11.37

### Browser Support
- Chrome/Edge (recommended)
- Firefox
- Safari

## Notes
- Export limited by PHP memory, adjust `memory_limit` di `php.ini` jika export data besar
- Gunakan queue untuk export data > 10,000 rows
- File Excel disimpan temporary, akan otomatis dihapus setelah download
