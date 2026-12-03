<?php

namespace App\Livewire\Management;

use App\Models\AuditLog;
use App\Models\Lapak;
use App\Models\LaporanLapak;
use App\Models\StokLapak;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;

class VerifikasiLaporan extends Component
{
    use WithPagination;

    public $filterStatus = 'pending'; // 'pending', 'approved', 'rejected'
    public $filterLapak = '';
    public $tanggal_mulai = '';
    public $tanggal_selesai = '';

    public $selectedLaporan = null;
    public $showModalDetail = false;
    public $catatan_management = '';
    public $stokLapakSaatIni = 0;

    protected $paginationTheme = 'tailwind';

    public function filterTab($status)
    {
        $this->filterStatus = $status;
        $this->resetPage();
    }

    public function resetFilter()
    {
        $this->reset(['filterLapak', 'tanggal_mulai', 'tanggal_selesai']);
        $this->resetPage();
    }

    public function lihatDetail($id)
    {
        $this->selectedLaporan = LaporanLapak::with(['lapak', 'user'])->findOrFail($id);
        $this->catatan_management = $this->selectedLaporan->catatan_management ?? '';
        $this->stokLapakSaatIni = (int) StokLapak::where('lapak_id', $this->selectedLaporan->lapak_id)->sum('jumlah_stok');
        $this->showModalDetail = true;
    }

    public function closeModal()
    {
        $this->showModalDetail = false;
        $this->reset(['selectedLaporan', 'catatan_management', 'stokLapakSaatIni']);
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

    public function approve($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $laporan = LaporanLapak::with('lapak')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($laporan->status !== 'pending') {
                    throw new \Exception('Laporan ini sudah diverifikasi sebelumnya.');
                }

                $catatan = $this->catatan_management ?: 'Laporan verified & setoran disetujui.';
                $laporan->update([
                    'status'             => 'approved',
                    'catatan_management' => $catatan,
                ]);

                $namaLapak = $laporan->lapak->nama_lapak ?? "Lapak #{$laporan->lapak_id}";
                $this->catatAudit(
                    'Verifikasi Laporan Shift Disetujui',
                    "Menyetujui laporan {$namaLapak} tanggal {$laporan->tanggal} (Setoran: Rp " . number_format((float) $laporan->setoran_bersih, 0, ',', '.') . ")"
                );
            });

            session()->flash('message', 'Laporan penutupan shift berhasil disetujui!');
            $this->closeModal();
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function reject($id)
    {
        $this->validate([
            'catatan_management' => 'required|string|min:5',
        ], [
            'catatan_management.required' => 'Wajib mengisi alasan penolakan laporan.',
            'catatan_management.min'      => 'Alasan penolakan minimal 5 karakter.',
        ]);

        try {
            DB::transaction(function () use ($id) {
                $laporan = LaporanLapak::with('lapak')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($laporan->status !== 'pending') {
                    throw new \Exception('Laporan ini sudah diverifikasi sebelumnya.');
                }

                $laporan->update([
                    'status'             => 'rejected',
                    'catatan_management' => $this->catatan_management,
                ]);

                $namaLapak = $laporan->lapak->nama_lapak ?? "Lapak #{$laporan->lapak_id}";
                $this->catatAudit(
                    'Tolak Laporan Shift Lapak',
                    "Menolak laporan {$namaLapak} tanggal {$laporan->tanggal} - Alasan: {$this->catatan_management}"
                );
            });

            session()->flash('message', 'Laporan penutupan shift telah ditolak.');
            $this->closeModal();
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        // Base Query untuk Rekap Tab Counter
        $baseQuery = LaporanLapak::query()
            ->when($this->filterLapak, fn($q) => $q->where('lapak_id', $this->filterLapak))
            ->when($this->tanggal_mulai && $this->tanggal_selesai, function ($q) {
                $q->whereBetween('tanggal', [$this->tanggal_mulai, $this->tanggal_selesai]);
            });

        // Badge Counter Real-Time
        $countPending  = (clone $baseQuery)->where('status', 'pending')->count();
        $countApproved = (clone $baseQuery)->where('status', 'approved')->count();
        $countRejected = (clone $baseQuery)->where('status', 'rejected')->count();

        // Data Laporan Terfilter dengan Paginasi
        $laporans = (clone $baseQuery)
            ->with(['lapak', 'user'])
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->latest('tanggal')
            ->paginate(10);

        return view('livewire.management.verifikasi-laporan', [
            'laporans'      => $laporans,
            'lapaks'        => Lapak::all(),
            'countPending'  => $countPending,
            'countApproved' => $countApproved,
            'countRejected' => $countRejected,
        ])->layout('layouts.app');
    }
}
