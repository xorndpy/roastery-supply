<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

/** API untuk aplikasi mobile. Token = data terenkripsi, batal otomatis bila password diganti. */
class ApiController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $user = User::where('email', Str::lower($data['email']))->first();
        if (!$user || !Hash::check($data['password'], (string) $user->password)) {
            return response()->json(['message' => 'Email atau password salah.'], 422);
        }
        // Akun staf dan akun ber-2FA hanya boleh masuk lewat web.
        if ($user->hasTwoFactor() || $user->getRoleNames()->diff(['customer'])->isNotEmpty()) {
            return response()->json(['message' => 'Akun ini hanya bisa masuk lewat website.'], 403);
        }

        return $this->session($user);
    }

    public function register(Request $request)
    {
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', Password::defaults()],
            'terms' => 'accepted',
        ]);
        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password'])]);
        $user->assignRole(Role::findOrCreate('customer', 'web'));
        try {
            event(new \Illuminate\Auth\Events\Registered($user));
        } catch (\Throwable $e) {
            report($e);
        }

        return $this->session($user);
    }

    private function session(User $user)
    {
        $token = Crypt::encrypt(['id' => $user->id, 'exp' => now()->addDays(30)->timestamp, 'key' => sha1((string) $user->password)]);

        return response()->json(['token' => $token, 'user' => ['name' => $user->name, 'email' => $user->email]]);
    }

    private function user(Request $request): User
    {
        try {
            $data = Crypt::decrypt((string) $request->bearerToken());
        } catch (\Throwable) {
            abort(401);
        }
        $user = User::find($data['id'] ?? 0);
        abort_unless($user && $data['exp'] > time() && hash_equals($data['key'], sha1((string) $user->password)), 401);

        return $user;
    }

    public function home()
    {
        return response()->json([
            'banners' => Banner::active()->forPlacement('katalog')->orderBy('sort_order')->get()
                ->filter(fn ($b) => $b->image)->map(fn ($b) => url(media_url($b->image)))->values(),
            'categories' => Category::whereNull('parent_id')->orderBy('name')->get()->map(fn ($c) => [
                'slug' => $c->slug,
                'name' => $c->name,
                'image' => $c->image ? url(media_url($c->image)) : null,
            ]),
        ]);
    }

    public function products(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $slug = (string) $request->query('category');
        $category = $slug !== '' ? Category::where('slug', $slug)->first() : null;
        $page = Product::where('is_active', true)->with(['brand', 'images', 'category'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($category, fn ($q) => $q->whereIn('category_id', Category::where('parent_id', $category->id)->pluck('id')->push($category->id)))
            ->latest()->paginate(20);

        return response()->json([
            'data' => $page->getCollection()->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'brand' => $p->brand?->name,
                'category' => $p->category?->name,
                'price' => (float) $p->currentPrice(),
                'stock' => (int) $p->stock,
                'image' => ($img = $p->images->first()?->image) ? url(media_url($img)) : null,
                'description' => trim(html_entity_decode(strip_tags((string) $p->description))),
            ]),
            'next' => $page->hasMorePages() ? $page->currentPage() + 1 : null,
        ]);
    }

    public function orders(Request $request)
    {
        return response()->json(Order::where('user_id', $this->user($request)->id)->latest()->limit(30)->get()->map(fn ($o) => [
            'number' => $o->order_number,
            'status' => $o->status,
            'total' => (float) $o->total,
            'date' => $o->created_at->format('d-m-Y'),
        ]));
    }

    /** Buat tautan sekali pakai (5 menit) untuk melanjutkan checkout di web tanpa login ulang. */
    public function checkoutLink(Request $request)
    {
        $user = $this->user($request);
        $data = $request->validate(['to' => ['nullable', 'string', 'max:100', 'regex:#^/(?!/)[A-Za-z0-9/_-]*$#'], 'items' => 'nullable|array|max:30', 'items.*.id' => 'required|integer', 'items.*.qty' => 'required|integer|min:1|max:999']);
        $nonce = Str::random(40);
        Cache::put("app-checkout:$nonce", ['user' => $user->id, 'items' => $data['items'] ?? null, 'to' => $data['to'] ?? '/customer/cart'], now()->addMinutes(5));

        return response()->json(['url' => url(URL::temporarySignedRoute('app.checkout', now()->addMinutes(5), ['nonce' => $nonce], absolute: false))]);
    }

    public function checkout(Request $request)
    {
        abort_unless($request->hasValidRelativeSignature(), 403);
        $data = Cache::pull('app-checkout:' . $request->query('nonce'));
        abort_unless($data, 403, 'Tautan sudah dipakai. Ulangi dari aplikasi.');
        Auth::login(User::findOrFail($data['user']));

        $cart = [];
        foreach ($data['items'] ?? [] as $item) {
            $product = Product::where('is_active', true)->with(['images', 'variants'])->find($item['id']);
            if (!$product || $product->stock < 1) {
                continue;
            }
            $variant = $product->variants->first();
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $variant ? "{$product->name} ({$variant->type}: {$variant->name})" : $product->name,
                'slug' => $product->slug,
                'sku' => $product->sku,
                'weight' => (int) $product->weight,
                'price' => $product->currentPrice(),
                'variant_id' => $variant?->id,
                'quantity' => min((int) $item['qty'], $product->stock),
                'image' => $product->images->first()->image ?? null,
                'stock' => $product->stock,
            ];
        }
        if ($data['items']) {
            session()->put('cart', $cart);
        }

        return redirect($data['to']);
    }
}
