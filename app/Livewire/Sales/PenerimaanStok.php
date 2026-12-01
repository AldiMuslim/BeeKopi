<?php

namespace App\Livewire\Sales;

use App\Models\AuditLog;
use App\Models\DistribusiStok;
use App\Models\Lapak;
use App\Models\Produk;
use App\Models\StokLapak;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;

class PenerimaanStok extends Component
{
    use WithPagination;

    public $catatan_penerimaan = [];
    public $catatan_penolakan = [];

    protected $paginationTheme = 'tailwind';

    public function mount()
    {
        if (!Auth::user()->lapak_id) {
            session()->flash('error', 'Akun Anda belum dipetakan ke armada lapak manapun.');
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

    public function terimaStok($id)
    {
        $lapakId = Auth::user()->lapak_id;

        try {
            DB::transaction(function () use ($id, $lapakId) {
                $distribusi = DistribusiStok::with('details')
                    ->where('id', $id)
                    ->where('lapak_id', $lapakId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($distribusi->status !== 'dalam_transit') {
                    throw new \Exception("Pengiriman #{$distribusi->kode_distribusi} belum berstatus Dalam Transit atau sudah diproses.");
                }

                $totalCup = 0;
                $details = $distribusi->details->sortBy('produk_id');

                foreach ($details as $detail) {
                    $qty = (int) ($detail->jumlah_cup ?? ($detail->jumlah ?? 0));
                    $totalCup += $qty;

                    $stokLapak = StokLapak::where('lapak_id', $lapakId)
                        ->where('produk_id', $detail->produk_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$stokLapak) {
                        $stokLapak = StokLapak::create([
                            'lapak_id'     => $lapakId,
                            'produk_id'    => $detail->produk_id,
                            'jumlah_stok'  => 0,
                            'stok_minimum' => 5,
                        ]);
                    }

                    $stokLapak->increment('jumlah_stok', $qty);
                }

                $distribusi->update([
                    'status'             => 'diterima',
                    'penerima_id'        => Auth::id(),
                    'catatan_penerimaan' => $this->catatan_penerimaan[$id] ?? null,
                ]);

                $namaLapak = Lapak::find($lapakId)->nama_lapak ?? "Lapak #{$lapakId}";
                $this->catatAudit(
                    'Penerimaan Distribusi Stok',
                    "{$namaLapak} menerima #{$distribusi->kode_distribusi} ({$totalCup} cup) dari Gudang Pusat"
                );
            });

            unset($this->catatan_penerimaan[$id], $this->catatan_penolakan[$id]);
            session()->flash('message', 'Pengiriman stok berhasil diterima dan ditambahkan ke stok lapak!');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memproses penerimaan stok: ' . $e->getMessage());
        }
    }

    public function tolakStok($id)
    {
        $lapakId = Auth::user()->lapak_id;

        $alasan = trim($this->catatan_penolakan[$id] ?? '');
        if (empty($alasan)) {
            session()->flash('error', 'Harap isi alasan penolakan terlebih dahulu sebelum menolak kiriman stok.');
            return;
        }

        try {
            DB::transaction(function () use ($id, $lapakId, $alasan) {
                $distribusi = DistribusiStok::with('details')
                    ->where('id', $id)
                    ->where('lapak_id', $lapakId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($distribusi->status !== 'dalam_transit') {
                    throw new \Exception("Pengiriman #{$distribusi->kode_distribusi} belum berstatus Dalam Transit atau sudah diproses.");
                }

                $totalCup = 0;
                $details = $distribusi->details->sortBy('produk_id');

                foreach ($details as $detail) {
                    $qty = (int) ($detail->jumlah_cup ?? ($detail->jumlah ?? 0));
                    $totalCup += $qty;

                    $produk = Produk::where('id', $detail->produk_id)->lockForUpdate()->first();
                    if ($produk) {
                        $produk->increment('stok_pusat', $qty);
                    }
                }

                $distribusi->update([
                    'status'            => 'ditolak',
                    'penerima_id'       => Auth::id(),
                    'catatan_penolakan' => $alasan,
                ]);

                $namaLapak = Lapak::find($lapakId)->nama_lapak ?? "Lapak #{$lapakId}";
                $this->catatAudit(
                    'Tolak Distribusi Stok Lapak',
                    "{$namaLapak} menolak #{$distribusi->kode_distribusi} ({$totalCup} cup) - Alasan: {$alasan}"
                );
            });

            unset($this->catatan_penerimaan[$id], $this->catatan_penolakan[$id]);
            session()->flash('message', 'Pengiriman stok ditolak dan stok dikembalikan ke Gudang Pusat.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menolak pengiriman stok: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $lapakId = Auth::user()->lapak_id;

        $pengirimanPending = DistribusiStok::with(['pengirim', 'details.produk'])
            ->where('lapak_id', $lapakId)
            ->where('status', 'dalam_transit')
            ->latest()
            ->get();

        $riwayatPenerimaan = DistribusiStok::with(['pengirim', 'penerima', 'details.produk'])
            ->where('lapak_id', $lapakId)
            ->whereIn('status', ['diterima', 'ditolak'])
            ->latest()
            ->paginate(10);

        return view('livewire.sales.penerimaan-stok', [
            'pengirimanPending' => $pengirimanPending,
            'riwayatPenerimaan' => $riwayatPenerimaan,
        ])->layout('layouts.app');
    }
}
