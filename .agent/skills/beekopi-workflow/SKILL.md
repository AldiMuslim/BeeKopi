---
name: beekopi-workflow
description: >-
  Standar teknis, arsitektur keamanan transaksi stok, aturan UI/UX Dark Mode, konvensi AuditLog,
  serta peta progres pengembangan aplikasi POS & ERP Bee Kopi (Laravel 13 + Livewire 3).
  Gunakan skill ini setiap kali membangun, me-refactor, men-debug, atau meninjau fitur pada
  modul Admin, Produksi, Sales, maupun Management di repositori Bee Kopi.
---

# Bee Kopi — Technical Workflow & Engineering Standards

Panduan standar teknis wajib untuk pengembangan sistem POS & ERP **Bee Kopi** agar seluruh modul memiliki integritas data stok yang kuat, jejak audit yang seragam, dan tampilan Dark Mode yang konsisten.

---

## 1. Standar Teknis Laravel 13 & Livewire 3

### Tech Stack Utama
- **Backend**: PHP `^8.3`, Laravel Framework `^13.17`
- **Reactive Full-Stack**: Livewire `^3.6.4` & Livewire Volt `^1.7.0`
- **Frontend & Styling**: Tailwind CSS `^3.1` (`darkMode: 'class'`, `@tailwindcss/forms`), Alpine.js, Chart.js
- **Reporting & Export**: `barryvdh/laravel-dompdf` (`^3.1`), `maatwebsite/excel` (`^4.0`), CSV Stream UTF-8 BOM
- **Testing**: Pest `^4.7` & PHPUnit `^12.5`

### Arsitektur Komponen Livewire
1. **Namespace & Layout**:
   - Komponen halaman penuh berada di `App\Livewire\{Admin|Produksi|Sales|Management}\*` dengan view di `resources/views/livewire/{admin|produksi|sales|management}/*.blade.php`.
   - Method `render()` wajib mengembalikan `->layout('layouts.app')`.
2. **Single Root Element**:
   - Seluruh isi file Blade Livewire **wajib** dibungkus dalam satu elemen root `<div>` tunggal.
   - Library eksternal per halaman (misal `<script src="...chart.js"></script>`) harus diletakkan **di dalam** root `<div>` tersebut, bukan di luar.
3. **Paginasi & Reset Filter**:
   - Gunakan trait `WithPagination` dan `protected $paginationTheme = 'tailwind';`.
   - Selalu panggil `$this->resetPage()` pada lifecycle hook `updatingSearch()` dan setiap perubahan filter/tab.
4. **Grouped Closure pada Query Pencarian**:
   - Setiap pencarian multi-kolom (`orWhere` / `orWhereHas`) **wajib** dibungkus dalam closure `where(function ($sub) { ... })` agar tidak membocorkan scope keamanan seperti `lapak_id`, `status`, atau rentang tanggal:
     ```php
     Model::query()
         ->where('lapak_id', $lapakId)
         ->when($this->search, function ($q) {
             $q->where(function ($sub) {
                 $sub->where('kode_distribusi', 'like', "%{$this->search}%")
                     ->orWhereHas('lapak', fn($l) => $l->where('nama_lapak', 'like', "%{$this->search}%"));
             });
         });
     ```
5. **Defensive Schema Check di Luar Loop**:
   - Bila memeriksa kolom/tabel opsional (`Schema::hasColumn(...)` / `Schema::hasTable(...)`), simpan hasilnya ke variabel **satu kali sebelum loop/query** untuk mencegah query metadata berulang (N+1 schema check).
6. **Standar Elemen Form & Anti Double-Submit**:
   - Elemen `<select>` wajib memakai padding kanan aman (`pl-3.5 pr-9 py-2`) agar teks tidak bertabrakan dengan ikon panah `@tailwindcss/forms`.
   - Tombol aksi mutasi/submit wajib dilengkapi `wire:loading.attr="disabled"` dan feedback `wire:loading` / `wire:target`.
   - Format mata uang konsisten `Rp {{ number_format($nominal, 0, ',', '.') }}` dan desimal stok adaptif (`$val == floor($val) ? 0 : 2`).

