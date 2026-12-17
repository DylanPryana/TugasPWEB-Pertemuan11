# PPDB Online SMK Nusantara v2 (PHP + MySQL)

Tugas Pemrograman Web Pertemuan 11: pengembangan aplikasi Penerimaan Peserta Didik Baru (PPDB) online SMK Nusantara dari pertemuan 10.
Dibuat dengan PHP native, MySQL, dan Bootstrap 5.

## Yang Baru di Versi 2
- **Upload berkas persyaratan**: Kartu Keluarga, Akta Kelahiran, Rapor, dan Pas Foto (JPG/PNG/PDF, maks. 2 MB)
- **Akses berkas aman**: file disimpan dengan nama acak, folder `uploads/` diblokir, dan file hanya bisa dibuka lewat `lihat-berkas.php` oleh pemiliknya atau admin
- **Riwayat status**: setiap perubahan status verifikasi tercatat (waktu, status lama → baru, catatan, oleh siapa)
- **Laporan admin**: statistik pendaftar, rekap per jurusan (sisa kuota, rata-rata nilai), tabel data dengan filter
- **Export CSV (Excel)** sesuai filter laporan
- **Beranda lebih lengkap**: persyaratan pendaftaran dan jadwal pelaksanaan
- Verifikasi hanya bisa dilakukan jika berkas sudah lengkap

## Fitur Lengkap

**Calon Siswa**
- Registrasi akun dan login
- Mengisi biodata, data orang tua, nilai rata-rata, dan memilih jurusan
- Upload berkas persyaratan
- Dashboard 5 tahapan (registrasi → biodata → berkas → verifikasi → pengumuman) + riwayat status
- Memperbaiki biodata/berkas jika ditolak panitia
- Cetak bukti pendaftaran

**Admin / Panitia**
- Dashboard rekap pendaftar
- Data pendaftar dengan filter, pencarian, dan kelengkapan berkas
- Detail pendaftar: lihat berkas, verifikasi (terverifikasi / ditolak + catatan), riwayat status
- Seleksi otomatis: ranking nilai per jurusan sesuai kuota
- Buka / tutup pengumuman hasil seleksi
- Kelola jurusan (tambah, edit, hapus, atur kuota)
- Laporan PPDB + unduh CSV

**Umum**
- Beranda: alur pendaftaran, persyaratan, jadwal, dan daftar jurusan
- Pengumuman: cek hasil seleksi dengan nomor pendaftaran

## Struktur Folder
```
ppdb-smk-nusantara-v2/
├── config.php              # koneksi database, session, fungsi bantu (cek login, riwayat, dll)
├── includes/               # header (navbar) dan footer
├── assets/style.css
├── index.php               # beranda
├── register.php / login.php / logout.php
├── pengumuman.php          # cek hasil seleksi
├── lihat-berkas.php        # menampilkan berkas dengan cek hak akses
├── uploads/                # berkas siswa (diblokir lewat .htaccess)
├── siswa/                  # dashboard, biodata, berkas, cetak bukti
├── admin/                  # dashboard, pendaftar, detail, seleksi, jurusan, laporan, export-csv
├── README.md
└── database.sql            # struktur dan data awal database
```

## Tabel Database (`ppdb_smk_nusantara_v2`)
| Tabel | Isi |
|---|---|
| `users` | akun login (role `siswa` / `admin`), password di-hash |
| `jurusan` | kode, nama, kuota, deskripsi |
| `pendaftaran` | biodata, nilai, jurusan pilihan, status verifikasi, status seleksi |
| `berkas` | berkas yang diupload (jenis, nama file, ukuran, waktu upload) |
| `riwayat_status` | riwayat perubahan status verifikasi |
| `pengaturan` | status pengumuman dibuka / ditutup |

## Cara Menjalankan (XAMPP)
1. Copy folder `ppdb-smk-nusantara-v2` ke `C:\xampp\htdocs\`
2. Start **Apache** dan **MySQL** di XAMPP Control Panel
3. Buka `http://localhost/phpmyadmin` → tab **Import** → pilih `database.sql` → **Import**
4. Buka `http://localhost/ppdb-smk-nusantara-v2`

## Akun Demo
| Role | Email | Password |
|---|---|---|
| Admin | admin@smknusantara.sch.id | admin123 |
| Calon siswa | rizky@gmail.com | siswa123 |

Akun calon siswa lain: nabila@gmail.com, dimas@gmail.com, ayu@gmail.com (password: siswa123).
Akun Ayu sengaja belum mengupload Pas Foto untuk contoh berkas yang belum lengkap.
