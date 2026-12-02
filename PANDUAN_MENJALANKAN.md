# Panduan Menjalankan Aplikasi Manajemen Data Mata Kuliah (MVC Native PHP)

Panduan ini disusun khusus untuk menjalankan proyek **`projek-mata-kuliah`** menggunakan **XAMPP** di Windows (terdeteksi terpasang di `C:\xampp`).

---

## 1. Persiapan Lokasi Proyek

Aplikasi saat ini tersimpan di:
`C:\Users\BISMILLAHI\.gemini\antigravity\scratch\projek-mata-kuliah`

Anda dapat memilih salah satu dari dua cara berikut:

### Cara A — Menggunakan Apache & MySQL XAMPP (Disarankan untuk Praktikum)
1. Salin folder `projek-mata-kuliah` ke dalam folder `C:\xampp\htdocs\` sehingga menjadi:
   `C:\xampp\htdocs\projek-mata-kuliah`
2. Buka **XAMPP Control Panel**.
3. Klik tombol **Start** pada modul **Apache** dan **MySQL** hingga keduanya berstatus *Running* (berwarna hijau).

### Cara B — Menggunakan PHP Built-in Server + MySQL XAMPP
1. Buka **XAMPP Control Panel** dan jalankan modul **MySQL** (klik **Start**).
2. Buka PowerShell / Terminal, masuk ke folder proyek:
   ```powershell
   cd "C:\Users\BISMILLAHI\.gemini\antigravity\scratch\projek-mata-kuliah"
   ```
3. Jalankan server PHP bawaan:
   ```powershell
   C:\xampp\php\php.exe -S localhost:8000
   ```

---

## 2. Import Database (`database.sql`)

1. Buka browser, lalu akses **phpMyAdmin** di:
   `http://localhost/phpmyadmin`
2. Klik tab **Import** (atau **SQL**).
3. Pilih file `database.sql` yang ada di dalam folder `projek-mata-kuliah`, lalu klik **Go / Import**.
   - Atau jika lewat menu **SQL**, salin seluruh isi `database.sql` lalu klik **Go**.
4. Pastikan database **`db_akademik`** dan tabel **`mata_kuliah`** (berisi 4 data awal) sudah muncul di panel kiri phpMyAdmin.

> **Catatan Konfigurasi Database:**  
> Pengaturan default di `config/Database.php` adalah:
> - Host: `127.0.0.1`
> - Database: `db_akademik`
> - Username: `root`
> - Password: `` (kosong, bawaan XAMPP)  
> Jika MySQL Anda menggunakan password atau port khusus, ubah nilai properti di `config/Database.php`.

---

## 3. Membuka Aplikasi di Browser

- Jika memakai **Cara A (XAMPP Apache)**:
  Buka `http://localhost/projek-mata-kuliah/`
- Jika memakai **Cara B (PHP Built-in Server)**:
  Buka `http://localhost:8000/`

---

## 4. Panduan Menguji Fitur CRUD (Untuk Demonstrasi & Video)

1. **Read (Tampil Data):**
   - Halaman utama menampilkan ringkasan jumlah mata kuliah, status Aktif/Tidak Aktif, total SKS, dan tabel seluruh data dari `mata_kuliah`.
2. **Create (Tambah Data):**
   - Klik tombol **+ Tambah Mata Kuliah** (`index.php?action=create`).
   - Isi **Kode Mata Kuliah** (unik, misal `SSI-0402`), **Nama Mata Kuliah** (unik), pilih **Program Studi** dari dropdown, isi **Semester** (`1–8`), **Bobot SKS** (`1–6`), dan pilih **Status** (`Aktif` / `Tidak Aktif`).
   - Klik **Simpan Data**. Data baru akan langsung muncul di tabel.
3. **Update (Edit Data):**
   - Klik tombol **Edit** pada salah satu baris (`index.php?action=edit&id=...`).
   - Ubah data (misalnya Program Studi atau Status menjadi `Tidak Aktif`), lalu klik **Perbarui Data**.
4. **Delete (Hapus Data):**
   - Klik tombol **Hapus** pada salah satu baris (`index.php?action=delete&id=...`).
   - Konfirmasi dialog browser untuk menghapus data dari database.
5. **Uji Validasi & Keamanan:**
   - Coba masukkan Kode atau Nama Mata Kuliah yang sudah ada: sistem menampilkan pesan error ramah tanpa *crash*.
   - Coba masukkan karakter HTML seperti `<script>alert(1)</script>` pada Nama Mata Kuliah: teks akan ditampilkan apa adanya sebagai teks biasa (aman dari XSS karena `htmlspecialchars`).

---

## 5. Daftar Berkas Inti Proyek

```text
projek-mata-kuliah/
├── config/
│   └── Database.php              # Koneksi PDO MySQL (ERRMODE_EXCEPTION, EMULATE_PREPARES=false)
├── models/
│   └── MataKuliah.php            # Model OOP dengan 5 method CRUD PDO Prepared Statements
├── controllers/
│   └── MataKuliahController.php  # Pengatur alur index, create, edit, delete & validasi input
├── views/
│   ├── index.php                 # Tampilan tabel data, badge status, dan aksi CRUD
│   ├── create.php                # Form tambah data (select Prodi & radio Status)
│   └── edit.php                  # Form edit data (hidden ID, select & radio terpilih)
├── database.sql                  # DDL tabel mata_kuliah + 4 data dummy awal
└── index.php                     # Front Router (?action=create/edit/delete)
```