---

## 2. Standar Dark Mode (`darkMode: 'class'`)

### Cara Kerja Tema di Bee Kopi
- `resources/views/layouts/app.blade.php` menjalankan script anti-flicker di `<head>` yang membaca `localStorage.getItem('beekopi_theme')` (fallback `prefers-color-scheme: dark`), menyematkan class `.dark` pada `<html>`, menyediakan fungsi global `window.toggleBeeKopiTheme()`, memancarkan `CustomEvent('theme-changed', { detail: { dark } })`, dan memulihkan tema saat `livewire:navigated`.
- `resources/css/app.css` memiliki aturan `@layer base` untuk `html.dark` yang secara otomatis memetakan utilitas permukaan terang ke palet Slate gelap:
  - `bg-gray-50` -> `#0f172a` (`slate-900`)
  - `bg-white` -> `#1e293b` (`slate-800`)
  - `bg-gray-100` / `bg-gray-50/50` -> `#334155` (`slate-700`)
  - `text-gray-900` / `text-gray-800` -> `#f8fafc` (`slate-50`)
  - `text-gray-700` / `text-gray-600` -> `#cbd5e1` (`slate-300`)
  - `text-gray-500` / `text-gray-400` -> `#94a3b8` (`slate-400`)
  - `border-gray-100..300` & `divide-gray-100..200` -> `#334155` (`slate-700`)
  - `input`, `select`, `textarea` -> background `#0f172a`, border `#475569`, text `#f8fafc`
  - Soft badges (`bg-amber-50`, `bg-emerald-50`, `bg-rose-50`, `bg-blue-50`) otomatis menyesuaikan transparansi dan kontras teks.

### Aturan Wajib Penulisan Blade untuk Dark Mode
1. **Gunakan Palet Semantik Standar**:
   - Wrapper halaman: `<div class="p-4 sm:p-6 bg-gray-50 min-h-screen">`
   - Card/Kontainer: `bg-white rounded-xl (atau rounded-2xl) shadow-sm border border-gray-100`
   - Aksen Brand Utama: `amber-600` / `amber-700`
   - Status Semantik: `emerald` (aman/masuk/sukses/setuju), `amber` (menipis/pending/peringatan), `rose` (habis/rusak/tolak/error), `blue` (informasi/transit).
2. **Dilarang Menggunakan Inline Color Hardcode**:
   - Jangan gunakan `style="background-color: #fff"` atau warna hex statis pada komponen UI layar yang akan merusak kontras `html.dark` (kecuali khusus blok cetak `@media print` / nota termal / PDF DomPDF).
3. **Tambahkan Varian `dark:*` Eksplisit pada Elemen Kustom**:
   - Untuk elemen di luar cakupan override otomatis (seperti `bg-amber-100`, `bg-gray-200`, tombol sekunder, navigasi, atau highlight aktif), sertakan pasangan `dark:*` eksplisit (misal `dark:bg-slate-800 dark:border-slate-700 dark:text-slate-200`).
   - Backdrop modal standar: `fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4`.
4. **Sinkronisasi Chart.js dengan Dark Mode**:
   - Saat merender grafik Chart.js, baca `document.documentElement.classList.contains('dark')` untuk warna label/grid awal dan dengarkan event `window.addEventListener('theme-changed', ...)` agar grafik memperbarui warna tanpa reload halaman.

---

## 3. Keamanan Transaksi Stok (`DB::transaction` + `lockForUpdate()`)

Seluruh operasi yang mengubah kuantitas stok (`BahanBaku::stok_sekarang`, `Produk::stok_pusat`, `StokLapak::jumlah_stok`) maupun status dokumen finansial/logistik (`DistribusiStok`, `Transaksi`, `LaporanLapak`) **WAJIB** mematuhi aturan atomisitas dan *pessimistic locking* berikut:

1. **Gunakan Closure `DB::transaction()` di Dalam `try-catch`**:
   - Hindari `DB::beginTransaction()` manual yang rawan lupa `rollBack()` pada early return. Gunakan `DB::transaction(function () { ... })` dan lempar `\Exception` untuk membatalkan transaksi secara otomatis.
