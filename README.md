# LAPORAN PRAKTIKUM 10 PEMROGRAMAN WEB

**Nama**: Rizky Opras Fernanda  
**NIM**: 312510101  
**Kelas**: I252A  
**Program Studi**: Teknik Informatika  
**Mata Kuliah**: Pemrograman Web

---

## 1. IDENTITAS DAN CAPAIAN PRAKTIKUM

### 1.1 Tujuan Praktikum

Tujuan dari Praktikum 10 adalah:

- Memahami konsep dasar OOP pada PHP, termasuk class, object, property, method, constructor, dan visibility.
- Membuat class dan object menggunakan operator `new`.
- Membuat class library yang dapat digunakan kembali.
- Menggunakan class Form untuk menghasilkan berbagai jenis input.
- Mengelola koneksi dan operasi database menggunakan class Database.
- Mengembangkan aplikasi CRUD sebelumnya menjadi aplikasi modular.
- Menerapkan front controller, routing, halaman 404, dan URL rewrite.

### 1.2 Perangkat yang Digunakan

Perangkat yang digunakan dalam praktikum ini adalah:

- XAMPP sebagai web server lokal.
- PHP sebagai bahasa pemrograman.
- MySQL sebagai sistem manajemen database.
- Visual Studio Code sebagai editor kode.
- Browser untuk menjalankan dan menguji aplikasi.
- phpMyAdmin untuk mengelola database.

### 1.3 Project yang Dikerjakan

Project yang digunakan bernama Lab10Web. Project ini merupakan pengembangan dari project praktikum sebelumnya.

Database yang digunakan tetap `praktikum8`. Tabel `data_barang` tetap dipertahankan, sedangkan tabel `mobil` dan `mahasiswa` ditambahkan untuk kebutuhan praktikum.

![Screenshot 1](screenshot/1.png)

---

## 2. PENGANTAR OBJECT-ORIENTED PROGRAMMING (OOP)

Object-Oriented Programming merupakan pendekatan pemrograman yang menyusun program berdasarkan object. Object memiliki data dan perilaku yang didefinisikan melalui sebuah class.

Class merupakan cetak biru untuk membuat object. Sementara itu, object merupakan hasil pembuatan dari class tersebut.

### 2.1 Manfaat OOP

Penggunaan OOP memiliki beberapa manfaat, yaitu:

- Membuat kode program lebih terorganisasi.
- Mengelompokkan data dan fungsi dalam satu class.
- Memungkinkan satu class digunakan untuk membuat banyak object.
- Mempermudah penggunaan kembali kode.
- Membantu mengatur akses terhadap data melalui visibility.

### 2.2 Praktik Class Mobil

Pada praktikum ini dibuat sebuah class bernama Mobil.

**File:** `class/Mobil.php`

Class Mobil memiliki tiga property, yaitu: `$warna`, `$merk`, `$harga`.

Ketiga property tersebut menggunakan visibility private, sehingga tidak dapat diakses langsung dari luar class.

Constructor digunakan untuk memberikan nilai awal pada object. Selain itu, terdapat dua method utama:

- `gantiWarna()` untuk mengubah warna mobil.
- `tampilkanInfo()` untuk mengambil informasi mobil.

Setelah class dibuat, selanjutnya dibuat dua object pada file:

`modules/oop/mobil.php`

Object pertama dibuat menggunakan nilai default, sedangkan object kedua dibuat menggunakan nilai yang ditentukan sendiri.

Object pertama kemudian diubah warnanya menggunakan method `gantiWarna()`.

Hasilnya menunjukkan bahwa perubahan pada satu object tidak memengaruhi object lainnya.

![Screenshot 2](screenshot/2.png)

### 2.3 Visibility

Visibility digunakan untuk mengatur hak akses terhadap property dan method.

Pada class Mobil, property dibuat private agar perubahan data dilakukan melalui method yang tersedia.

### 2.4 Latihan 1 — Class dan Object Mahasiswa

Selanjutnya dibuat class Mahasiswa.

**File:** `class/Mahasiswa.php`

Class ini memiliki tiga property: `$nim`, `$nama`, `$programStudi`.

