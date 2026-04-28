# Coffee Valley Management System

Project ini adalah sistem manajemen operasional untuk **Coffee Valley**, mencakup pengelolaan katalog biji kopi (Beans), distributor, harga promo harian (Daily Bean), dan pencatatan pesanan (Order List).

## 🚀 Fitur Utama
- **Dashboard Home**: Menampilkan "Bean of the Day" secara otomatis berdasarkan data promo harian.
- **Katalog Produk**: Manajemen data biji kopi (CRUD) beserta deskripsi dan harga normal.
- **Manajemen Distributor**: Pengelolaan data mitra distributor dengan fitur dependent dropdown (Negara > Wilayah > Kota).
- **Sistem Pemesanan (Order)**: Pencatatan pesanan distributor dengan logika *Price Overriding* (otomatis mendeteksi harga promo jika ada).
- **Promo Harian**: Special harga khusus untuk produk tertentu.

## 🛠️ Tech Stack
- **Backend**: PHP (CodeIgniter 3)
- **Database**: MySQL / MariaDB
- **Frontend**: AdminLTE V3 (Bootstrap 4), jQuery, FontAwesome
- **API**: https://countriesnow.space/api/v0.1/countries/state/cities.
- **Logic**: AJAX untuk dependent dropdown dan auto-price calculation pada modal order.


## 📊 Struktur Database
Project ini menggunakan tabel-tabel utama yang saling berelasi:
1. `users`: Autentikasi dan profil pengguna.
2. `beans`: Data master biji kopi.
3. `distributor`: Data master mitra distributor.
4. `daily_bean`: Tabel referensi harga promo harian.
5. `order_list`: Pencatatan transaksi yang menghubungkan beans, distributor, dan harga promo.

## ⚙️ Instalasi
1. Clone repository ini.
2. Import file database yang tersedia (`db_technical_test.sql`).
3. Sesuaikan konfigurasi database di `application/config/database.php`.
4. Jalankan project di server lokal (XAMPP).
5. Gunakan akun admin untuk login (default: `admin` / `admin`).

## 📝 Catatan Logika Bisnis
- **Harga Order**: Jika `bean_id` yang dipesan terdapat dalam tabel `daily_bean` pada tanggal `order_date`, maka sistem akan menggunakan `sale_price`. Jika tidak, sistem menggunakan `price` normal dari tabel `beans`.
- **Audit**: Harga satuan saat transaksi disimpan ke dalam kolom `price_at_order` di tabel `order_list` untuk menjaga akurasi laporan meskipun harga di kemudian hari berubah.

---
*Taste the love in every cup!*