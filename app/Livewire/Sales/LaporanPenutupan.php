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
use Livewire\Attributes\Locked;
use Livewire\Component;

class LaporanPenutupan extends Component
{
    public $tanggal;
    public $isLocked = false;
    public $isRejected = false;
    public $catatanPenolakan = '';
    public $oldMinumGratisTotalCup = 0;
    public $oldGratisPerProduk = [];
    public $oldStokRusakTotalCup = 0;
    public $oldRusakPerProduk = [];

    // Opname fisik per produk (sisa_fisik_per_produk permanen mengikuti stok sistem lapak)
    #[Locked]
    public $sisa_fisik_per_produk = [];
    public $rusak_per_produk = [];
    public $alasan_stok_rusak = '';

    // Data Omzet Sistem
    public $omzet_tunai = 0;
    public $omzet_qris = 0;
    public $total_cup_sistem = 0;
    public $total_cup_tunai = 0;
    public $total_cup_qris = 0;
    public $rincian_produk = [];
    public $terjual_per_produk = []; // Rekap terjual per produk [produk_id => total_cup]

    // Minum Gratis (Staff & Tamu) - Input jumlah orang dulu -> nama, alasan, minuman per orang (hanya potong stok)
    public $minum_gratis_orang = 0;
    public $minum_gratis_items = []; // [['nama' => '', 'alasan' => '', 'produk_id' => '', 'nama_produk' => '', 'jumlah_cup' => 1]]
    public $minum_gratis_penerima = '';

    // Pengeluaran Operasional Lapak
    public $uang_makan = 20000;
    public $item_pengeluaran = [];
    public $nama_item_input = '';
    public $nominal_item_input = '';

    public function mount()
    {
        $this->tanggal = now()->format('Y-m-d');
        $lapakId = Auth::user()->lapak_id;

        if (!$lapakId) {
            session()->flash('error', 'Akun Anda belum dipetakan ke armada lapak manapun.');
            return;
        }

        $stokLapaks = StokLapak::where('lapak_id', $lapakId)->get();
        foreach ($stokLapaks as $stok) {
            $this->sisa_fisik_per_produk[$stok->produk_id] = $stok->jumlah_stok;
            $this->rusak_per_produk[$stok->produk_id] = 0;
        }

        $this->hitungOmzetSistem();
        $this->cekLaporanTerkirim();
    }

