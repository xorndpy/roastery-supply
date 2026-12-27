<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

/** Salin baris "Nama : Nilai" dari deskripsi ke kolom spesifikasi. Deskripsi tidak diubah. */
class PindahSpesifikasi extends Command
{
    protected $signature = 'produk:pindah-spesifikasi {--simpan : Simpan ke database (tanpa ini hanya pratinjau)}';

    protected $description = 'Isi spesifikasi produk yang masih kosong dari teks deskripsinya';

    public function handle(): int
    {
        $count = 0;
        foreach (Product::cursor() as $product) {
            if (!empty($product->specs)) {
                continue;
            }
            $rows = [];
            foreach (preg_split('/\R/', (string) $product->description) as $line) {
                if (preg_match('/^\s*([^:.]{2,40}?)\s*:\s*(\S.{0,150}?)\s*$/u', $line, $m)) {
                    $rows[] = ['key' => $m[1], 'value' => $m[2]];
                }
            }
            if (count($rows) < 2) {
                continue;
            }
            $count++;
            $this->line("{$product->name}: " . count($rows) . ' baris');
            if ($this->option('simpan')) {
                $product->forceFill(['specs' => $rows])->save();
            }
        }
        $this->info($count . ' produk ' . ($this->option('simpan') ? 'diperbarui.' : 'bisa diisi. Jalankan lagi dengan --simpan.'));

        return self::SUCCESS;
    }
}
