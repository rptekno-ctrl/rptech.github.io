# POS Inventory

Aplikasi POS ringan untuk database `inventory` MySQL/MariaDB yang sudah ada.

## Fitur awal

- Kasir penjualan dengan pencarian kode barcode/kode barang/nama barang.
- Simpan nota ke tabel lama `notajualkassa` dan detail penjualan ke `jualkassa`.
- Stok barang di tabel `barang` otomatis berkurang saat checkout.
- Dashboard ringkas untuk omzet hari ini, jumlah nota, produk, dan stok menipis.
- Daftar produk dan riwayat nota.

## Cara menjalankan

1. Pastikan MySQL/MariaDB sudah berisi database `inventory` dari file `inventory.sql`.
2. Salin folder `pos-inventory` ini ke folder web server lokal, misalnya `htdocs` di XAMPP.
3. Buka `config/database.php`, lalu sesuaikan host, nama database, user, dan password.
4. Akses aplikasi dari browser:

```text
http://localhost/pos-inventory/public/
```

## Catatan tabel

Proyek ini sengaja mengikuti struktur database lama:

- Produk: `barang`
- Detail penjualan kasir: `jualkassa`
- Header nota kasir: `notajualkassa`
- User kasir: `user`

Kolom lama tetap dipakai apa adanya agar aplikasi baru bisa berdampingan dengan sistem yang sudah ada.

## Opsi stok

Secara bawaan aplikasi menolak transaksi jika stok barang tidak cukup. Jika toko memang mengizinkan stok minus, ubah ini di `config/database.php`:

```php
'allow_negative_stock' => true,
```

## Opsi harga

Harga default POS memakai `HJ2`, karena pada data yang ada kolom ini terlihat sebagai harga satuan/eceran. Jika ingin memakai harga lain, ubah:

```php
'default_price_column' => 'HJ1',
```
