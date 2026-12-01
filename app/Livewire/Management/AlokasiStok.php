<?php

namespace App\Livewire\Management;

use App\Models\AuditLog;
use App\Models\DistribusiStok;
use App\Models\DistribusiStokDetail;
use App\Models\Lapak;
use App\Models\Produk;
use App\Models\StokLapak;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;

class AlokasiStok extends Component
{
    use WithPagination;

    // Form Properties
    public $lapak_id = '';
    public $catatan = '';
    public $search_produk = '';
    public $jumlah_cup = []; // Array [produk_id => jumlah_cup]

    // Table Filter Properties
    public $filter_status = '';
    public $filter_lapak = '';
    public $search_distribusi = '';

    // Modal State
    public $selectedDistribusi = null;

    public function mount()
    {
        $this->initJumlahCup();
    }

    public function initJumlahCup()
    {
        $produks = Produk::where('status', 'aktif')->get();
        foreach ($produks as $p) {
            if (!isset($this->jumlah_cup[$p->id])) {
                $this->jumlah_cup[$p->id] = null;
            }
        }
    }

    public function getTotalCupDikirimProperty()
    {
        return array_sum(array_map(function ($val) {
            return is_numeric($val) && (int)$val > 0 ? (int)$val : 0;
        }, $this->jumlah_cup));
    }

    public function filterStatusTab($status)
    {
        $this->filter_status = $status;
        $this->resetPage();
    }

    public function resetFilterTable()
    {
        $this->reset(['filter_status', 'filter_lapak', 'search_distribusi']);
        $this->resetPage();
    }

    public function bukaDetail($id)
    {
        $this->selectedDistribusi = DistribusiStok::with(['lapak', 'pengirim', 'penerima', 'details.produk'])
            ->find($id);
    }

    public function tutupDetail()
    {
        $this->selectedDistribusi = null;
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

    public function kirimStok()
    {
        $this->validate([
            'lapak_id' => 'required|exists:lapaks,id',
        ], [], [
            'lapak_id' => 'Lapak Tujuan',
        ]);

        $itemsDikirim = array_filter($this->jumlah_cup, function ($qty) {
            return is_numeric($qty) && (int)$qty > 0;
        });

        if (empty($itemsDikirim)) {
            session()->flash('error', 'Masukkan minimal 1 jumlah cup produk yang akan dikirim!');
            return;
        }

        try {
            DB::transaction(function () use ($itemsDikirim) {
                $totalCup = 0;
                ksort($itemsDikirim);

                foreach ($itemsDikirim as $produkId => $qty) {
                    $produk = Produk::where('id', $produkId)->lockForUpdate()->firstOrFail();
                    if ($produk->stok_pusat < (int) $qty) {
                        throw new \Exception("Stok Gudang Pusat untuk {$produk->nama_produk} tidak mencukupi! (Sisa Stok: {$produk->stok_pusat} cup)");
                    }
                    $totalCup += (int) $qty;
                }

                $kodeDistribusi = 'DST-' . now()->format('YmdHis') . '-' . rand(100, 999);
                $distribusi = DistribusiStok::create([
                    'kode_distribusi' => $kodeDistribusi,
                    'lapak_id'        => $this->lapak_id,
                    'user_id'         => Auth::id(),
                    'tanggal'         => now()->toDateString(),
                    'catatan'         => $this->catatan,
                    'status'          => 'pending',
                ]);

                foreach ($itemsDikirim as $produkId => $qty) {
                    DistribusiStokDetail::create([
                        'distribusi_stok_id' => $distribusi->id,
                        'produk_id'          => $produkId,
                        'jumlah_cup'         => (int) $qty,
                    ]);
                }

                $namaLapak = Lapak::find($this->lapak_id)->nama_lapak ?? "Lapak #{$this->lapak_id}";
                $this->catatAudit(
                    'Alokasi Pengiriman Stok',
                    "Menerbitkan tiket #{$kodeDistribusi} ({$totalCup} cup) untuk {$namaLapak} (Menunggu dispatch Gudang)"
                );
            });

            session()->flash('message', 'Tiket alokasi pengiriman stok berhasil diterbitkan! Menunggu konfirmasi dispatch dari Gudang Produksi.');
            $this->reset(['lapak_id', 'catatan', 'search_produk']);
            $this->initJumlahCup();
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function batalkanPengiriman($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $distribusi = DistribusiStok::with('lapak')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($distribusi->status !== 'pending') {
                    throw new \Exception("Tiket #{$distribusi->kode_distribusi} sudah diproses gudang dan tidak dapat dibatalkan.");
                }

                $kode = $distribusi->kode_distribusi;
                $namaLapak = $distribusi->lapak->nama_lapak ?? "Lapak #{$distribusi->lapak_id}";
                $distribusi->delete();

                $this->catatAudit(
                    'Batal Alokasi Pengiriman Stok',
                    "Membatalkan tiket pengiriman #{$kode} untuk {$namaLapak}"
                );
            });

            if ($this->selectedDistribusi && $this->selectedDistribusi->id == $id) {
                $this->tutupDetail();
            }

            session()->flash('message', 'Tiket alokasi pengiriman stok berhasil dibatalkan.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal membatalkan pengiriman: ' . $e->getMessage());
        }
    }