2. **Kunci Baris dengan `lockForUpdate()` Sebelum Validasi Akhir**:
   - Jangan mengandalkan state properti Livewire semata karena rentan *race condition* antar tab/operator.
   - Kunci record induk dokumen (idempotency guard) dan baris stok di dalam transaksi, cek ulang status & saldo stok, baru lakukan mutasi `increment()` / `decrement()`.
3. **Urutan Penguncian Konsisten**:
   - Saat mengunci banyak item (misal keranjang POS atau detail distribusi), urutkan atau iterasi secara konsisten untuk mencegah *deadlock*.

### Pola Standar Transaksi Stok Bee Kopi
```php
try {
    DB::transaction(function () use ($id) {
        // 1. Kunci dokumen & pastikan belum diproses (Idempotency Check)
        $dokumen = DistribusiStok::with('details.produk')
            ->where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($dokumen->status !== 'dalam_transit') {
            throw new \Exception("Dokumen #{$dokumen->kode_distribusi} sudah diproses sebelumnya.");
        }

        // 2. Kunci baris stok terkait & validasi kecukupan saldo aktual di DB
        foreach ($dokumen->details as $detail) {
            $produk = Produk::where('id', $detail->produk_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($produk->stok_pusat < $detail->jumlah_cup) {
                throw new \Exception("Stok {$produk->nama_produk} tidak mencukupi (Sisa: {$produk->stok_pusat} cup).");
            }

            $produk->decrement('stok_pusat', $detail->jumlah_cup);
        }

        // 3. Update status dokumen
        $dokumen->update([
            'status' => 'diterima',
            'penerima_id' => auth()->id(),
        ]);

        // 4. Catat AuditLog di dalam transaksi yang sama (Atomic Audit Trail)
        $this->catatAudit(
            'Penerimaan Distribusi Stok',
            "Menerima pengiriman #{$dokumen->kode_distribusi} pada lapak tujuan"
        );
    });

    session()->flash('message', 'Transaksi stok berhasil diproses!');
} catch (\Exception $e) {
    session()->flash('error', $e->getMessage());
}
```

---

## 4. Standar Logging `AuditLog`

Tabel `audit_logs` memiliki kolom `user_id`, `aktivitas` (judul ringkas aksi), dan `keterangan` (rincian konteks operasional). Modul `Admin\AuditLogIndex` menggunakan *Smart Parser* (`analisaLog()`) untuk mengelompokkan modul dan tingkat risiko secara otomatis.

### Helper Standar di Komponen Livewire
Tambahkan dan panggil helper berikut **di dalam** `DB::transaction` pada setiap aksi penting (CRUD master, mutasi stok, racik batch, dispatch/terima/tolak distribusi, kasir/tutup shift, verifikasi laporan):

```php
private function catatAudit(string $judul, ?string $rincian = null): void
{
    $hasKeterangan = Schema::hasColumn('audit_logs', 'keterangan');

    $data = [
        'user_id'   => auth()->id(),
        'aktivitas' => ($rincian && !$hasKeterangan) ? "{$judul}: {$rincian}" : $judul,
    ];

    if ($rincian && $hasKeterangan) {
        $data['keterangan'] = $rincian;
    }

    AuditLog::create($data);
}
```

### Konvensi Penamaan agar Terbaca Smart Parser `AuditLogIndex`
1. **Kata Kunci Deteksi Modul** (sertakan salah satu pada `$judul` atau `$rincian`):
   - **Produksi & Resep**: `racik`, `resep`, `varian`, `hpp`
   - **Inventori Bahan**: `bahan baku`, `belanja`, `stok gudang`
   - **Distribusi Lapak**: `distribusi`, `pengiriman`, `dispatch`, `restock`
   - **Armada Lapak / Sales**: `lapak`, `armada` (sertakan nama lapak, kode transaksi/laporan)
   - **Katalog Produk**: `produk`, `menu`
   - **Manajemen User**: `pengguna`, `akun`, `sandi`, `user`
