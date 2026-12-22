<?php
namespace App\Http\Controllers;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};

class SellerController extends Controller {
    public function index(Request $r) {
        $q = Seller::query();
        if ($s = $r->query('q')) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('area', 'like', "%$s%")->orWhere('address', 'like', "%$s%"));
        }
        if ($r->filled('status')) $q->where('status', $r->query('status'));
        return $q->orderByRaw("FIELD(status,'tersedia','terbatas','habis')")->orderByDesc('stock_updated_at')->get();
    }

    // Status ditentukan otomatis dari jumlah stok
    private function terapkan(Seller $seller, int $stock) {
        $stock = max(0, $stock);
        $status = $stock === 0 ? 'habis' : ($stock > 10 ? 'tersedia' : 'terbatas');
        $seller->update(['stock' => $stock, 'status' => $status, 'stock_updated_at' => now()]);
        return $seller;
    }

    // Pemilik pangkalan: tandai habis, atau tambah stok masuk
    public function update(Request $r, Seller $seller) {
        $u = $r->user();
        abort_unless($u, 401, 'Silakan masuk terlebih dahulu.');
        abort_unless($u->role === 'admin' || $seller->user_id === $u->id, 403, 'Bukan pangkalan Anda.');
        $d = $r->validate(['status' => 'nullable|in:habis', 'tambah' => 'nullable|integer|min:1|max:500']);
        abort_if(empty($d['status']) && empty($d['tambah']), 422, 'Isi jumlah stok masuk atau tandai habis.');
        return $this->terapkan($seller, !empty($d['tambah']) ? $seller->stock + $d['tambah'] : 0);
    }

    // Pengantar mencatat jumlah tabung yang baru diturunkan di pangkalan
    public function deliver(Request $r, Seller $seller) {
        $u = $r->user();
        abort_unless($u, 401, 'Silakan masuk terlebih dahulu.');
        abort_unless(in_array($u->role, ['pengantar', 'admin']), 403, 'Hanya pengantar yang bisa mencatat pengiriman.');
        $d = $r->validate(['qty' => 'required|integer|min:1|max:500']);
        return DB::transaction(function () use ($u, $seller, $d) {
            DB::table('deliveries')->insert(['seller_id' => $seller->id, 'user_id' => $u->id, 'qty' => $d['qty'], 'created_at' => now(), 'updated_at' => now()]);
            return $this->terapkan($seller, $seller->stock + $d['qty']);
        });
    }

    public function login(Request $r) {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($c)) return response()->json(['message' => 'Email atau kata sandi salah.'], 422);
        $r->session()->regenerate();
        return Auth::user()->only('id', 'name', 'role');
    }

    public function logout(Request $r) {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return response()->noContent();
    }

    public function me(Request $r) { return $r->user() ? $r->user()->only('id', 'name', 'role') : response()->json(null); }
}