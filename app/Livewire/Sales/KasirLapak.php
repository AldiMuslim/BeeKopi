<?php

namespace App\Livewire\Sales;

use App\Models\AuditLog;
use App\Models\Lapak;
use App\Models\LaporanLapak;
use App\Models\Produk;
use App\Models\StokLapak;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class KasirLapak extends Component
{
    public $cart = [];
    public $metode_pembayaran = 'tunai';
    public $bayar_tunai = null;
    public $bayar_qris = null;
    public $search = '';
    public $kategoriFilter = '';

    public function mount()
    {
        if (!Auth::user()->lapak_id) {
            session()->flash('error', 'Akun Anda belum dipetakan ke armada lapak manapun.');
        }
    }

    public function updatedMetodePembayaran($value)
    {
        if ($value !== 'split') {
            $this->bayar_tunai = null;
            $this->bayar_qris = null;
        }
    }

    /**
     * Menentukan tanggal shift transaksi.
     * Jika Laporan Penutupan hari ini sudah terkirim (LOCKED),
     * maka transaksi otomatis dialihkan ke tanggal BESOK.
     */
    private function getTanggalShiftAktif()
    {
        $lapakId = Auth::user()->lapak_id;
        $hariIni = now()->toDateString();

        $laporanHariIniTerkirim = LaporanLapak::where('lapak_id', $lapakId)
            ->where('tanggal', $hariIni)
            ->exists();

        if ($laporanHariIniTerkirim) {
            return [
                'tanggal' => now()->addDay()->toDateString(),
                'created_at' => now()->addDay()->startOfDay()->addHours(6),
                'is_pending_next_shift' => true,
            ];
        }

        return [
            'tanggal' => $hariIni,
            'created_at' => now(),
            'is_pending_next_shift' => false,
        ];
    }

    public function tambahKeKeranjang($produkId)
    {
        $lapakId = Auth::user()->lapak_id;
        $stokLapak = StokLapak::where('lapak_id', $lapakId)
            ->where('produk_id', $produkId)
            ->first();

        if (!$stokLapak || $stokLapak->jumlah_stok <= 0) {
            session()->flash('error', 'Stok produk ini di lapak Anda telah habis!');
            return;
        }

        $jumlahDiKeranjang = $this->cart[$produkId]['jumlah'] ?? 0;

        if ($jumlahDiKeranjang + 1 > $stokLapak->jumlah_stok) {
            session()->flash('error', 'Jumlah melebihi sisa stok yang tersedia!');
            return;
        }

        $produk = Produk::find($produkId);

        if (isset($this->cart[$produkId])) {
            $this->cart[$produkId]['jumlah']++;
            $this->cart[$produkId]['subtotal'] = $this->cart[$produkId]['jumlah'] * $produk->harga_jual;
        } else {
            $this->cart[$produkId] = [
                'produk_id' => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'harga_jual' => $produk->harga_jual,
                'jumlah' => 1,
                'subtotal' => $produk->harga_jual,
            ];
        }
    }

    public function kurangiDariKeranjang($produkId)
    {
        if (isset($this->cart[$produkId])) {
            $this->cart[$produkId]['jumlah']--;
            if ($this->cart[$produkId]['jumlah'] <= 0) {
                unset($this->cart[$produkId]);
            } else {
                $this->cart[$produkId]['subtotal'] = $this->cart[$produkId]['jumlah'] * $this->cart[$produkId]['harga_jual'];
            }
        }
    }

    public function getTotalProsesProperty()
    {
        return collect($this->cart)->sum('subtotal');
    }

    private function catatAudit(string $judul, ?string $rincian = null): void
    {
        $hasKeterangan = Schema::hasColumn('audit_logs', 'keterangan');

        $data = [
            'user_id'   => Auth::id(),
            'aktivitas' => ($rincian && !$hasKeterangan) ? "{$judul}: {$rincian}" : $judul,
        ];

        if ($rincian && $hasKeterangan) {
            $data['keterangan'] = $rincian;
        }

        AuditLog::create($data);
    }

    public function prosesTransaksi($cartItemsInput = null, $metodeInput = null, $bayarTunaiInput = null, $bayarQrisInput = null)
    {
        $rawCart = is_array($cartItemsInput) ? $cartItemsInput : $this->cart;
        $metode = $metodeInput ?? $this->metode_pembayaran;

        if (empty($rawCart)) {
            session()->flash('error', 'Keranjang belanja masih kosong.');
            return;
        }

        $lapakId = Auth::user()->lapak_id;

        // Normalisasi & hitung ulang harga/subtotal di server (jangan percaya harga dari client)
        $qtyPerProduk = [];
        foreach ($rawCart as $item) {
            $pId = (int) ($item['produk_id'] ?? 0);
            $qty = (int) ($item['jumlah'] ?? 0);
            if ($pId > 0 && $qty > 0) {
                $qtyPerProduk[$pId] = ($qtyPerProduk[$pId] ?? 0) + $qty;
            }
        }

        if (empty($qtyPerProduk)) {
            session()->flash('error', 'Keranjang belanja masih kosong.');
            return;
        }

        ksort($qtyPerProduk);
        $produks = Produk::whereIn('id', array_keys($qtyPerProduk))
            ->where('status', 'aktif')
            ->get()
            ->keyBy('id');

        $cartItems = [];
        $totalHarga = 0;
        foreach ($qtyPerProduk as $pId => $qty) {
            $produk = $produks->get($pId);
            if (!$produk) {
                session()->flash('error', 'Produk tidak ditemukan atau sudah nonaktif.');
                return;
            }
            $subtotal = $qty * (int) $produk->harga_jual;
            $cartItems[$pId] = [
                'produk_id'   => $pId,
                'nama_produk' => $produk->nama_produk,
                'harga_jual'  => (int) $produk->harga_jual,
                'jumlah'      => $qty,
                'subtotal'    => $subtotal,
            ];
            $totalHarga += $subtotal;
        }

        $bayarTunai = 0;
        $bayarQris = 0;

        if ($metode === 'split') {
            $bayarTunai = (int) ($bayarTunaiInput ?? $this->bayar_tunai);
            $bayarQris = (int) ($bayarQrisInput ?? $this->bayar_qris);

            if (($bayarTunai + $bayarQris) !== (int) $totalHarga) {
                session()->flash('error', 'Jumlah Nominal Tunai + QRIS harus sama persis dengan Total Transaksi (Rp ' . number_format($totalHarga, 0, ',', '.') . ').');
                return;
            }
        } elseif ($metode === 'tunai') {
            $bayarTunai = $totalHarga;
            $bayarQris = 0;
        } elseif ($metode === 'qris') {
            $bayarTunai = 0;
            $bayarQris = $totalHarga;
        } else {
            session()->flash('error', 'Metode pembayaran tidak valid.');
            return;
        }

        $shiftInfo = $this->getTanggalShiftAktif();

        try {
            DB::transaction(function () use ($lapakId, $totalHarga, $metode, $bayarTunai, $bayarQris, $shiftInfo, $cartItems) {
                $lockedStoks = [];
                $totalCup = 0;

                foreach ($cartItems as $item) {
                    $stok = StokLapak::where('lapak_id', $lapakId)
                        ->where('produk_id', $item['produk_id'])
                        ->lockForUpdate()
                        ->first();

                    if (!$stok || $stok->jumlah_stok < $item['jumlah']) {
                        throw new \Exception("Stok untuk {$item['nama_produk']} tidak mencukupi.");
                    }

                    $lockedStoks[$item['produk_id']] = $stok;
                    $totalCup += (int) $item['jumlah'];
                }

                $nomorTransaksi = 'TRX-' . time() . '-' . rand(100, 999);
                $transaksi = Transaksi::create([
                    'nomor_transaksi'   => $nomorTransaksi,
                    'lapak_id'          => $lapakId,
                    'user_id'           => Auth::id(),
                    'total_harga'       => $totalHarga,
                    'metode_pembayaran' => $metode,
                    'bayar_tunai'       => $bayarTunai,
                    'bayar_qris'        => $bayarQris,
                    'status'            => 'selesai',
                    'created_at'        => $shiftInfo['created_at'],
                    'updated_at'        => $shiftInfo['created_at'],
                ]);

                foreach ($cartItems as $item) {
                    TransaksiDetail::create([
                        'transaksi_id' => $transaksi->id,
                        'produk_id'    => $item['produk_id'],
                        'jumlah'       => $item['jumlah'],
                        'harga_satuan' => $item['harga_jual'],
                        'subtotal'     => $item['subtotal'],
                        'created_at'   => $shiftInfo['created_at'],
                    ]);

                    $lockedStoks[$item['produk_id']]->decrement('jumlah_stok', $item['jumlah']);
                }

                $namaLapak = Lapak::find($lapakId)->nama_lapak ?? "Lapak #{$lapakId}";
                $this->catatAudit(
                    'Transaksi Kasir POS Lapak',
                    "{$namaLapak} - #{$nomorTransaksi} ({$totalCup} cup, " . strtoupper($metode) . ", Total: Rp " . number_format($totalHarga, 0, ',', '.') . ")"
                );
            });

            $this->cart = [];
            $this->bayar_tunai = null;
            $this->bayar_qris = null;
            $this->metode_pembayaran = 'tunai';

            $freshStoks = $this->getStokMenuPayload($lapakId);
            $this->dispatch('pos-transaksi-berhasil', stoks: $freshStoks);

            if ($shiftInfo['is_pending_next_shift']) {
                session()->flash('message', 'Transaksi berhasil! Karena laporan shift hari ini sudah dikirim, penjualan ini otomatis masuk ke Shift Besok (' . \Carbon\Carbon::parse($shiftInfo['tanggal'])->format('d M Y') . ').');
            } else {
                session()->flash('message', 'Transaksi berhasil dicatat dan stok terpotong!');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }

    private function getStokMenuPayload($lapakId): array
    {
        return StokLapak::with('produk')
            ->where('lapak_id', $lapakId)
            ->whereHas('produk', fn($q) => $q->where('status', 'aktif'))
            ->get()
            ->map(fn($stok) => [
                'produk_id'    => (int) $stok->produk_id,
                'nama_produk'  => $stok->produk->nama_produk ?? 'Produk',
                'kategori'     => $stok->produk->kategori ?? '',
                'gambar'       => !empty($stok->produk?->gambar) ? asset('storage/' . $stok->produk->gambar) : null,
                'harga_jual'   => (int) ($stok->produk->harga_jual ?? 0),
                'jumlah_stok'  => (int) $stok->jumlah_stok,
                'stok_minimum' => (int) $stok->stok_minimum,
            ])
            ->values()
            ->all();
    }

    public function render()
    {
        $lapakId = Auth::user()->lapak_id;

        $todayStart = now()->startOfDay()->toDateTimeString();
        $d7Start    = now()->subDays(7)->startOfDay()->toDateTimeString();
        $d15Start   = now()->subDays(15)->startOfDay()->toDateTimeString();
        $d30Start   = now()->subDays(30)->startOfDay()->toDateTimeString();

        $cupStats = TransaksiDetail::query()
            ->join('transaksis', 'transaksi_details.transaksi_id', '=', 'transaksis.id')
            ->where('transaksis.lapak_id', $lapakId)
            ->where('transaksis.status', 'selesai')
            ->where('transaksis.created_at', '>=', $d30Start)
            ->selectRaw('
                COALESCE(SUM(CASE WHEN transaksis.created_at >= ? THEN transaksi_details.jumlah ELSE 0 END), 0) as cup_hari_ini,
                COALESCE(SUM(CASE WHEN transaksis.created_at >= ? THEN transaksi_details.jumlah ELSE 0 END), 0) as cup_7_hari,
                COALESCE(SUM(CASE WHEN transaksis.created_at >= ? THEN transaksi_details.jumlah ELSE 0 END), 0) as cup_15_hari,
                COALESCE(SUM(transaksi_details.jumlah), 0) as cup_30_hari
            ', [$todayStart, $d7Start, $d15Start])
            ->first();

        $stokMenu = $this->getStokMenuPayload($lapakId);

        $riwayatTransaksi = Transaksi::with(['details.produk', 'user'])
            ->where('lapak_id', $lapakId)
            ->whereDate('created_at', now()->today())
            ->latest()
            ->take(10)
            ->get();

        return view('livewire.sales.kasir-lapak', [
            'cupHariIni' => (int) ($cupStats->cup_hari_ini ?? 0),
            'cup7Hari'   => (int) ($cupStats->cup_7_hari ?? 0),
            'cup15Hari'  => (int) ($cupStats->cup_15_hari ?? 0),
            'cup30Hari'  => (int) ($cupStats->cup_30_hari ?? 0),
            'stokMenu'   => $stokMenu,
            'riwayatTransaksi' => $riwayatTransaksi,
        ])->layout('layouts.app');
    }
}