    public function cekLaporanTerkirim()
    {
        $lapakId = Auth::user()->lapak_id;
        $laporan = LaporanLapak::where('lapak_id', $lapakId)
            ->where('tanggal', $this->tanggal)
            ->first();

        if ($laporan) {
            $this->isRejected = $laporan->status === 'rejected';
            $this->isLocked = !$this->isRejected;
            $this->catatanPenolakan = $laporan->catatan_management ?? '';
            $this->uang_makan = $laporan->uang_makan;
            $this->alasan_stok_rusak = $laporan->alasan_stok_rusak;
            $this->minum_gratis_orang = (int) ($laporan->minum_gratis_orang ?? 0);
            $this->minum_gratis_penerima = $laporan->minum_gratis_penerima ?? '';

            if ($laporan->rusak_per_produk) {
                $decodedRusak = json_decode($laporan->rusak_per_produk, true);
                if (is_array($decodedRusak)) {
                    foreach ($decodedRusak as $rPid => $rQty) {
                        $this->rusak_per_produk[(int) $rPid] = max(0, (int) $rQty);
                    }
                    if ($this->isRejected) {
                        $this->oldRusakPerProduk = array_filter(
                            array_map('intval', $decodedRusak),
                            fn($qty) => $qty > 0
                        );
                        $this->oldStokRusakTotalCup = array_sum($this->oldRusakPerProduk);
                    }
                }
            }

            if ($laporan->minum_gratis_items) {
                $decodedGratis = json_decode($laporan->minum_gratis_items, true);
                if (is_array($decodedGratis)) {
                    $this->minum_gratis_items = $decodedGratis;
                    if ($this->isRejected) {
                        $this->oldMinumGratisTotalCup = array_sum(array_map(fn($item) => max(0, (int) ($item['jumlah_cup'] ?? 0)), $decodedGratis));
                        $this->oldGratisPerProduk = [];
                        foreach ($decodedGratis as $oldItem) {
                            $oldPid = (int) ($oldItem['produk_id'] ?? 0);
                            $oldQty = max(0, (int) ($oldItem['jumlah_cup'] ?? 0));
                            if ($oldPid > 0 && $oldQty > 0) {
                                $this->oldGratisPerProduk[$oldPid] = ($this->oldGratisPerProduk[$oldPid] ?? 0) + $oldQty;
                            }
                        }
                    }
                }
            }

            if ($laporan->keterangan_pengeluaran) {
                $decoded = json_decode($laporan->keterangan_pengeluaran, true);
                if (is_array($decoded)) {
                    $this->item_pengeluaran = array_values(array_filter($decoded, function ($item) {
                        return !str_contains($item['nama'] ?? '', 'Jatah Minum Staff');
                    }));
                }
            }
        }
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

    /**
     * Sesuaikan jumlah baris form penerima saat Sales mengubah input jumlah orang.
     */
    public function updatedMinumGratisOrang($value)
    {
        if ($this->isLocked) return;

        $target = max(0, min(50, (int) $value));
        $this->minum_gratis_orang = $target;

        $current = count($this->minum_gratis_items);
        if ($target > $current) {
            for ($i = $current; $i < $target; $i++) {
                $this->minum_gratis_items[] = [
                    'nama'        => '',
                    'alasan'      => '',
                    'produk_id'   => '',
                    'nama_produk' => '',
                    'jumlah_cup'  => 1,
                ];
            }
        } elseif ($target < $current) {
            $this->minum_gratis_items = array_slice($this->minum_gratis_items, 0, $target);
        }

        $this->resetValidation();
    }

    public function hapusBarisMinumGratis($index)
    {
        if ($this->isLocked) return;

        unset($this->minum_gratis_items[$index]);
        $this->minum_gratis_items = array_values($this->minum_gratis_items);
        $this->minum_gratis_orang = count($this->minum_gratis_items);
    }

    public function getMinumGratisTotalCupProperty(): int
    {
        return array_sum(array_map(fn($item) => max(0, (int) ($item['jumlah_cup'] ?? 0)), $this->minum_gratis_items));
    }

    public function tambahPengeluaran()
    {
        if ($this->isLocked) return;

        $this->validate([
            'nama_item_input'    => 'required|string|max:255',
            'nominal_item_input' => 'required|numeric|min:1',
        ], [], [
            'nama_item_input'    => 'Nama pengeluaran',
            'nominal_item_input' => 'Nominal pengeluaran',
        ]);

        $this->item_pengeluaran[] = [
            'nama'    => $this->nama_item_input,
            'nominal' => (float) $this->nominal_item_input,
        ];

        $this->reset(['nama_item_input', 'nominal_item_input']);
    }

    public function hapusPengeluaran($index)
    {
        if ($this->isLocked) return;

        unset($this->item_pengeluaran[$index]);
        $this->item_pengeluaran = array_values($this->item_pengeluaran);
    }

    public function getPengeluaranLainTotalProperty()
    {
        return array_sum(array_column($this->item_pengeluaran, 'nominal'));
    }

    public function getSisaStokFisikTotalProperty()
    {
        if ($this->isLocked) {
            return $this->stokSistemTotal;
        }
        $deltaRusak = $this->stokRusakTotal - $this->oldStokRusakTotalCup;
        $deltaGratis = $this->minumGratisTotalCup - $this->oldMinumGratisTotalCup;
        return max(0, $this->stokSistemTotal - $deltaRusak - $deltaGratis);
    }

    public function getSisaTampilPerProduk(int $produkId, int $stokSistemProduk): int
    {
        if ($this->isLocked) {
            return $stokSistemProduk;
        }
        $deltaRusak = max(0, (int) ($this->rusak_per_produk[$produkId] ?? 0)) - (int) ($this->oldRusakPerProduk[$produkId] ?? 0);
        $newGratis = 0;
        foreach ($this->minum_gratis_items as $item) {
            if ((int) ($item['produk_id'] ?? 0) === $produkId) {
                $newGratis += max(0, (int) ($item['jumlah_cup'] ?? 0));
            }
        }
        $oldGratis = (int) ($this->oldGratisPerProduk[$produkId] ?? 0);

        return max(0, $stokSistemProduk - $deltaRusak - ($newGratis - $oldGratis));
    }

    public function getStokRusakTotalProperty()
    {
        return array_sum(array_map('intval', $this->rusak_per_produk));
    }

    public function getStokSistemTotalProperty()
    {
        $lapakId = Auth::user()->lapak_id;
        return (int) StokLapak::where('lapak_id', $lapakId)->sum('jumlah_stok');
    }

    public function hitungOmzetSistem()
    {
        $lapakId = Auth::user()->lapak_id;

        $transaksiHariIni = Transaksi::where('lapak_id', $lapakId)
            ->whereDate('created_at', $this->tanggal)
            ->where('status', 'selesai')
            ->get();

        $this->omzet_tunai = $transaksiHariIni->where('metode_pembayaran', 'tunai')->sum('total_harga')
            + $transaksiHariIni->where('metode_pembayaran', 'split')->sum('bayar_tunai');

        $this->omzet_qris = $transaksiHariIni->where('metode_pembayaran', 'qris')->sum('total_harga')
            + $transaksiHariIni->where('metode_pembayaran', 'split')->sum('bayar_qris');

        $transaksiIds = $transaksiHariIni->pluck('id');

        $this->total_cup_sistem = TransaksiDetail::whereIn('transaksi_id', $transaksiIds)->sum('jumlah');

        $transaksiTunaiIds = $transaksiHariIni->whereIn('metode_pembayaran', ['tunai', 'split'])->pluck('id');
        $transaksiQrisIds = $transaksiHariIni->whereIn('metode_pembayaran', ['qris', 'split'])->pluck('id');

        $this->total_cup_tunai = TransaksiDetail::whereIn('transaksi_id', $transaksiTunaiIds)->sum('jumlah');
        $this->total_cup_qris = TransaksiDetail::whereIn('transaksi_id', $transaksiQrisIds)->sum('jumlah');

        $details = TransaksiDetail::whereIn('transaksi_id', $transaksiIds)
            ->selectRaw('produk_id, SUM(jumlah) as total_cup')
            ->groupBy('produk_id')
            ->pluck('total_cup', 'produk_id')
            ->toArray();

        $this->terjual_per_produk = $details;

        $this->rincian_produk = TransaksiDetail::with('produk')
            ->whereIn('transaksi_id', $transaksiIds)
            ->selectRaw('produk_id, SUM(jumlah) as total_cup, SUM(subtotal) as total_nominal')
            ->groupBy('produk_id')
            ->get();
    }

    public function getSelisihCupProperty()
    {
        if ($this->isLocked) {
            return 0;
        }
        $stokSistem = $this->stokSistemTotal + $this->oldMinumGratisTotalCup + $this->oldStokRusakTotalCup;
        $sisaFisik = $this->sisaStokFisikTotal;
        $stokRusak = $this->stokRusakTotal;
        $minumGratis = $this->minumGratisTotalCup;

        return $stokSistem - ($sisaFisik + $stokRusak + $minumGratis);
    }

    public function getSetoranBersihProperty()
    {
        $totalPengeluaran = (float) $this->uang_makan + $this->pengeluaranLainTotal;
        $setoran = (float) $this->omzet_tunai - $totalPengeluaran;

        return $setoran > 0 ? $setoran : 0;
    }

    public function kirimLaporan()
    {
        if ($this->isLocked) {
            session()->flash('error', 'Laporan penutupan shift hari ini sudah dikirim dan telah dikunci.');
            return;
        }

        $rules = [
            'rusak_per_produk.*'      => 'required|integer|min:0',
            'minum_gratis_orang'      => 'required|integer|min:0|max:50',
        ];

        $messages = [
            'alasan_stok_rusak.required'             => 'Keterangan / alasan stok rusak wajib diisi jika ada cup rusak.',
            'alasan_stok_rusak.min'                  => 'Keterangan stok rusak minimal 3 karakter.',
            'minum_gratis_items.*.nama.required'       => 'Nama penerima wajib diisi.',
            'minum_gratis_items.*.alasan.required'     => 'Alasan / status penerima wajib diisi.',
            'minum_gratis_items.*.produk_id.required'  => 'Varian minuman wajib dipilih.',
            'minum_gratis_items.*.jumlah_cup.required' => 'Jumlah cup wajib diisi.',
            'minum_gratis_items.*.jumlah_cup.min'      => 'Jumlah cup minimal 1.',
        ];

        $stokRusakTotal = $this->stokRusakTotal;
        if ($stokRusakTotal > 0) {
            $rules['alasan_stok_rusak'] = 'required|string|min:3|max:255';
        }

        if ((int) $this->minum_gratis_orang > 0) {
            $rules['minum_gratis_items']              = 'required|array|size:' . (int) $this->minum_gratis_orang;
            $rules['minum_gratis_items.*.nama']       = 'required|string|min:2|max:100';
            $rules['minum_gratis_items.*.alasan']     = 'required|string|min:2|max:150';
            $rules['minum_gratis_items.*.produk_id']  = 'required|exists:produks,id';
            $rules['minum_gratis_items.*.jumlah_cup'] = 'required|integer|min:1|max:50';
        }

        $this->validate($rules, $messages);

        $lapakId = Auth::user()->lapak_id;
        $this->sisa_fisik_per_produk = StokLapak::where('lapak_id', $lapakId)
            ->pluck('jumlah_stok', 'produk_id')
            ->map(fn($qty) => (int) $qty)
            ->toArray();
        $sisaFisikTotal = $this->sisaStokFisikTotal;
        $stokSistemTotal = $this->stokSistemTotal;
        $selisihCup = $this->selisihCup;

        // Lengkapi nama_produk & agregasi kebutuhan pengurangan stok per produk (minum gratis + rusak)
        $rusakPerProduk = [];
        foreach ($this->rusak_per_produk as $pId => $qtyRusak) {
            $qtyInt = (int) $qtyRusak;
            if ($qtyInt > 0) {
                $rusakPerProduk[(int) $pId] = $qtyInt;
            }
        }

        $allProdukIds = array_unique(array_merge(
            array_filter(array_column($this->minum_gratis_items, 'produk_id')),
            array_keys($rusakPerProduk),
            array_keys($this->oldGratisPerProduk),
            array_keys($this->oldRusakPerProduk)
        ));
        $produkNames = Produk::whereIn('id', $allProdukIds)->pluck('nama_produk', 'id');

        $itemsFinal = [];
        $newGratisPerProduk = [];
        $ringkasanPenerima = [];

        foreach ($this->minum_gratis_items as $item) {
            $pId = (int) $item['produk_id'];
            $qty = (int) $item['jumlah_cup'];
            $namaProduk = $produkNames[$pId] ?? 'Produk';
            $nama = trim($item['nama']);
            $alasan = trim($item['alasan']);

            $itemsFinal[] = [
                'nama'        => $nama,
                'alasan'      => $alasan,
                'produk_id'   => $pId,
                'nama_produk' => $namaProduk,
                'jumlah_cup'  => $qty,
            ];

            $newGratisPerProduk[$pId] = ($newGratisPerProduk[$pId] ?? 0) + $qty;
            $ringkasanPenerima[] = "{$nama} ({$alasan}) - {$namaProduk} ({$qty} cup)";
        }

        $minumGratisTotalCup = array_sum(array_column($itemsFinal, 'jumlah_cup'));
        $jumlahOrang = count($itemsFinal);
        $penerimaText = $jumlahOrang > 0 ? implode('; ', $ringkasanPenerima) : null;

        try {
            DB::transaction(function () use (
                $lapakId,
                $stokRusakTotal,
                $stokSistemTotal,
                $minumGratisTotalCup,
                $jumlahOrang,
                $penerimaText,
                $itemsFinal,
                $rusakPerProduk,
                $newGratisPerProduk,
                $produkNames,
                $selisihCup
            ) {
                $laporanAda = LaporanLapak::where('lapak_id', $lapakId)
                    ->where('tanggal', $this->tanggal)
                    ->lockForUpdate()
                    ->first();

                if ($laporanAda && $laporanAda->status !== 'rejected') {
                    throw new \Exception('Laporan penutupan untuk hari ini sudah pernah dikirim.');
                }

                $isRevision = $laporanAda && $laporanAda->status === 'rejected';
                $oldGratisPerProduk = [];
                $oldRusakPerProduk = [];
                if ($isRevision) {
                    if ($laporanAda->minum_gratis_items) {
                        foreach (json_decode($laporanAda->minum_gratis_items, true) ?: [] as $oldItem) {
                            $oldPid = (int) ($oldItem['produk_id'] ?? 0);
                            $oldQty = (int) ($oldItem['jumlah_cup'] ?? 0);
                            if ($oldPid > 0 && $oldQty > 0) {
                                $oldGratisPerProduk[$oldPid] = ($oldGratisPerProduk[$oldPid] ?? 0) + $oldQty;
                            }
                        }
                    }
                    if ($laporanAda->rusak_per_produk) {
                        foreach (json_decode($laporanAda->rusak_per_produk, true) ?: [] as $rPid => $rQty) {
                            $rQtyInt = max(0, (int) $rQty);
                            if ((int) $rPid > 0 && $rQtyInt > 0) {
                                $oldRusakPerProduk[(int) $rPid] = $rQtyInt;
                            }
                        }
                    }
                }

                // Hitung delta stok per produk agar revisi tidak memotong stok dua kali & mengembalikan selisih jika dikurangi
                $semuaPid = array_unique(array_merge(
                    array_keys($rusakPerProduk),
                    array_keys($oldRusakPerProduk),
                    array_keys($newGratisPerProduk),
                    array_keys($oldGratisPerProduk)
                ));
                sort($semuaPid);

                $netDeltaTotal = 0;
                foreach ($semuaPid as $pId) {
                    $delta = ($newGratisPerProduk[$pId] ?? 0) - ($oldGratisPerProduk[$pId] ?? 0)
                        + ($rusakPerProduk[$pId] ?? 0) - ($oldRusakPerProduk[$pId] ?? 0);
                    $netDeltaTotal += $delta;

                    if ($delta === 0) {
                        continue;
                    }

                    $stokLapak = StokLapak::where('lapak_id', $lapakId)
                        ->where('produk_id', $pId)
                        ->lockForUpdate()
                        ->first();

                    $namaProduk = $produkNames[$pId] ?? "Produk #{$pId}";
                    if ($delta > 0) {
                        if (!$stokLapak || $stokLapak->jumlah_stok < $delta) {
                            $tersedia = $stokLapak ? $stokLapak->jumlah_stok : 0;
                            throw new \Exception("Stok {$namaProduk} di lapak tidak mencukupi untuk pemotongan stok rusak/minum gratis (Dibutuhkan: {$delta} cup, Tersedia: {$tersedia} cup).");
                        }
                        $stokLapak->decrement('jumlah_stok', $delta);
                    } elseif ($stokLapak) {
                        $stokLapak->increment('jumlah_stok', abs($delta));
                    }
                }

                if ($isRevision) {
                    $totalStokAwal = (int) $laporanAda->stok_awal;
                    $stokRusakTotalFinal = $laporanAda->rusak_per_produk !== null
                        ? $stokRusakTotal
                        : ((int) $laporanAda->stok_rusak_cup + $stokRusakTotal);
                    $sisaAkhirShift = max(0, $stokSistemTotal - $netDeltaTotal);
                    $totalTerjualFisik = max(0, $totalStokAwal - $sisaAkhirShift - $stokRusakTotalFinal - $minumGratisTotalCup);

                    $laporanAda->update([
                        'user_id'                => Auth::id(),
                        'sisa_stok_fisik'        => $sisaAkhirShift,
                        'total_terjual_sistem'   => $this->total_cup_sistem,
                        'total_terjual_fisik'    => $totalTerjualFisik,
                        'stok_rusak_cup'         => $stokRusakTotalFinal,
                        'rusak_per_produk'       => json_encode($rusakPerProduk),
                        'alasan_stok_rusak'      => $this->alasan_stok_rusak,
                        'omzet_tunai'            => $this->omzet_tunai,
                        'omzet_qris'             => $this->omzet_qris,
                        'uang_makan'             => $this->uang_makan,
                        'jatah_minum_cup'        => $minumGratisTotalCup,
                        'minum_gratis_orang'     => $jumlahOrang,
                        'minum_gratis_penerima'  => $penerimaText,
                        'minum_gratis_items'     => json_encode($itemsFinal),
                        'pengeluaran_lain'       => $this->pengeluaranLainTotal,
                        'keterangan_pengeluaran' => json_encode($this->item_pengeluaran),
                        'setoran_bersih'         => $this->setoranBersih,
                        'status'                 => 'pending',
                        'catatan_management'     => null,
                    ]);
                } else {
                    $totalStokAwal = $stokSistemTotal + $this->total_cup_sistem;
                    $sisaAkhirShift = max(0, $stokSistemTotal - $stokRusakTotal - $minumGratisTotalCup);
                    $totalTerjualFisik = max(0, $totalStokAwal - $sisaAkhirShift - $stokRusakTotal - $minumGratisTotalCup);

                    LaporanLapak::create([
                        'lapak_id'               => $lapakId,
                        'user_id'                => Auth::id(),
                        'tanggal'                => $this->tanggal,
                        'stok_awal'              => $totalStokAwal,
                        'sisa_stok_fisik'        => $sisaAkhirShift,
                        'total_terjual_sistem'   => $this->total_cup_sistem,
                        'total_terjual_fisik'    => $totalTerjualFisik,
                        'stok_rusak_cup'         => $stokRusakTotal,
                        'rusak_per_produk'       => json_encode($rusakPerProduk),
                        'alasan_stok_rusak'      => $this->alasan_stok_rusak,
                        'omzet_tunai'            => $this->omzet_tunai,
                        'omzet_qris'             => $this->omzet_qris,
                        'uang_makan'             => $this->uang_makan,
                        'jatah_minum_cup'        => $minumGratisTotalCup,
                        'minum_gratis_orang'     => $jumlahOrang,
                        'minum_gratis_penerima'  => $penerimaText,
                        'minum_gratis_items'     => json_encode($itemsFinal),
                        'pengeluaran_lain'       => $this->pengeluaranLainTotal,
                        'keterangan_pengeluaran' => json_encode($this->item_pengeluaran),
                        'setoran_bersih'         => $this->setoranBersih,
                        'status'                 => 'pending',
                    ]);
                }

                $namaLapak = Lapak::find($lapakId)->nama_lapak ?? "Lapak #{$lapakId}";
                $infoGratis = $minumGratisTotalCup > 0
                    ? " | Minum Gratis: {$minumGratisTotalCup} cup ({$jumlahOrang} orang: {$penerimaText})"
                    : '';
                $infoRusak = $stokRusakTotal > 0
                    ? " | rusak {$stokRusakTotal} cup ({$this->alasan_stok_rusak})"
                    : '';
                $infoAnomali = ($selisihCup !== 0 ? " | selisih {$selisihCup} cup" : '') . $infoRusak;

                $this->catatAudit(
                    $isRevision ? 'Revisi Laporan Penutupan Shift Lapak' : 'Laporan Penutupan Shift Lapak',
                    "{$namaLapak} tanggal {$this->tanggal} - Setoran Bersih Rp "
                    . number_format($this->setoranBersih, 0, ',', '.')
                    . $infoGratis
                    . $infoAnomali
                );
            });

            $this->minum_gratis_items = $itemsFinal;
            $this->minum_gratis_penerima = $penerimaText ?? '';
            $this->oldMinumGratisTotalCup = 0;
            $this->oldGratisPerProduk = [];
            $this->oldStokRusakTotalCup = 0;
            $this->oldRusakPerProduk = [];
            $this->isRejected = false;
            $this->catatanPenolakan = '';
            $this->isLocked = true;
            session()->flash('message', 'Laporan penutupan berhasil dikirim ke Management dan stok telah disesuaikan!');
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'sudah pernah dikirim')) {
                $this->isLocked = true;
            }
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $lapakId = Auth::user()->lapak_id;
        $stokLapaks = StokLapak::with('produk')->where('lapak_id', $lapakId)->get();

        return view('livewire.sales.laporan-penutupan', [
            'stokLapaks' => $stokLapaks,
        ])->layout('layouts.app');
    }
}