Constructor digunakan untuk mengisi ketiga property tersebut.

Method yang dibuat adalah:

- `tampilkanData()` untuk mengambil informasi mahasiswa.
- `ubahProgramStudi()` untuk mengubah program studi mahasiswa.

Contoh penggunaan class dilakukan pada:

`modules/oop/mahasiswa.php`

Pada halaman tersebut dibuat tiga object mahasiswa dengan data yang berbeda. Salah satu object kemudian diubah program studinya.

Hasilnya ditampilkan dalam tabel agar perbedaan data setiap object dapat dilihat.

![Screenshot 3](screenshot/3.png)

---

## 3. CLASS LIBRARY DAN MODULARISASI

Class library merupakan kumpulan class yang dapat digunakan kembali oleh beberapa bagian aplikasi.

Pada project Lab10Web, class library diletakkan di dalam folder `class/`.

Project ini tetap menggunakan folder `modules/` dari praktikum sebelumnya. Dengan demikian, tidak dibuat folder `module/` baru.

![Screenshot 4](screenshot/4.png)

---

## 4. MEMBANGUN CLASS FORM DINAMIS

Class Form digunakan untuk membuat elemen HTML form secara dinamis.

Dengan menggunakan class ini, field tidak perlu ditulis berulang kali dalam bentuk HTML pada setiap halaman.

### 4.1 Implementasi Form.php

**File:** `class/Form.php`

Class Form memiliki beberapa property:

- `$fields` untuk menyimpan daftar field.
- `$action` untuk menentukan alamat tujuan form.
- `$submit` untuk menentukan tulisan tombol submit.

![Screenshot 5](screenshot/5.png)

### 4.2 Menggunakan Class Form

Penggunaan class Form dapat dilihat pada:

`modules/form/demo.php`

![Screenshot 6](screenshot/6.png)

![Screenshot 7](screenshot/7.png)

### 4.3 Latihan 2 — Pengembangan Form

Beberapa pengembangan form yang diterapkan adalah:

- Menggunakan input date untuk tanggal lahir.
- Menambahkan atribut required pada field yang wajib diisi.
- Menyediakan pilihan default pada select.
- Memproses data form menggunakan POST.
- Menampilkan kembali data yang diterima dengan escaping HTML.
- Menggunakan checkbox yang dapat mengirim lebih dari satu pilihan.

---

## 5. CLASS DATABASE DAN KONFIGURASI KONEKSI

Class Database digunakan untuk mengelola koneksi aplikasi dengan database MySQL.

Pada project Lab10Web, database yang digunakan tetap `praktikum8`, yaitu database dari praktikum sebelumnya.

### 5.1 Konfigurasi Database

Konfigurasi koneksi berada pada file:

`config/database.php`

### 5.2 Implementasi Database.php

**File:** `class/Database.php`

Class Database juga melakukan pemeriksaan koneksi. Jika koneksi gagal, aplikasi menampilkan pesan kesalahan yang telah disediakan.

Untuk operasi yang menerima input pengguna, aplikasi menggunakan prepared statement agar nilai input tidak langsung digabungkan ke dalam string SQL.

![Screenshot 8](screenshot/8.png)

![Screenshot 9](screenshot/9.png)

### 5.3 Pengujian Koneksi dan Tabel

Pengujian koneksi dilakukan melalui:

`modules/database/test.php`

Halaman ini menjalankan query untuk menghitung jumlah data pada tabel `data_barang`.

Jika query berhasil, aplikasi menampilkan pesan bahwa koneksi database berhasil melalui object Database.

Database tetap menggunakan `praktikum8`, sehingga tabel barang dari praktikum sebelumnya masih dapat digunakan.

![Screenshot 10](screenshot/10.png)

### 5.4 Rancangan Tabel Tambahan

Selain tabel `data_barang`, praktikum ini menggunakan dua tabel tambahan, yaitu tabel `mobil` dan tabel `mahasiswa`.

Query pembuatan tabel:

