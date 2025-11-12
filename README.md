# 🛍️ **Toko Serbaguna — Laravel E-Commerce dengan WhatsApp Checkout**

<!-- <p align="center">
  <img src="public/screenshots/homepage.png" alt="Toko Serbaguna Screenshot" width="600"/>
</p> -->

<p align="center">
  <b>Toko Serbaguna</b> adalah aplikasi e-commerce ringan berbasis Laravel untuk menjual produk fisik dan voucher digital, dengan integrasi checkout langsung ke WhatsApp admin.
</p>

---

## ✨ **Fitur Utama**

-   📱 **Mobile-First Design** — UI responsif dan ringan, dioptimalkan untuk perangkat mobile.
-   🛒 **Shopping Cart** — Sistem keranjang belanja dinamis dengan counter dan total harga real-time.
-   💬 **WhatsApp Integration** — Checkout otomatis membuka chat ke admin toko dengan detail pesanan.
-   📦 **Mixed Products** — Mendukung dua jenis produk:
    -   **Produk Fisik** (barang kirim)
    -   **Voucher Digital** (kode otomatis dikirim setelah checkout)
-   🔧 **JSON Configuration** — Data produk, pengaturan toko, dan konfigurasi disimpan dalam file JSON sederhana.
-   ⚡ **Real-time Updates** — Update jumlah dan total harga secara instan tanpa reload halaman.
-   🧾 **Riwayat Pesanan (Orders)** — Tabel order dan order_items untuk menyimpan transaksi pelanggan.
-   🔐 **Role Management (Admin & User)** — Admin dapat mengelola produk, pengguna, dan laporan.
-   🪄 **Dashboard Admin** — Panel admin untuk mengatur produk, stok, harga, dan laporan transaksi.

---

## 🧠 **Teknologi yang Digunakan**

| Komponen   | Teknologi                                      |
| ---------- | ---------------------------------------------- |
| Backend    | Laravel 11 (PHP 8+)                            |
| Database   | MySQL / Postgresql                             |
| Frontend   | Blade, TailwindCSS, Alpine.js                  |
| Integrasi  | WhatsApp Checkout API (WuzAPI / WhatsApp Link) |
| Deployment | Easypanel / Laravel Sail / Localhost           |

---

## 🗂️ **Struktur Database**

| Tabel         | Deskripsi                                     |
| ------------- | --------------------------------------------- |
| `users`       | Menyimpan data pengguna (admin & user biasa). |
| `roles`       | Daftar role (`admin`, `user`).                |
| `products`    | Menyimpan data produk fisik dan digital.      |
| `orders`      | Menyimpan data pesanan pengguna.              |
| `order_items` | Detail item yang dibeli dalam setiap pesanan. |

---

## ⚙️ **Instalasi & Setup**

### 1️⃣ Clone Repository

```bash
git clone https://github.com/luqni/toko-wa.git
cd toko-wa
```

### 2️⃣ Install Dependencies

```bash
composer install
npm install && npm run build
```

### 3️⃣ Copy File .env

```bash
cp .env.example .env
```

### 4️⃣ Generate App Key

```bash
php artisan key:generate
```

## ✨ **📜 Lisensi**

Proyek ini dirilis di bawah lisensi MIT License — bebas digunakan dan dimodifikasi.
