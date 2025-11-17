# 🧪 COMPREHENSIVE TEST PLAN - SISTEM PEMINJAMAN RUANGAN

**Test Date:** 17 November 2025  
**Tested By:** System Admin  
**Application:** Peminjaman Ruangan SMK N 1 Bantul

---

## 📋 TEST CREDENTIALS

```
🔵 PEMINJAM:
Email: peminjam@smkn1bantul.sch.id
Password: password123

🟡 PETUGAS:
Email: petugas@smkn1bantul.sch.id
Password: password123

🔴 ADMIN:
Email: admin@smkn1bantul.sch.id
Password: password123

🆕 REGISTER TEST:
Email: testuser@gmail.com
Password: password123
```

---

## 🎯 TEST SCENARIO 1: ROLE PEMINJAM

### ✅ Login & Dashboard
- [ ] Login dengan **peminjam@smkn1bantul.sch.id**
- [ ] Cek Dashboard menampilkan:
  - [ ] Stats: Menunggu Approval, Disetujui, Ditolak
  - [ ] Quick Actions: Ajukan Peminjaman, Riwayat, Lihat Ruangan, Jadwal Reguler
  - [ ] Tabel Riwayat Peminjaman (hanya milik peminjam)
- [ ] Cek waktu real-time berjalan
- [ ] Cek badge role "PEMINJAM PANEL"

### ✅ CRUD Peminjaman (PEMINJAM)

#### 1. CREATE - Ajukan Peminjaman Baru
- [ ] Klik "Ajukan Peminjaman"
- [ ] Isi form:
  - [ ] Pilih Ruangan: **Lab Komputer 1**
  - [ ] Tanggal Mulai: **18 Nov 2025**
  - [ ] Tanggal Selesai: **18 Nov 2025**
  - [ ] Jam Mulai: **08:00**
  - [ ] Jam Selesai: **10:00**
  - [ ] Keperluan: **Testing Peminjaman Ruangan**
- [ ] Submit
- [ ] **Expected**: Toast sukses muncul di top-center dengan icon cantik
- [ ] **Expected**: Redirect ke index, booking muncul dengan status "Pending"

#### 2. READ - Lihat Daftar Peminjaman
- [ ] Klik "Riwayat Peminjaman" atau menu "Kelola Peminjaman"
- [ ] **Expected**: Muncul list HANYA booking milik peminjam
- [ ] Cek badge status:
  - [ ] Pending: Kuning gradient
  - [ ] Approved: Hijau gradient
  - [ ] Rejected: Merah gradient
- [ ] Klik "Detail" pada salah satu booking
- [ ] **Expected**: Halaman detail lengkap dengan info ruangan, waktu, status

#### 3. UPDATE - Edit Peminjaman (Hanya Pending)
- [ ] Di list booking, cari yang status **Pending**
- [ ] Klik tombol "Edit" (icon pensil)
- [ ] **Expected**: Bisa edit form
- [ ] Ubah jam selesai jadi **11:00**
- [ ] Submit
- [ ] **Expected**: Toast sukses, data terupdate
- [ ] Coba edit booking yang **Approved/Rejected**
- [ ] **Expected**: Tombol edit TIDAK ADA / disabled

#### 4. DELETE - Hapus Peminjaman (Hanya Pending)
- [ ] Di list booking, cari yang status **Pending**
- [ ] Klik tombol "Hapus" (icon trash)
- [ ] **Expected**: SweetAlert2 muncul dengan:
  - [ ] Title: "Konfirmasi Hapus"
  - [ ] Isi: Nama keperluan booking
  - [ ] Tombol "Batal" (abu-abu) dan "Ya, Hapus" (merah)
  - [ ] Gap 12px antar tombol
- [ ] Klik "Ya, Hapus"
- [ ] **Expected**: Loading muncul → Redirect → Toast sukses → Data terhapus
- [ ] **Expected**: Screen TIDAK gelap/stuck setelah close modal
- [ ] Coba hapus booking yang **Approved/Rejected**
- [ ] **Expected**: Tombol hapus TIDAK ADA / disabled

