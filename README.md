# YI Cakes

Website toko kue YI Cakes untuk customer dan admin.

## Customer

1. Import SQL ke database `yi_cakes` melalui HeidiSQL.
2. Atur kredensial database menggunakan environment variable `YI_DB_HOST`, `YI_DB_NAME`, `YI_DB_USER`, dan `YI_DB_PASS`.
3. Jalankan server PHP dari folder project: `php -S 127.0.0.1:8000 -t .`
4. Buka `http://127.0.0.1:8000/customer/index.html`.

Katalog customer membaca produk aktif dari `api/products.php`. Customer dapat login/register, mengelola keranjang, checkout, dan mengirim detail pesanan ke WhatsApp admin.