2. **Kata Kunci Deteksi Tingkat Risiko**:
   - **Kritis / Sensitif (Badge Merah)**: gunakan kata `reset`, `sandi`, `nonaktif`, `hapus`, `koreksi`, `tolak`, `batal`, `rusak`, `selisih`, atau `bersihkan` untuk aksi destruktif/anomali.
   - **Eksekusi / Input (Badge Hijau)**: gunakan kata `meracik`, `tambah`, `menambah`, `konfirmasi`, `dispatch`, `belanja`, `diterima`, atau `duplikat` untuk transaksi operasional normal.
3. **Kelengkapan Rincian (`$rincian`)**:
   - Wajib mencantumkan **identitas objek** (nomor transaksi / kode distribusi / nama bahan / nama lapak), **kuantitas & satuan** (`+10 kg`, `-25 cup`), **nominal Rupiah** bila relevan, serta **catatan/alasan** operator.

---

## 5. Daftar Progres Pengembangan Bee Kopi

### Selesai & Terstandarisasi (Done)

#### A. Modul Admin (`App\Livewire\Admin\*`) — SELESAI
- [x] `DashboardAdmin` (`/admin/dashboard`) — KPI finansial & operasional, 4 grafik Chart.js interaktif, indikator bahan/produk kritis, live feed 6 aktivitas `AuditLog` terbaru.
- [x] `KelolaUser` (`/admin/users`) — Manajemen akun multi-peran (`admin`, `management`, `produksi`, `sales`), pemetaan penugasan lapak, toggle status aktif/nonaktif, reset kata sandi, dan integrasi `AuditLog`.
- [x] `KelolaLapak` (`/admin/lapak`) — CRUD titik cabang armada lapak & status operasional dengan proteksi relasi dan `AuditLog`.
- [x] `KelolaProduk` (`/admin/produk`) — Manajemen katalog menu, harga jual, kalkulasi HPP resep otomatis, dan `AuditLog`.
- [x] `AuditLogIndex` (`/admin/audit-log`) — Smart parser modul & klasifikasi risiko, multi-filter (role, user, periode, tanggal, level kritis), modal detail inspector, ekspor CSV UTF-8 BOM, dan pembersihan log >90 hari.

#### B. Modul Produksi (`App\Livewire\Produksi\*`) — SELESAI
- [x] `KelolaBahanBaku` (`/produksi/bahan-baku` & `/admin/bahan-baku`) — Master bahan mentah, sinkronisasi ulang HPP produk otomatis saat harga beli berubah, mutasi masuk/pemakaian/waste (`RiwayatBahanBaku`), proteksi hapus histori, `DB::transaction` + `lockForUpdate()`, dan `AuditLog`.
- [x] `RacikKopi` (`/produksi/racik-kopi`) — Kalkulasi kapasitas batch maksimal real-time, konversi satuan otomatis (`kg <-> gram`, `liter <-> ml`), pemotongan bahan mentah & penambahan `stok_pusat` atomik dengan `lockForUpdate()`, auto-log pemakaian, serta `AuditLog`.
- [x] `PermintaanRestockLapak` (`/produksi/restock-lapak`) — Dashboard pantauan stok produk siap jual di pusat, filter stok kritis (<10 cup), konfirmasi siap kirim/dispatch (`pending` -> `dalam_transit`) dengan `lockForUpdate()`, cetak surat jalan, dan `AuditLog`.

---

### Tahap Selanjutnya (Next Target: Sales & Management)

#### C. Modul Sales (`App\Livewire\Sales\*`) — TARGET BERIKUTNYA
- [ ] `KasirLapak` (`/sales/kasir`):
  - Refactor transaksi manual `DB::beginTransaction()` menjadi closure `DB::transaction()` + `lockForUpdate()` pada `StokLapak` sebelum pemotongan stok.
  - Pastikan akurasi pembayaran Tunai, QRIS, dan Split Payment (`bayar_tunai + bayar_qris === total_harga`), pengalihan shift otomatis bila laporan hari ini sudah terkunci, cetak struk nota, pencatatan `AuditLog`, serta perapihan UI & Dark Mode.