### ✅ READ ONLY - Lihat Ruangan
- [ ] Klik "Lihat Ruangan"
- [ ] **Expected**: List semua ruangan dengan foto, kapasitas, lokasi, fasilitas
- [ ] Klik "Detail" pada ruangan
- [ ] **Expected**: Halaman detail ruangan lengkap
- [ ] **Expected**: TIDAK ADA tombol Edit/Hapus (peminjam read-only)

### ✅ READ ONLY - Jadwal Reguler
- [ ] Klik "Jadwal Reguler"
- [ ] **Expected**: Calendar view dengan jadwal per hari
- [ ] Toggle "Tabel" dan "Kartu"
- [ ] **Expected**: View berubah smooth
- [ ] **Expected**: TIDAK ADA tombol Tambah/Edit/Hapus (peminjam read-only)

### ✅ Notifikasi
- [ ] Cek icon bell di navbar (ada badge merah kalau ada notif)
- [ ] Klik icon bell
- [ ] **Expected**: Dropdown notifikasi dengan desain cantik
- [ ] Klik salah satu notifikasi
- [ ] **Expected**: Badge berkurang, notif marked as read

### ✅ Profile & Logout
- [ ] Klik initial nama di navbar (huruf A di circle cyan)
- [ ] **Expected**: Dropdown dengan nama, email, role
- [ ] Klik "Logout"
- [ ] **Expected**: Redirect ke login page

---

## 🎯 TEST SCENARIO 2: ROLE PETUGAS

### ✅ Login & Dashboard
- [ ] Logout peminjam
- [ ] Login dengan **petugas@smkn1bantul.sch.id**
- [ ] Cek Dashboard menampilkan:
  - [ ] Stats: Total Ruangan, Peminjaman, Pending, Total Peminjam
  - [ ] Quick Actions: Review Pending, Laporan, Tambah Ruangan, Jadwal Reguler
  - [ ] Charts: Trend 7 hari, Pie chart status, Bar chart room usage
  - [ ] Tabel Pending Bookings (SEMUA user)
- [ ] Cek badge role "PETUGAS PANEL"

### ✅ APPROVE/REJECT Peminjaman

#### 1. Approve Booking
- [ ] Di Dashboard, cek tabel "Peminjaman Menunggu Approval"
- [ ] Klik "Detail" pada booking yang pending
- [ ] Klik tombol "Setujui" (hijau)
- [ ] **Expected**: SweetAlert2 konfirmasi muncul
- [ ] Klik "Ya, Setujui"
- [ ] **Expected**: Loading → Toast sukses → Status jadi "Approved"
- [ ] **Expected**: Badge berubah jadi hijau gradient

#### 2. Reject Booking
- [ ] Cari booking pending lainnya
- [ ] Klik "Detail"
- [ ] Klik tombol "Tolak" (merah)
- [ ] **Expected**: SweetAlert2 dengan textarea alasan muncul
- [ ] Isi alasan: **"Ruangan sudah terpakai"**
- [ ] Klik "Ya, Tolak"
- [ ] **Expected**: Loading → Toast sukses → Status jadi "Rejected"
- [ ] **Expected**: Badge berubah jadi merah gradient

### ✅ CRUD Ruangan (PETUGAS)

#### 1. CREATE - Tambah Ruangan
- [ ] Klik "Tambah Ruangan"
- [ ] Isi form:
  - [ ] Nama Ruangan: **Ruang Test Petugas**
  - [ ] Lokasi: **Gedung Utama Lt.3**
  - [ ] Kapasitas: **25**
  - [ ] Fasilitas: **Proyektor, AC, Whiteboard**
  - [ ] Deskripsi: **Ruangan untuk testing sistem**
  - [ ] Upload foto (optional)
- [ ] Submit
- [ ] **Expected**: Toast sukses → Redirect → Ruangan baru muncul di list

#### 2. READ - Lihat Ruangan
- [ ] Klik menu "Kelola Ruangan"
- [ ] **Expected**: Grid cards semua ruangan
- [ ] Search "Test"
- [ ] **Expected**: Filter hanya ruangan yang cocok
- [ ] Klik "Detail"
- [ ] **Expected**: Halaman detail lengkap