```sql
CREATE TABLE mobil (
    id_mobil INT AUTO_INCREMENT PRIMARY KEY,
    merk VARCHAR(100) NOT NULL,
    warna VARCHAR(50) NOT NULL,
    harga DECIMAL(15,2) NOT NULL
);

CREATE TABLE mahasiswa (
    id_mahasiswa INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    program_studi VARCHAR(100) NOT NULL
);
```

![Screenshot 11](screenshot/11.png)

---

## 6. INTEGRASI CLASS FORM DAN DATABASE

Integrasi dilakukan dengan menggabungkan penggunaan class Form dan class Database dalam satu aplikasi.

Class Form bertugas menghasilkan elemen input, sedangkan class Database bertugas menyediakan koneksi dan operasi database.

Pemrosesan POST dan validasi dilakukan pada masing-masing modul.

Pada proses tambah mobil, form dibuat menggunakan object Form.

Pada modul mahasiswa, prosesnya hampir sama, tetapi data yang disimpan adalah NIM, nama, dan program studi.

![Screenshot 12](screenshot/12.png)

![Screenshot 13](screenshot/13.png)

---

## 7. MEMBANGUN KERANGKA APLIKASI MODULAR

Pada bagian ini, project dikembangkan menjadi aplikasi modular.

Struktur project menggunakan folder yang sudah ada dan menambahkan beberapa komponen baru.

### 7.1 Struktur Direktori

Struktur project Lab10Web adalah:

```text
Lab10Web/
├── .htaccess
├── index.php
├── assets/
│   ├── css/
│   └── gambar/
├── class/
│   ├── Database.php
│   ├── Form.php
│   ├── Mobil.php
│   └── Mahasiswa.php
├── config/
│   └── database.php
├── helpers/
│   └── functions.php
├── modules/
│   ├── barang/
│   ├── mobil/
│   ├── mahasiswa/
│   ├── oop/
│   ├── form/
│   ├── database/
│   └── latihan/
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
└── views/
    ├── dashboard.php
    ├── profil.php
    ├── kontak.php
    └── 404.php
```

![Screenshot 14](screenshot/14.png)

### 7.2 Template

Template digunakan agar tampilan aplikasi konsisten.

Pada project ini terdapat tiga file template:

- `template/header.php`
- `template/sidebar.php`
- `template/footer.php`

Header berisi struktur awal HTML, judul aplikasi, dan pemanggilan CSS.

Sidebar berisi menu navigasi aplikasi.

Footer berisi bagian penutup halaman.

Dengan menggunakan template, setiap modul tidak perlu menuliskan ulang struktur halaman yang sama.

![Screenshot 15](screenshot/15.png)

---

## 8. ROUTING DAN URL REWRITE

Routing digunakan untuk menentukan halaman yang akan ditampilkan berdasarkan URL yang diakses pengguna.

Pada project Lab10Web, routing dilakukan melalui file `index.php`.

### 8.1 File .htaccess

File `.htaccess` digunakan untuk meneruskan request ke front controller.

Isi aturan rewrite:

```apache
RewriteEngine On

RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

RewriteRule ^(.+)$ index.php?page=$1 [QSA,L]
```

Aturan tersebut bekerja dengan cara memeriksa apakah request merupakan file atau direktori yang benar-benar tersedia.

Jika bukan, request diteruskan ke `index.php` dengan parameter page.

Dengan demikian, URL dapat dibuat lebih sederhana.

Contoh:

`http://localhost/Lab10Web/mobil/index`

### 8.2 Router index.php

File `index.php` berfungsi sebagai front controller.

Tugasnya adalah:

- Memuat helper dan class library.
- Membuat koneksi database.
- Membaca route dari URL.
- Memeriksa route melalui whitelist.
- Memuat file modul yang sesuai.
- Menampilkan konten melalui template.

Route disimpan dalam array `$routes`.

Jika route tidak terdaftar, aplikasi akan menampilkan halaman 404.

Penggunaan whitelist bertujuan agar pengguna tidak dapat memanggil file sembarangan melalui manipulasi URL.

### 8.3 Pengujian Routing

Pengujian dilakukan dengan membuka beberapa URL.