- [ ] `PenerimaanStok` (`/sales/penerimaan-stok`):
  - Selaraskan transisi status pengiriman dari Gudang Pusat (`pending` / `dalam_transit` -> `diterima` atau `ditolak`).
  - Terapkan `lockForUpdate()` pada `DistribusiStok`, `StokLapak`, dan `Produk` (saat pengembalian stok ditolak), validasi wajib alasan penolakan, integrasi `AuditLog` (`diterima` / `tolak`), serta penyempurnaan UI & Dark Mode.
- [ ] `LaporanPenutupan` (`/sales/laporan-penutupan`):
  - Bungkus pengiriman penutupan shift (`LaporanLapak`) dalam `DB::transaction()` dengan pengecekan kunci unik harian (`lapak_id` + `tanggal`) menggunakan `lockForUpdate()` agar bebas duplikasi.
  - Rekonsiliasi stok sistem vs sisa fisik opname & cup rusak, kalkulasi uang makan, jatah minum staff, pengeluaran operasional lain, setoran bersih tunai, pencatatan `AuditLog` (tandai kata kunci `selisih` / `rusak` bila ada deviasi), serta UI & Dark Mode.

#### D. Modul Management (`App\Livewire\Management\*`) — TARGET LANJUTAN
- [ ] `AlokasiStok` (`/management/alokasi-stok`):
  - **Kritis — Sinkronisasi Siklus Distribusi**: Pastikan tidak terjadi pemotongan `Produk::stok_pusat` ganda antara penerbitan tiket di `Management\AlokasiStok` (`pending`), konfirmasi dispatch di `Produksi\PermintaanRestockLapak` (`dalam_transit`), pembatalan tiket, dan retur barang ditolak (`retur_selesai`).
  - Terapkan `lockForUpdate()` pada seluruh aksi alokasi, pembatalan, dan proses retur stok ditolak, lengkapi dengan `AuditLog`, serta selaraskan UI & Dark Mode.
- [ ] `VerifikasiLaporan` (`/management/verifikasi-laporan`):
  - Bungkus aksi `approve` dan `reject` `LaporanLapak` dalam `DB::transaction()` + `lockForUpdate()` (idempotency check `status === 'pending'`).
  - Tambahkan pencatatan `AuditLog` untuk persetujuan maupun penolakan setoran shift beserta catatan supervisi, serta tingkatkan UI inspector rekonsiliasi & Dark Mode.
- [ ] `AnalisisPenjualan` (`/management/analisis-penjualan`):
  - Standarisasi filter periode & cabang lapak, akurasi metrik KPI (Omzet, Total Transaksi, Cup Terjual, AOV, Split Payment), Top 5 Menu, Peak Hours, dan visualisasi Chart.js yang reaktif terhadap event Dark Mode (`theme-changed`).
- [ ] `DashboardLabaRugi` (`/management/laba-rugi`):
  - Standarisasi perhitungan akuntansi terpusat (Omzet Selesai - Belanja Bahan Baku - Operasional Lapak `approved` = Net Profit & Margin), modal drill-down rincian yang kompatibel penuh dengan Dark Mode, validasi ekspor PDF (`DomPDF`) & Excel (`Maatwebsite\Excel`), serta integrasi `AuditLog` bila diperlukan.

---

## 6. Checklist Verifikasi Sebelum Menyelesaikan Tugas
Setiap kali selesai mengerjakan komponen di Bee Kopi, pastikan:
1. Jalankan pemeriksaan sintaks `php -l <path-file.php>` tanpa error.
2. Pastikan tidak ada pemotongan/penambahan stok di luar `DB::transaction()` + `lockForUpdate()`.
3. Pastikan aksi mutasi memanggil `$this->catatAudit(...)` di dalam transaksi dengan kata kunci yang dikenali `AuditLogIndex`.
4. Periksa tampilan Blade terhadap aturan Dark Mode (`resources/css/app.css` & `dark:*`) serta pastikan root `<div>` tunggal Livewire terjaga.
5. Jalankan test terkait (`php artisan test` / Pest) bila menyentuh alur bisnis kritikal.