#### 3. UPDATE - Edit Ruangan
- [ ] Di card ruangan "Ruang Test Petugas"
- [ ] Klik tombol "Edit"
- [ ] Ubah Kapasitas jadi **30**
- [ ] Submit
- [ ] **Expected**: Toast sukses → Data terupdate

#### 4. DELETE - Hapus Ruangan
- [ ] Di card ruangan "Ruang Test Petugas"
- [ ] Klik tombol "Hapus" (trash icon)
- [ ] **Expected**: SweetAlert2 konfirmasi muncul dengan:
  - [ ] Nama ruangan tertera
  - [ ] Warning: "Data booking terkait juga akan terhapus!"
  - [ ] Tombol dengan spacing bagus
- [ ] Klik "Ya, Hapus"
- [ ] **Expected**: Loading → Toast sukses → Ruangan terhapus
- [ ] **Expected**: NO backdrop stuck / screen gelap

### ✅ CRUD Jadwal Reguler (PETUGAS)

#### 1. CREATE - Tambah Jadwal
- [ ] Klik menu "Jadwal Reguler"
- [ ] Klik "Tambah Jadwal"
- [ ] Isi form:
  - [ ] Nama Kegiatan: **Rapat Guru Mingguan**
  - [ ] Ruangan: **Ruang Guru**
  - [ ] Hari: **Senin**
  - [ ] Jam Mulai: **13:00**
  - [ ] Jam Selesai: **15:00**
  - [ ] Keterangan: **Rapat rutin setiap senin**
- [ ] Submit
- [ ] **Expected**: Toast sukses → Jadwal muncul di card Senin

#### 2. READ - Toggle View
- [ ] Toggle "Kartu" dan "Tabel"
- [ ] **Expected**: Smooth transition tanpa error
- [ ] Cek semua hari (Senin - Minggu)
- [ ] **Expected**: Data konsisten di kedua view

#### 3. UPDATE - Edit Jadwal
- [ ] Di card Senin, cari "Rapat Guru Mingguan"
- [ ] Klik tombol "Edit"
- [ ] Ubah jam selesai jadi **16:00**
- [ ] Submit
- [ ] **Expected**: Toast sukses → Waktu terupdate

#### 4. DELETE - Hapus Jadwal
- [ ] Di card/table, klik tombol "Hapus" pada "Rapat Guru Mingguan"
- [ ] **Expected**: SweetAlert2 konfirmasi dengan nama kegiatan
- [ ] Klik "Ya, Hapus"
- [ ] **Expected**: Loading → Toast sukses → Jadwal terhapus
- [ ] **Expected**: TIDAK ADA backdrop gelap stuck!

### ✅ Laporan & Export (PETUGAS)
- [ ] Klik "Laporan Peminjaman"
- [ ] Filter:
  - [ ] Tanggal: 1 Nov 2025 - 30 Nov 2025
  - [ ] Status: Semua
  - [ ] Ruangan: Semua
- [ ] Klik "Filter"
- [ ] **Expected**: Tabel data sesuai filter
- [ ] Klik "Export Excel"
- [ ] **Expected**: File .xlsx terdownload
- [ ] Klik "Export PDF"
- [ ] **Expected**: File .pdf terdownload

### ✅ Kelola User - TIDAK BISA (PETUGAS)
- [ ] Cek menu sidebar
- [ ] **Expected**: Menu "Kelola User" TIDAK ADA
- [ ] Coba akses manual: `http://127.0.0.1:8000/users`
- [ ] **Expected**: Error 403 Forbidden atau redirect

---

## 🎯 TEST SCENARIO 3: ROLE ADMIN

### ✅ Login & Dashboard
- [ ] Logout petugas
- [ ] Login dengan **admin@smkn1bantul.sch.id**
- [ ] Cek Dashboard sama seperti petugas PLUS:
  - [ ] Quick Action "Kelola User" muncul
- [ ] Cek badge role "ADMIN PANEL"

### ✅ SEMUA FITUR PETUGAS
- [ ] Admin bisa Approve/Reject booking ✅
- [ ] Admin bisa CRUD Ruangan ✅
- [ ] Admin bisa CRUD Jadwal Reguler ✅
- [ ] Admin bisa Export Laporan ✅