| Pengujian         | URL                                         |
| ----------------- | ------------------------------------------- |
| Dashboard         | `http://localhost/Lab10Web/`                |
| Daftar Mobil      | `http://localhost/Lab10Web/mobil/index`     |
| Tambah Mobil      | `http://localhost/Lab10Web/mobil/create`    |
| Daftar Mahasiswa  | `http://localhost/Lab10Web/mahasiswa/index` |
| Route tidak valid | `http://localhost/Lab10Web/admin/rahasia`   |

![Screenshot 16](screenshot/16.png)

![Screenshot 17](screenshot/17.png)

---

## 9. PENGUJIAN CRUD BARANG

Fitur CRUD barang merupakan fitur dari praktikum sebelumnya.

Pada Praktikum 10, fitur ini tetap dipertahankan untuk membuktikan bahwa pengembangan modular tidak merusak fitur yang sudah ada.

Pengujian dilakukan dengan menampilkan data barang, menambahkan data, mengubah data, dan menghapus data.

![Screenshot 18](screenshot/18.png)

![Screenshot 19](screenshot/19.png)

---

## 10. PENGUJIAN CRUD MOBIL DAN MAHASISWA

### 10.1 Pengujian CRUD Mobil

CRUD Mobil memiliki empat proses utama.

**Create**

Pengguna membuka form tambah mobil, kemudian mengisi merk, warna, dan harga.

Setelah tombol Simpan Mobil ditekan, data disimpan ke tabel mobil.

**Read**

Data yang tersimpan ditampilkan pada halaman daftar mobil.

**Update**

Pengguna memilih tombol Ubah untuk mengedit data mobil.

Setelah perubahan disimpan, data pada database diperbarui.

**Delete**

Pengguna memilih tombol Hapus dan mengonfirmasi penghapusan data.

Data yang dihapus tidak lagi muncul pada daftar mobil.

![Screenshot 20](screenshot/20.png)

![Screenshot 21](screenshot/21.png)

![Screenshot 22](screenshot/22.png)

### 10.2 Pengujian CRUD Mahasiswa

CRUD Mahasiswa memiliki proses yang sama dengan CRUD Mobil.

Data yang dikelola meliputi:

- NIM.
- Nama.
- Program Studi.

**Create**

Pengguna mengisi NIM, nama, dan program studi melalui form tambah mahasiswa.

**Read**

Data mahasiswa yang sudah tersimpan ditampilkan pada halaman daftar mahasiswa.

**Update**

Pengguna dapat mengubah informasi mahasiswa melalui tombol Ubah.

**Delete**

Data mahasiswa dapat dihapus melalui tombol Hapus.

![Screenshot 23](screenshot/23.png)

![Screenshot 24](screenshot/24.png)

---

## 11. LATIHAN PENGAYAAN

### A. Pengembangan Class

Pada latihan ini diterapkan konsep class, constructor, property private, dan method.

Class Mobil memiliki method `gantiWarna()` untuk mengubah warna mobil.

Class Mahasiswa memiliki method `ubahProgramStudi()` untuk mengubah program studi mahasiswa.

Kedua class menunjukkan bahwa perubahan property dapat dikendalikan melalui method.

### B. Form Dinamis

Form Dinamis dikembangkan dengan beberapa jenis input, seperti text, email, password, date, radio, select, checkbox, dan textarea.

Form juga menggunakan validasi server-side untuk memeriksa data yang diterima.

### C. Database

Operasi database menggunakan prepared statement melalui method `prepare()` pada class Database.

Nilai input diberikan melalui `bind_param()` agar tidak langsung digabungkan ke dalam perintah SQL.

### D. Routing dan Template

Project menggunakan daftar route whitelist pada `index.php`.

Jika ingin menambahkan halaman baru, route harus didaftarkan terlebih dahulu.

Template digunakan untuk menyatukan tampilan header, sidebar, dan footer.

---

## 12. DEBUGGING DAN PERMASALAHAN UMUM

Beberapa permasalahan yang dapat terjadi selama pengembangan aplikasi adalah:

