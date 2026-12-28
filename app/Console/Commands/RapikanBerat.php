<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

/** Betulkan berat yang salah satuan (mis. 2 g) memakai "Weight/Berat : x kg" dari data produk. */
class RapikanBerat extends Command
{
    protected $signature = 'produk:rapikan-berat {--simpan : Simpan ke database (tanpa ini hanya pratinjau)}';

    protected $description = 'Periksa produk dengan berat di bawah 100 gram';

    public function handle(): int
    {
        foreach (Product::where('weight', '<', 100)->orWhereNull('weight')->cursor() as $p) {
            $text = $p->description . "\n" . collect($p->specs ?: [])->map(fn ($r) => ($r['key'] ?? '') . ': ' . ($r['value'] ?? ''))->implode("\n");
            if (!preg_match('/^\s*(?:net\s+)?(?:weight|berat)\s*:\s*([\d]+(?:[.,]\d+)?)\s*(kg|gr|gram|g)\b/imu', $text, $m)) {
                // Perkiraan kasar untuk data demo, dari harga lalu kategori.
                $category = mb_strtolower((string) $p->category?->name);
                $gram = match (true) {
                    $p->price < 1_000_000 => 500,
                    $p->price < 5_000_000 => 2500,
                    str_contains($category, 'machine') => 30000,
                    str_contains($category, 'grinder') => 7000,
                    default => 3000,
                };
                $note = ' (perkiraan)';
            } else {
                $gram = (int) round((float) str_replace(',', '.', $m[1]) * (strtolower($m[2]) === 'kg' ? 1000 : 1));
                $note = '';
            }
            $this->line("{$p->name}: " . (int) $p->weight . " g -> {$gram} g{$note}");
            if ($this->option('simpan')) {
                $p->forceFill(['weight' => $gram])->save();
            }
        }

        return self::SUCCESS;
    }
}
