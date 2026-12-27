<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FooterLogoController extends Controller
{
    private const GROUPS = ['pembayaran' => 'Metode Pembayaran', 'keamanan' => 'Keamanan Berbelanja', 'pengiriman' => 'Jasa Pengiriman', 'sosmed' => 'Ikon Media Sosial (nama file: whatsapp, instagram, tiktok)'];

    public function index()
    {
        // Logo lama ikut dirapikan saat halaman ini dibuka.
        foreach (File::glob(public_path('images/footer/*/*.{png,jpg,jpeg,webp}'), GLOB_BRACE) as $file) {
            $target = preg_replace('/\.(jpe?g|webp)$/i', '.png', $file);
            if (is_writable(dirname($file)) && $this->trimSave($file, $target) && $target !== $file) {
                File::delete($file);
            }
        }

        $groups = collect(self::GROUPS)->map(fn ($title, $key) => [
            'title' => $title,
            'files' => collect(File::glob(public_path("images/footer/$key/*.{png,jpg,jpeg,webp}"), GLOB_BRACE))->map(fn ($f) => basename($f)),
        ]);

        return view('admin.footer-logos.index', compact('groups'));
    }

    public function store(Request $request, string $group)
    {
        abort_unless(isset(self::GROUPS[$group]), 404);
        $request->validate([
            'logos'   => ['required', 'array', 'max:20'],
            'logos.*' => ['image', 'mimes:png,jpg,jpeg,webp', 'max:512'],
        ]);

        $dir = public_path("images/footer/$group");
        File::ensureDirectoryExists($dir);
        foreach ($request->file('logos') as $file) {
            $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: Str::random(8);
            if (!$this->trimSave($file->getRealPath(), "$dir/$name.png")) {
                $file->move($dir, $name . '.' . $file->guessExtension());
            }
        }

        return back()->with('success', 'Logo tersimpan.');
    }

    /** Putihkan latar abu-abu muda lalu potong ruang kosong, agar ukuran logo seragam. */
    private function trimSave(string $source, string $target): bool
    {
        if (!function_exists('imagecreatetruecolor') || !($src = @imagecreatefromstring((string) file_get_contents($source)))) {
            return false;
        }
        $w = imagesx($src);
        $h = imagesy($src);
        if ($w * $h > 2000000) {
            return false;
        }

        // Tempel di atas putih supaya area transparan ikut jadi putih.
        $img = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($img, 255, 255, 255);
        imagefill($img, 0, 0, $white);
        imagecopy($img, $src, 0, 0, 0, 0, $w, $h);

        [$left, $top, $right, $bottom] = [$w, $h, -1, -1];
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $c = imagecolorat($img, $x, $y);
                $rgb = [($c >> 16) & 255, ($c >> 8) & 255, $c & 255];
                if (min($rgb) >= 228 && max($rgb) - min($rgb) <= 10) {
                    imagesetpixel($img, $x, $y, $white);
                    continue;
                }
                $left = min($left, $x);
                $top = min($top, $y);
                $right = max($right, $x);
                $bottom = max($bottom, $y);
            }
        }
        if ($right < 0) {
            return false;
        }
        $img = imagecrop($img, ['x' => $left, 'y' => $top, 'width' => $right - $left + 1, 'height' => $bottom - $top + 1]);

        return $img && imagepng($img, $target);
    }

    public function destroy(Request $request, string $group)
    {
        abort_unless(isset(self::GROUPS[$group]), 404);
        File::delete(public_path("images/footer/$group/" . basename((string) $request->input('file'))));

        return back()->with('success', 'Logo dihapus.');
    }
}