### ✅ EXCLUSIVE: CRUD Kelola User (ADMIN ONLY)

#### 1. CREATE - Tambah User
- [ ] Klik menu "Kelola User"
- [ ] Klik "Tambah User"
- [ ] Isi form:
  - [ ] Nama: **User Test Admin**
  - [ ] Email: **usertest@smkn1bantul.sch.id**
  - [ ] Password: **password123**
  - [ ] Confirm Password: **password123**
  - [ ] Role: **Peminjam**
  - [ ] Identity: **PMJ999**
- [ ] Submit
- [ ] **Expected**: Toast sukses → User baru muncul di grid

#### 2. READ - Lihat User
- [ ] Di halaman Kelola User
- [ ] **Expected**: Grid cards semua user (Admin, Petugas, Peminjam)
- [ ] Cek badge role berwarna berbeda
- [ ] Search "Test"
- [ ] **Expected**: Filter user

#### 3. UPDATE - Edit User
- [ ] Di card "User Test Admin"
- [ ] Klik "Edit"
- [ ] Ubah Nama jadi **"User Test Updated"**
- [ ] Submit
- [ ] **Expected**: Toast sukses → Nama terupdate

#### 4. DELETE - Hapus User
- [ ] Di card "User Test Updated"
- [ ] Klik tombol "Hapus"
- [ ] **Expected**: SweetAlert2 konfirmasi dengan nama & email user
- [ ] Klik "Ya, Hapus"
- [ ] **Expected**: Loading → Toast sukses → User terhapus
- [ ] **Expected**: NO backdrop stuck!

#### 5. DELETE - Tidak Bisa Hapus Diri Sendiri
- [ ] Cari card user "Admin System" (akun yang login)
- [ ] **Expected**: Tombol "Hapus" DISABLED / jadi "Akun Anda"
- [ ] **Expected**: Cannot delete own account

---

## 🎯 TEST SCENARIO 4: REGISTER

### ✅ Register New Account
- [ ] Logout admin
- [ ] Di halaman login, klik tab "REGISTER"
- [ ] **Expected**: Tab berpindah ke form register
- [ ] **Expected**: Tab LOGIN dan REGISTER centered (tidak kiri)

#### 1. Validation Test
- [ ] Coba submit form kosong
- [ ] **Expected**: Error validation muncul
- [ ] Isi email yang sudah ada: **admin@smkn1bantul.sch.id**
- [ ] **Expected**: Error "Email sudah terdaftar"
- [ ] Isi password berbeda di confirm password
- [ ] **Expected**: Error "Password tidak cocok"

#### 2. Successful Register
- [ ] Isi form:
  - [ ] Nama: **New User Test**
  - [ ] Email: **newuser@gmail.com**
  - [ ] Password: **password123**
  - [ ] Confirm Password: **password123**
  - [ ] Identity: (kosongkan - auto generate)
- [ ] Submit
- [ ] **Expected**: Toast sukses muncul di **top-center** (bukan top-right!)
- [ ] **Expected**: Toast dengan:
  - [ ] Icon dalam circle 36px dengan background semi-transparan
  - [ ] Title 14px bold
  - [ ] Message 12px
  - [ ] Border 1px white overlay
- [ ] **Expected**: Auto login dan redirect ke dashboard
- [ ] Cek role = **Peminjam** (default)

### ✅ Login Registered Account
- [ ] Logout
- [ ] Login dengan **newuser@gmail.com** / **password123**
- [ ] **Expected**: Berhasil login
- [ ] Cek dashboard role "PEMINJAM PANEL"

---

## 🎯 TEST SCENARIO 5: UI/UX & RESPONSIVE

### ✅ Toast Notification (FIXED!)
- [ ] Lakukan aksi apapun (create/update/delete)
- [ ] **Expected**: Toast muncul di **TOP-CENTER** (bukan top-right)
- [ ] **Expected**: Icon dalam circle cantik
- [ ] **Expected**: Border white overlay
- [ ] **Expected**: Smooth fade in/out

