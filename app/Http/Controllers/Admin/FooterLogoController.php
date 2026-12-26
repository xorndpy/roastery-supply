<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FooterLogoController extends Controller
{
    private const GROUPS = ['pembayaran' => 'Metode Pembayaran', 'keamanan' => 'Keamanan Berbelanja', 'pengiriman' => 'Jasa Pengiriman'];

    public function index()
    {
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

    /** Buang ruang kosong di sekeliling logo agar ukurannya seragam di footer. */
    private function trimSave(string $source, string $target): bool
    {
        if (!function_exists('imagecropauto') || !($img = @imagecreatefromstring((string) file_get_contents($source)))) {
            return false;
        }
        imagepalettetotruecolor($img);
        $img = imagecropauto($img, IMG_CROP_SIDES) ?: $img;
        imagealphablending($img, false);
        imagesavealpha($img, true);

        return imagepng($img, $target);
    }

    public function destroy(Request $request, string $group)
    {
        abort_unless(isset(self::GROUPS[$group]), 404);
        File::delete(public_path("images/footer/$group/" . basename((string) $request->input('file'))));

        return back()->with('success', 'Logo dihapus.');
    }
}
