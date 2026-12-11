<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\BahanBaku;
use App\Models\DistribusiStokDetail;
use App\Models\Produk;
use App\Models\Resep;
use App\Models\StokLapak;
use App\Models\TransaksiDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class KelolaProduk extends Component
{
    use WithFileUploads;
    // Filter & Search State
    public $search = '';
    public $filterKategori = '';
    public $filterStatus = '';

    // Modal Visibility State
    public $showModalProduk = false;
    public $showModalResep = false;

    // Form Produk State
    public $produk_id = null;
    public $nama_produk = '';
    public $kategori = 'Kopi';
    public $harga = 0;
    public $stok_pusat = 0;
    public $status = 'aktif';
    public $gambar_upload = null;
    public $gambar_lama = null;
    public $hapus_background = true;

    // Form Resep State
    public $selectedProduk = null;
    public $bahan_baku_id = '';
    public $jumlah_takaran = '';
    public $satuan_resep = 'gram';

    /**
     * Ambil nilai harga jual produk (mendukung kolom harga_jual maupun harga)
     */
    public function getHargaProduk($produk)
    {
        return (float) ($produk->harga_jual ?? $produk->harga ?? 0);
    }

    /**
     * Ambil nilai takaran resep (mendukung kolom takaran_per_cup maupun jumlah_takaran)
     */
    public function getTakaranResep($resep)
    {
        return (float) ($resep->takaran_per_cup ?? $resep->jumlah_takaran ?? 0);
    }

    /**
     * Ambil satuan resep (fallback ke satuan bahan baku jika kolom satuan tidak ada di reseps)
     */
    public function getSatuanResep($resep)
    {
        return $resep->satuan ?? ($resep->bahanBaku->satuan ?? 'gram');
    }

    /**
     * Simpan log ke tabel audit_logs secara aman sesuai kolom yang tersedia
     */
    private function catatLog($aktivitas, $keterangan = null)
    {
        $data = [
            'user_id'   => Auth::id(),
            'aktivitas' => $keterangan && !Schema::hasColumn('audit_logs', 'keterangan')
                ? "{$aktivitas}: {$keterangan}"
                : $aktivitas,
        ];

        if ($keterangan && Schema::hasColumn('audit_logs', 'keterangan')) {
            $data['keterangan'] = $keterangan;
        }

        AuditLog::create($data);
    }

    public function openModalProduk()
    {
        $this->resetInputProduk();
        $this->resetValidation();
        $this->showModalProduk = true;
    }

    public function editProduk($id)
    {
        $this->resetValidation();
        $produk = Produk::findOrFail($id);

        $this->produk_id   = $produk->id;
        $this->nama_produk = $produk->nama_produk;
        $this->kategori    = $produk->kategori ?? 'Kopi';
        $this->harga       = $this->getHargaProduk($produk);
        $this->stok_pusat  = $produk->stok_pusat ?? 0;
        $this->status      = $produk->status ?? 'aktif';
        $this->gambar_lama = $produk->gambar ?? null;
        $this->gambar_upload = null;
        $this->hapus_background = true;

        $this->showModalProduk = true;
    }

    public function hapusGambarSaatIni()
    {
        if ($this->produk_id && $this->gambar_lama) {
            Storage::disk('public')->delete($this->gambar_lama);
            Produk::where('id', $this->produk_id)->update(['gambar' => null]);
            $this->gambar_lama = null;
            session()->flash('message', 'Gambar produk berhasil dihapus.');
        }
        $this->gambar_upload = null;
    }

    /**
     * Proses upload gambar produk (resize + opsional hapus background polos otomatis + simpan WebP)
     */
    private function prosesDanSimpanGambar($file, string $namaProduk, bool $hapusBackground): string
    {
        $raw = file_get_contents($file->getRealPath());
        $src = @imagecreatefromstring($raw);
        if (!$src) {
            return $file->store('produk', 'public');
        }

        $origW = imagesx($src);
        $origH = imagesy($src);
        $maxDim = 360;
        $scale = min($maxDim / max(1, $origW), $maxDim / max(1, $origH), 1);
        $w = max(1, (int) round($origW * $scale));
        $h = max(1, (int) round($origH * $scale));

        $img = imagecreatetruecolor($w, $h);
        imagealphablending($img, false);
        imagesavealpha($img, true);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefilledrectangle($img, 0, 0, $w, $h, $transparent);
        imagecopyresampled($img, $src, 0, 0, 0, 0, $w, $h, $origW, $origH);
        imagedestroy($src);

        if ($hapusBackground && $w > 4 && $h > 4) {
            // Ambil sampel warna background dari 4 sudut luar
            $corners = [
                imagecolorat($img, 0, 0),
                imagecolorat($img, $w - 1, 0),
                imagecolorat($img, 0, $h - 1),
                imagecolorat($img, $w - 1, $h - 1),
            ];
            $bgR = $bgG = $bgB = 0;
            foreach ($corners as $c) {
                $bgR += ($c >> 16) & 0xFF;
                $bgG += ($c >> 8) & 0xFF;
                $bgB += $c & 0xFF;
            }
            $bgR = (int) round($bgR / 4);
            $bgG = (int) round($bgG / 4);
            $bgB = (int) round($bgB / 4);

            $visited = array_fill(0, $w * $h, false);
            $queue = new \SplQueue();
            for ($x = 0; $x < $w; $x++) {
                $queue->enqueue([$x, 0]);
                $queue->enqueue([$x, $h - 1]);
            }
            for ($y = 1; $y < $h - 1; $y++) {
                $queue->enqueue([0, $y]);
                $queue->enqueue([$w - 1, $y]);
            }

            $minX = $w; $minY = $h; $maxX = 0; $maxY = 0;
            $tolerance = 68;

            while (!$queue->isEmpty()) {
                [$cx, $cy] = $queue->dequeue();
                $idx = $cy * $w + $cx;
                if ($visited[$idx]) {
                    continue;
                }
                $visited[$idx] = true;

                $rgba = imagecolorat($img, $cx, $cy);
                $alpha = ($rgba >> 24) & 0x7F;
                if ($alpha >= 120) {
                    continue;
                }
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;

                $diff = abs($r - $bgR) + abs($g - $bgG) + abs($b - $bgB);
                if ($diff <= $tolerance) {
                    imagesetpixel($img, $cx, $cy, $transparent);
                    if ($cx > 0) $queue->enqueue([$cx - 1, $cy]);
                    if ($cx + 1 < $w) $queue->enqueue([$cx + 1, $cy]);
                    if ($cy > 0) $queue->enqueue([$cx, $cy - 1]);
                    if ($cy + 1 < $h) $queue->enqueue([$cx, $cy + 1]);
                }
            }

            // Crop ke bounding box objek non-transparan
            for ($y = 0; $y < $h; $y++) {
                for ($x = 0; $x < $w; $x++) {
                    $alpha = (imagecolorat($img, $x, $y) >> 24) & 0x7F;
                    if ($alpha < 120) {
                        if ($x < $minX) $minX = $x;
                        if ($y < $minY) $minY = $y;
                        if ($x > $maxX) $maxX = $x;
                        if ($y > $maxY) $maxY = $y;
                    }
                }
            }

            if ($maxX > $minX && $maxY > $minY) {
                $cw = $maxX - $minX + 1;
                $ch = $maxY - $minY + 1;
                $cropped = imagecreatetruecolor($cw, $ch);
                imagealphablending($cropped, false);
                imagesavealpha($cropped, true);
                $t2 = imagecolorallocatealpha($cropped, 0, 0, 0, 127);
                imagefilledrectangle($cropped, 0, 0, $cw, $ch, $t2);
                imagecopy($cropped, $img, 0, 0, $minX, $minY, $cw, $ch);
                imagedestroy($img);
                $img = $cropped;
            }
        }

        Storage::disk('public')->makeDirectory('produk');
        $slug = Str::slug($namaProduk) ?: 'produk';
        $ext = function_exists('imagewebp') ? 'webp' : 'png';
        $relPath = 'produk/' . $slug . '-' . uniqid() . '.' . $ext;
        $absPath = Storage::disk('public')->path($relPath);

        if ($ext === 'webp') {
            imagewebp($img, $absPath, 88);
        } else {
            imagepng($img, $absPath, 6);
        }
        imagedestroy($img);

        return $relPath;
    }

    public function simpanProduk()
    {
        $this->validate([
            'nama_produk'   => 'required|string|max:255|unique:produks,nama_produk,' . $this->produk_id,
            'kategori'      => 'required|string',
            'harga'         => 'required|numeric|min:0',
            'stok_pusat'    => 'required|integer|min:0',
            'gambar_upload' => 'nullable|image|max:4096',
        ]);

        $isEdit = (bool) $this->produk_id;
        $stokLama = 0;

        if ($isEdit) {
            $produkLama = Produk::find($this->produk_id);
            $stokLama = $produkLama ? (int) $produkLama->stok_pusat : 0;
        }

        $data = [
            'nama_produk' => $this->nama_produk,
            'kategori'    => $this->kategori,
            'stok_pusat'  => $this->stok_pusat,
        ];

        // Dukungan skema kolom harga_jual maupun harga
        if (Schema::hasColumn('produks', 'harga_jual')) {
            $data['harga_jual'] = $this->harga;
        }
        if (Schema::hasColumn('produks', 'harga')) {
            $data['harga'] = $this->harga;
        }
        if (Schema::hasColumn('produks', 'status')) {
            $data['status'] = $this->status;
        }
        if ($this->gambar_upload && Schema::hasColumn('produks', 'gambar')) {
            if ($isEdit && !empty($produkLama?->gambar)) {
                Storage::disk('public')->delete($produkLama->gambar);
            }
            $data['gambar'] = $this->prosesDanSimpanGambar(
                $this->gambar_upload,
                $this->nama_produk,
                (bool) $this->hapus_background
            );
        }

        $produk = Produk::updateOrCreate(['id' => $this->produk_id], $data);

        // Catat detail jika terjadi koreksi stok pusat manual oleh Admin
        if ($isEdit && $stokLama !== (int) $this->stok_pusat) {
            $this->catatLog(
                'Koreksi Stok Produk Pusat',
                "Mengubah produk {$produk->nama_produk} (Stok Pusat dikoreksi dari {$stokLama} cup menjadi {$this->stok_pusat} cup)"
            );
        } else {
            $this->catatLog(
                $isEdit ? 'Update Produk' : 'Tambah Produk Baru',
                ($isEdit ? 'Memperbarui' : 'Menambahkan') . " menu produk {$produk->nama_produk}"
            );
        }

        session()->flash('message', $isEdit ? 'Data produk berhasil diperbarui!' : 'Produk baru berhasil ditambahkan!');
        $this->showModalProduk = false;
        $this->resetInputProduk();
    }

    public function toggleStatus($id)
    {
        if (!Schema::hasColumn('produks', 'status')) {
            session()->flash('error', 'Kolom status belum tersedia pada tabel produks.');
            return;
        }

        $produk = Produk::findOrFail($id);
        $statusBaru = ($produk->status === 'nonaktif') ? 'aktif' : 'nonaktif';
        $produk->update(['status' => $statusBaru]);

        $this->catatLog(
            'Ubah Status Produk',
            "Mengubah status menu {$produk->nama_produk} menjadi {$statusBaru}"
        );

        session()->flash('message', "Status menu '{$produk->nama_produk}' berhasil diubah menjadi " . strtoupper($statusBaru) . ".");
    }

    public function hapusProduk($id)
    {
        $produk = Produk::findOrFail($id);

        if (Schema::hasTable('transaksi_details') && TransaksiDetail::where('produk_id', $id)->exists()) {
            session()->flash('error', "Produk '{$produk->nama_produk}' memiliki riwayat transaksi penjualan dan tidak dapat dihapus permanen. Gunakan tombol Nonaktifkan.");
            return;
        }

        if (Schema::hasTable('distribusi_stok_details') && DistribusiStokDetail::where('produk_id', $id)->exists()) {
            session()->flash('error', "Produk '{$produk->nama_produk}' memiliki riwayat distribusi stok dan tidak dapat dihapus permanen. Gunakan tombol Nonaktifkan.");
            return;
        }

        if (Schema::hasTable('stok_lapaks') && StokLapak::where('produk_id', $id)->where('jumlah_stok', '>', 0)->exists()) {
            session()->flash('error', "Produk '{$produk->nama_produk}' masih memiliki sisa stok di lapak cabang.");
            return;
        }

        try {
            $namaProduk = '';

            DB::transaction(function () use ($id, &$namaProduk) {
                $lockedProduk = Produk::where('id', $id)->lockForUpdate()->firstOrFail();
                $namaProduk = $lockedProduk->nama_produk;

                Resep::where('produk_id', $id)->delete();
                if (Schema::hasTable('stok_lapaks')) {
                    StokLapak::where('produk_id', $id)->delete();
                }

                $lockedProduk->delete();

                $this->catatLog('Hapus Produk', "Menghapus menu produk: {$namaProduk}");
            });

            session()->flash('message', "Produk '{$namaProduk}' berhasil dihapus.");
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }

    public function duplikatProduk($id)
    {
        $produkAsli = Produk::with('reseps')->findOrFail($id);

        DB::transaction(function () use ($produkAsli) {
            $namaBaru = $produkAsli->nama_produk . ' (Copy)';
            $counter = 1;
            while (Produk::where('nama_produk', $namaBaru)->exists()) {
                $counter++;
                $namaBaru = $produkAsli->nama_produk . " (Copy {$counter})";
            }

            $dataProduk = [
                'nama_produk' => $namaBaru,
                'kategori'    => $produkAsli->kategori,
                'stok_pusat'  => 0,
            ];

            if (Schema::hasColumn('produks', 'harga_jual')) {
                $dataProduk['harga_jual'] = $this->getHargaProduk($produkAsli);
            }
            if (Schema::hasColumn('produks', 'harga')) {
                $dataProduk['harga'] = $this->getHargaProduk($produkAsli);
            }
            if (Schema::hasColumn('produks', 'status')) {
                $dataProduk['status'] = 'aktif';
            }

            $produkBaru = Produk::create($dataProduk);

            foreach ($produkAsli->reseps as $rsp) {
                $dataResep = [
                    'produk_id'     => $produkBaru->id,
                    'bahan_baku_id' => $rsp->bahan_baku_id,
                ];

                if (Schema::hasColumn('reseps', 'takaran_per_cup')) {
                    $dataResep['takaran_per_cup'] = $this->getTakaranResep($rsp);
                }
                if (Schema::hasColumn('reseps', 'jumlah_takaran')) {
                    $dataResep['jumlah_takaran'] = $this->getTakaranResep($rsp);
                }
                if (Schema::hasColumn('reseps', 'satuan')) {
                    $dataResep['satuan'] = $this->getSatuanResep($rsp);
                }

                Resep::create($dataResep);
            }

            $this->catatLog('Duplikat Produk & Resep', "Menduplikat menu {$produkAsli->nama_produk} menjadi {$namaBaru}");
        });

        session()->flash('message', "Menu '{$produkAsli->nama_produk}' beserta komposisi resepnya berhasil diduplikat!");
    }

    public function openModalResep($produkId)
    {
        $this->resetValidation();
        $this->reset(['bahan_baku_id', 'jumlah_takaran']);
        $this->satuan_resep = 'gram';
        $this->selectedProduk = Produk::with('reseps.bahanBaku')->findOrFail($produkId);
        $this->showModalResep = true;
    }

    public function updatedBahanBakuId($value)
    {
        if ($value) {
            $bahan = BahanBaku::find($value);
            if ($bahan) {
                $satuanGudang = strtolower(trim($bahan->satuan));
                if ($satuanGudang === 'kg') $this->satuan_resep = 'gram';
                elseif (in_array($satuanGudang, ['liter', 'l'])) $this->satuan_resep = 'ml';
                else $this->satuan_resep = $bahan->satuan;
            }
        }
    }

    public function simpanResep()
    {
        $this->validate([
            'bahan_baku_id'  => 'required|exists:bahan_bakus,id',
            'jumlah_takaran' => 'required|numeric|min:0.01',
            'satuan_resep'   => 'required|string',
        ]);

        $dataUpdate = [];
        if (Schema::hasColumn('reseps', 'takaran_per_cup')) {
            $dataUpdate['takaran_per_cup'] = $this->jumlah_takaran;
        }
        if (Schema::hasColumn('reseps', 'jumlah_takaran')) {
            $dataUpdate['jumlah_takaran'] = $this->jumlah_takaran;
        }
        if (Schema::hasColumn('reseps', 'satuan')) {
            $dataUpdate['satuan'] = $this->satuan_resep;
        }

        Resep::updateOrCreate(
            [
                'produk_id'     => $this->selectedProduk->id,
                'bahan_baku_id' => $this->bahan_baku_id,
            ],
            $dataUpdate
        );

        $this->selectedProduk->load('reseps.bahanBaku');

        $this->catatLog(
            'Set Resep Produk',
            "Memperbarui komposisi resep produk: {$this->selectedProduk->nama_produk}"
        );

        $this->reset(['bahan_baku_id', 'jumlah_takaran']);
        session()->flash('resep_message', 'Komposisi bahan berhasil disimpan!');
    }

    public function hapusResep($resepId)
    {
        Resep::destroy($resepId);
        $this->selectedProduk->load('reseps.bahanBaku');

        $this->catatLog(
            'Hapus Item Resep',
            "Menghapus bahan dari resep produk: {$this->selectedProduk->nama_produk}"
        );
    }

    private function resetInputProduk()
    {
        $this->reset(['produk_id', 'nama_produk', 'harga', 'stok_pusat', 'gambar_upload', 'gambar_lama']);
        $this->kategori = 'Kopi';
        $this->status = 'aktif';
        $this->hapus_background = true;
    }

    public function render()
    {
        $query = Produk::with('reseps.bahanBaku');

        if ($this->search) {
            $query->where('nama_produk', 'like', '%' . $this->search . '%');
        }

        if ($this->filterKategori) {
            if ($this->filterKategori === 'Kopi') {
                $query->whereIn('kategori', ['Kopi', 'Coffee']);
            } elseif ($this->filterKategori === 'Non-Kopi') {
                $query->whereIn('kategori', ['Non-Kopi', 'Non-Coffee']);
            } else {
                $query->where('kategori', $this->filterKategori);
            }
        }

        if ($this->filterStatus && Schema::hasColumn('produks', 'status')) {
            $query->where('status', $this->filterStatus);
        }

        $produks = $query->orderBy('nama_produk', 'asc')->get();

        // Hitung Ringkasan Metrik Atas
        $allProduks = Produk::with('reseps')->get();
        $totalMenu = $allProduks->count();
        $menuTanpaResep = $allProduks->filter(fn($p) => $p->reseps->isEmpty())->count();
        $totalStokPusat = $allProduks->sum('stok_pusat');
        $estimasiValuasi = $allProduks->sum(fn($p) => ($p->stok_pusat ?? 0) * $this->getHargaProduk($p));

        return view('livewire.admin.kelola-produk', [
            'produks'         => $produks,
            'allBahanBaku'    => BahanBaku::orderBy('nama_bahan', 'asc')->get(),
            'totalMenu'       => $totalMenu,
            'menuTanpaResep'  => $menuTanpaResep,
            'totalStokPusat'  => $totalStokPusat,
            'estimasiValuasi' => $estimasiValuasi,
        ])->layout('layouts.app');
    }
}