### ✅ Modal Delete (FIXED dengan SweetAlert2!)
- [ ] Test hapus di:
  - [ ] Jadwal Reguler (card view)
  - [ ] Jadwal Reguler (table view)
  - [ ] Kelola Ruangan
  - [ ] Kelola User
- [ ] **Expected untuk SEMUA**:
  - [ ] SweetAlert2 popup muncul (bukan Bootstrap modal)
  - [ ] Tombol "Batal" dan "Ya, Hapus" ada spacing 12px
  - [ ] Tombol min-width 120px
  - [ ] Border radius 10px
  - [ ] Klik "Batal" → Close smooth
  - [ ] Klik "Ya, Hapus" → Loading → Submit → Close
  - [ ] **TIDAK ADA backdrop gelap stuck!**
  - [ ] **Screen BISA diklik setelah close!**

### ✅ Tab Login/Register (FIXED!)
- [ ] Di halaman login
- [ ] Tab LOGIN dan REGISTER **centered** (tidak kiri)
- [ ] Klik tab → Smooth transition
- [ ] **Expected**: Tab menggunakan flexbox centering

### ✅ Mobile Responsive
- [ ] Resize browser ke 768px (tablet)
- [ ] **Expected**: 
  - [ ] Stats grid 2 kolom
  - [ ] Font size responsive
  - [ ] Padding/margin menyesuaikan
- [ ] Resize ke 480px (mobile)
- [ ] **Expected**:
  - [ ] Quick actions stack 1 kolom
  - [ ] Tables scrollable horizontal
  - [ ] Buttons touch-friendly (min 44px)
- [ ] Test di landscape mobile
- [ ] **Expected**: Layout tetap rapi

---

## 📊 SUMMARY CHECKLIST

### 🔵 PEMINJAM (20 Tests)
- [ ] Dashboard & Stats
- [ ] CREATE booking
- [ ] READ bookings (own only)
- [ ] UPDATE booking (pending only)
- [ ] DELETE booking (pending only) - SweetAlert2 ✅
- [ ] View Ruangan (read-only)
- [ ] View Jadwal Reguler (read-only)
- [ ] Notifikasi

### 🟡 PETUGAS (30 Tests)
- [ ] Dashboard dengan Charts
- [ ] Approve/Reject bookings
- [ ] CRUD Ruangan - Delete dengan SweetAlert2 ✅
- [ ] CRUD Jadwal Reguler - Delete dengan SweetAlert2 ✅
- [ ] Export Laporan (Excel/PDF)
- [ ] TIDAK bisa akses Kelola User

### 🔴 ADMIN (35 Tests)
- [ ] Semua fitur Petugas ✅
- [ ] CRUD Kelola User - Delete dengan SweetAlert2 ✅
- [ ] Cannot delete own account

### 🆕 REGISTER & UI/UX (15 Tests)
- [ ] Register validation
- [ ] Register success dengan toast centered ✅
- [ ] Tab LOGIN/REGISTER centered ✅
- [ ] SweetAlert2 modal dengan spacing ✅
- [ ] NO backdrop stuck issues ✅
- [ ] Mobile responsive

---

## ✅ BUGS FIXED IN THIS VERSION

1. ✅ **Modal Backdrop Stuck** → Replaced with SweetAlert2
2. ✅ **Toast Notification Position** → Changed to top-center with better design
3. ✅ **Login/Register Tabs Alignment** → Centered with flexbox
4. ✅ **Register Error Handling** → Try-catch with better messages
5. ✅ **Email Domain** → Updated to @smkn1bantul.sch.id
6. ✅ **Lokasi Column** → Restored and functional
7. ✅ **SweetAlert2 Button Spacing** → Gap 12px, min-width 120px, larger padding

---

## 🚀 TESTING INSTRUCTIONS

1. **Start Server**: `php artisan serve`
2. **Open Browser**: http://127.0.0.1:8000
3. **Follow scenarios** in order: Peminjam → Petugas → Admin → Register
4. **Check each checkbox** as you complete tests
5. **Report any issues** yang ditemukan

**Expected Result**: ✅ ALL TESTS PASS without errors!

---

**Tested By**: _________________  
**Date**: _________________  
**Status**: [ ] PASS  [ ] FAIL  
**Notes**: _________________________________
