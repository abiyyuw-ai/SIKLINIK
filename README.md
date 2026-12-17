# SIKLINIK — Sistem Informasi Antrean Klinik

Aplikasi antrean klinik berbasis PHP Native, MySQL, HTML, CSS, dan JavaScript. Dibuat untuk demonstrasi UAS Pemrograman Berorientasi Objek.

## Fitur
- Login pasien dan admin dengan session.
- Registrasi pasien berisi nama, NIK, alamat, usia, username, dan password.
- Pengambilan antrean online dengan pilihan Poli Umum, Gigi, THT, Kandungan, Bedah, dan Mata.
- Kategori umum, ibu hamil, dan lansia. Usia >= 60 otomatis menjadi kategori lansia.
- Admin dapat memasukkan antrean offline.
- Admin dapat verifikasi, menolak, memanggil, dan menyelesaikan antrean.
- Display publik memperbarui data otomatis setiap 5 detik.
- Mode ramah lansia memperbesar teks dan tombol.
- Struktur OOP: encapsulation, inheritance, dan polymorphism.

## Kebutuhan
- XAMPP (Apache + MySQL)
- PHP 8.0+ dengan ekstensi PDO MySQL
- Browser modern

## Instalasi XAMPP
1. Ekstrak folder `SIKLINIK_Project` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/SIKLINIK_Project/setup.php` satu kali.
4. Jika muncul pesan instalasi berhasil, buka `http://localhost/SIKLINIK_Project/`.
5. Setelah instalasi, hapus atau ubah nama `setup.php` demi keamanan.

Alternatif: impor file `database/siklinik_db.sql` melalui phpMyAdmin. Jika memakai cara ini, tabel terbentuk tetapi akun demo dibuat oleh `setup.php`; jalankan setup untuk membuat akun demo.

## Akun demo
| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Pasien | `pasien` | `pasien123` |

Pasien juga dapat membuat akun sendiri melalui menu Daftar Pasien.

## Alur penggunaan
1. Pasien mendaftar akun, kemudian login.
2. Pasien mengisi nama, NIK, alamat, usia, memilih poli, lalu mengambil antrean.
3. Sistem membuat status `pending`.
4. Admin login, memeriksa data dan menekan Verifikasi atau Tolak.
5. Antrean yang terverifikasi dapat dipanggil. Status `called` tampil di display publik.
6. Setelah pelayanan selesai, admin menekan Selesai.
7. Pasien dan masyarakat dapat membuka halaman Display Antrean.

## Struktur folder
- `config/` koneksi database.
- `classes/` kelas OOP User, Patient, Admin, Queue, dan kategori antrean.
- `includes/` bootstrap dan template halaman.
- `database/` struktur tabel SQL.
- `api/` endpoint data display.
- `assets/` CSS dan JavaScript.
- `setup.php` instalasi database dan akun demo.

## Penerapan OOP
- Encapsulation: properti `User`, `Patient`, dan `Queue` menggunakan akses `protected`/`private`; data diakses melalui getter.
- Inheritance: `Patient` dan `Admin` mewarisi kelas abstrak `User`.
- Polymorphism: `QueueCategory` mendefinisikan `getCode()`, `getLabel()`, dan `getPriority()`. Kelas `GeneralQueue`, `PregnancyQueue`, dan `ElderlyQueue` memberi implementasi masing-masing.
- Struktur data: antrean disimpan di MySQL dan ditampilkan berdasarkan status serta waktu pendaftaran.

## Catatan
Ini adalah prototipe akademik/demo, bukan sistem rekam medis siap produksi. Gunakan data dummy, aktifkan HTTPS, ubah kredensial database, tambahkan CSRF protection, audit log, pembatasan akses, dan kebijakan privasi sebelum dipakai di klinik sungguhan.