| Permasalahan              | Penyebab                                  | Solusi                                           |
| ------------------------- | ----------------------------------------- | ------------------------------------------------ |
| Class not found           | File class belum dimuat atau path salah.  | Periksa `require_once` dan gunakan `__DIR__`.    |
| Cannot redeclare class    | File class dimuat berulang.               | Gunakan `require_once`.                          |
| Koneksi database gagal    | Konfigurasi salah atau MySQL tidak aktif. | Periksa `config/database.php` dan service MySQL. |
| URL rewrite tidak bekerja | `mod_rewrite` belum aktif.                | Periksa konfigurasi Apache.                      |
| CSS tidak tampil          | Path CSS salah.                           | Periksa alamat `assets/css/style.css`.           |

Dalam melakukan debugging, pemeriksaan dilakukan secara bertahap mulai dari koneksi database, struktur tabel, proses request, hingga routing.

---

## 13. PERTANYAAN PEMAHAMAN

**1. Jelaskan perbedaan class dan object dengan contoh.**

Class merupakan cetak biru yang digunakan untuk membuat object. Object merupakan hasil pembuatan dari class tersebut.

Contohnya class Mobil dapat digunakan untuk membuat object `$mobilA` dan `$mobilB`.

**2. Apa fungsi constructor dan kapan `__construct()` dijalankan?**

Constructor digunakan untuk memberikan nilai awal pada object. Method `__construct()` dijalankan secara otomatis ketika object dibuat menggunakan operator `new`.

**3. Jelaskan perbedaan public, private, dan protected.**

Public dapat diakses dari luar maupun dalam class. Private hanya dapat diakses dari class yang mendeklarasikannya. Protected dapat diakses dari class itu sendiri dan class turunannya.

**4. Apa fungsi `$this` di dalam method class?**

`$this` digunakan untuk mengakses property dan method milik object yang sedang menjalankan method tersebut.

**5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**

Karena class library berisi definisi class dan method. Halaman baru dihasilkan ketika aplikasi memuat class, membuat object, dan memanggil method yang diperlukan.

**6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.**

Pertama file `Form.php` dimuat menggunakan `require_once`. Kemudian dibuat object menggunakan `new Form()`. Field ditambahkan menggunakan `addField()`, kemudian form ditampilkan menggunakan `displayForm()` atau `displayFields()`.

**7. Apa tanggung jawab class Database?**

Class Database bertanggung jawab mengelola koneksi database dan menyediakan method untuk menjalankan query, prepared statement, mengambil data, dan menutup koneksi.

**8. Mengapa konfigurasi koneksi dipisahkan dari class Database?**

Agar pengaturan koneksi tidak ditulis berulang kali dalam class. Dengan pemisahan tersebut, perubahan host atau database dapat dilakukan melalui satu file konfigurasi.

**9. Apa perbedaan module dan template?**

Module berisi fitur aplikasi seperti CRUD barang, mobil, dan mahasiswa. Template berisi bagian tampilan yang digunakan bersama seperti header, sidebar, dan footer.

**10. Apa fungsi index.php sebagai front controller?**

Index.php menjadi gerbang utama aplikasi. File ini membaca request, memeriksa route, memilih halaman yang akan ditampilkan, dan memuat template.

**11. Bagaimana .htaccess meneruskan URL ke index.php?**

.htaccess menggunakan mod_rewrite untuk meneruskan URL yang bukan file atau direktori fisik ke index.php dengan parameter page.

**12. Mengapa router perlu whitelist route?**

Whitelist membatasi halaman yang dapat dipanggil oleh pengguna. Hal ini mencegah input URL digunakan untuk memanggil file yang tidak diizinkan.

**13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?**

SQL injection merupakan serangan dengan memasukkan perintah SQL melalui input pengguna. Prepared statement memisahkan struktur query dengan nilai input sehingga nilai tersebut diperlakukan sebagai data, bukan perintah SQL.

**14. Jelaskan alur request browser hingga konten modul ditampilkan.**

Browser mengirim request ke Apache. Apache menerapkan aturan `.htaccess` dan meneruskan request ke `index.php`. Router membaca route dan mencocokkannya dengan whitelist. Setelah route ditemukan, modul dipanggil dan kontennya ditampilkan menggunakan template header, sidebar, dan footer.