    public function prosesReturStokDitolak($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $distribusi = DistribusiStok::with('lapak')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($distribusi->status !== 'ditolak') {
                    throw new \Exception('Hanya pengiriman berstatus ditolak yang dapat dikonfirmasi retunrnya.');
                }

                if (str_contains((string) $distribusi->catatan, '[Retur Diterima Gudang]')) {
                    throw new \Exception('Retur pengiriman ini sudah dikonfirmasi sebelumnya.');
                }

                $catatanBaru = trim(($distribusi->catatan ? $distribusi->catatan . ' ' : '') . '[Retur Diterima Gudang]');
                $distribusi->update([
                    'catatan' => $catatanBaru,
                ]);

                $namaLapak = $distribusi->lapak->nama_lapak ?? "Lapak #{$distribusi->lapak_id}";
                $this->catatAudit(
                    'Konfirmasi Retur Distribusi Ditolak',
                    "Mengonfirmasi penerimaan retur tiket #{$distribusi->kode_distribusi} dari {$namaLapak}"
                );
            });

            if ($this->selectedDistribusi && $this->selectedDistribusi->id == $id) {
                $this->bukaDetail($id);
            }

            session()->flash('message', 'Catatan retur pengiriman ditolak berhasil dikonfirmasi (stok pusat sudah otomatis dikembalikan saat penolakan Sales).');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memproses retur stok: ' . $e->getMessage());
        }
    }

    public function render()
    {
        // Live Filter Produk Form (Grouped Closure Search)
        $produks = Produk::where('status', 'aktif')
            ->when($this->search_produk, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('nama_produk', 'like', '%' . $this->search_produk . '%')
                        ->orWhere('kategori', 'like', '%' . $this->search_produk . '%');
                });
            })
            ->get();

        // Sisa stok di lapak tujuan yang sedang dipilih
        $stokLapakMap = $this->lapak_id
            ? StokLapak::where('lapak_id', $this->lapak_id)->pluck('jumlah_stok', 'produk_id')->toArray()
            : [];

        // Counter Badges Status
        $countTransit  = DistribusiStok::whereIn('status', ['pending', 'dalam_transit'])->count();
        $countDiterima = DistribusiStok::where('status', 'diterima')->count();
        $countDitolak  = DistribusiStok::where('status', 'ditolak')->count();

        // Query Histori Pengiriman
        $distribusis = DistribusiStok::with(['lapak', 'pengirim', 'penerima', 'details.produk'])
            ->when($this->filter_status, function ($q) {
                if ($this->filter_status === 'pending') {
                    $q->whereIn('status', ['pending', 'dalam_transit']);
                } else {
                    $q->where('status', $this->filter_status);
                }
            })
            ->when($this->filter_lapak, fn($q) => $q->where('lapak_id', $this->filter_lapak))
            ->when($this->search_distribusi, fn($q) => $q->where('kode_distribusi', 'like', '%' . $this->search_distribusi . '%'))
            ->latest()
            ->paginate(10);

        return view('livewire.management.alokasi-stok', [
            'lapaks'        => Lapak::all(),
            'produks'       => $produks,
            'stokLapakMap'  => $stokLapakMap,
            'distribusis'   => $distribusis,
            'countTransit'  => $countTransit,
            'countDiterima' => $countDiterima,
            'countDitolak'  => $countDitolak,
        ])->layout('layouts.app');
    }
}
