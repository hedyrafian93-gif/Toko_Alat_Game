<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| Default Redirect
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect('/login');
    }

    return auth()->user()->role === 'admin'
        ? redirect('/admin/dashboard')
        : redirect('/home');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/admin/login', [AuthenticatedSessionController::class, 'createAdmin'])->name('admin.login');
    Route::post('/admin/login', [AuthenticatedSessionController::class, 'storeAdmin'])->name('admin.login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            $totalProduk = Product::count();
            $totalCategory = Category::count();
            $totalOrder = Order::count();
            $totalUser = User::where('role', 'user')->count();

            $totalPenjualan = Order::where('status', 'Selesai')->sum('total');

            $produkTerlaris = OrderDetail::select('product_id', DB::raw('SUM(jumlah) as total_terjual'))
                ->with('product')
                ->groupBy('product_id')
                ->orderByDesc('total_terjual')
                ->take(5)
                ->get();

            $orderTerbaru = Order::with('user')
                ->latest()
                ->take(5)
                ->get();

            return view('admin.dashboard', compact(
                'totalProduk',
                'totalCategory',
                'totalOrder',
                'totalUser',
                'totalPenjualan',
                'produkTerlaris',
                'orderTerbaru'
            ));
        })->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Admin Product
        |--------------------------------------------------------------------------
        */

        Route::get('/product', function () {
            $produk = Product::with('category')->latest()->paginate(10);

            return view('admin.product.index', compact('produk'));
        })->name('product');

        Route::get('/product/tambah', function () {
            $categories = Category::all();

            return view('admin.product.tambah', compact('categories'));
        })->name('product.tambah');

        Route::post('/product/tambah', function (Request $request) {
            $data = $request->validate([
                'nama_produk' => 'required|string|max:255|unique:products,nama_produk',
                'harga' => 'required|integer|min:0',
                'stok' => 'required|integer|min:0',
                'category_id' => 'required|exists:categories,id',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'deskripsi' => 'nullable|string',
            ], [
                'nama_produk.unique' => 'Nama produk sudah digunakan.',
            ]);

            if ($request->hasFile('gambar')) {
                $data['gambar'] = $request->file('gambar')->store('produk', 'public');
            }

            Product::create($data);

            return redirect('/admin/product')->with('success', 'Produk berhasil ditambahkan.');
        })->name('product.store');

        Route::get('/product/edit/{product}', function (Product $product) {
            $categories = Category::all();

            return view('admin.product.edit', compact('product', 'categories'));
        })->name('product.edit');

        Route::post('/product/update/{product}', function (Request $request, Product $product) {
            $data = $request->validate([
                'nama_produk' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('products', 'nama_produk')->ignore($product->id),
                ],
                'harga' => 'required|integer|min:0',
                'stok' => 'required|integer|min:0',
                'category_id' => 'required|exists:categories,id',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'deskripsi' => 'nullable|string',
            ], [
                'nama_produk.unique' => 'Nama produk sudah digunakan.',
            ]);

            if ($request->hasFile('gambar')) {
                if ($product->gambar) {
                    Storage::disk('public')->delete($product->gambar);
                }

                $data['gambar'] = $request->file('gambar')->store('produk', 'public');
            } else {
                unset($data['gambar']);
            }

            $product->update($data);

            return redirect('/admin/product')->with('success', 'Produk berhasil diperbarui.');
        })->name('product.update');

        Route::post('/product/delete/{product}', function (Product $product) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }

            $product->delete();

            return redirect('/admin/product')->with('success', 'Produk berhasil dihapus.');
        })->name('product.delete');

        /*
        |--------------------------------------------------------------------------
        | Admin Category
        |--------------------------------------------------------------------------
        */

        Route::get('/category', function () {
            $categories = Category::latest()->paginate(10);

            return view('admin.category.index', compact('categories'));
        })->name('category');

        Route::get('/category/tambah', function () {
            return view('admin.category.tambah');
        })->name('category.tambah');

        Route::post('/category/tambah', function (Request $request) {
            Category::create($request->validate([
                'nama' => 'required|string|max:255|unique:categories,nama',
                'deskripsi' => 'nullable|string',
            ], [
                'nama.unique' => 'Nama kategori sudah digunakan.',
            ]));

            return redirect('/admin/category')->with('success', 'Kategori berhasil ditambahkan.');
        })->name('category.store');

        Route::get('/category/edit/{category}', function (Category $category) {
            return view('admin.category.edit', compact('category'));
        })->name('category.edit');

        Route::post('/category/update/{category}', function (Request $request, Category $category) {
            $category->update($request->validate([
                'nama' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('categories', 'nama')->ignore($category->id),
                ],
                'deskripsi' => 'nullable|string',
            ], [
                'nama.unique' => 'Nama kategori sudah digunakan.',
            ]));

            return redirect('/admin/category')->with('success', 'Kategori berhasil diperbarui.');
        })->name('category.update');

        Route::post('/category/delete/{category}', function (Category $category) {
            $category->delete();

            return redirect('/admin/category')->with('success', 'Kategori berhasil dihapus.');
        })->name('category.delete');

        /*
        |--------------------------------------------------------------------------
        | Admin Order
        |--------------------------------------------------------------------------
        */

        Route::get('/order', function () {
            $orders = Order::with('user')->latest()->paginate(10);

            return view('admin.order.index', compact('orders'));
        })->name('order');

        Route::post('/order/status/{order}', function (Request $request, Order $order) {
            $request->validate([
                'status' => 'required|in:Diproses,Dikirim',
            ], [
                'status.in' => 'Admin hanya bisa mengubah status menjadi Diproses atau Dikirim.',
            ]);

            $order->update([
                'status' => $request->status,
            ]);

            return back()->with('success', 'Status order berhasil diperbarui.');
        })->name('order.status');
    });

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Home
    |--------------------------------------------------------------------------
    */

    Route::get('/home', function () {
        $produk = Product::latest()->take(4)->get();

        return view('user.home', compact('produk'));
    })->name('home');

    /*
    |--------------------------------------------------------------------------
    | Product User
    |--------------------------------------------------------------------------
    */

    Route::get('/product', function (Request $request) {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->sort === 'termurah') {
            $query->orderBy('harga', 'asc');
        } elseif ($request->sort === 'termahal') {
            $query->orderBy('harga', 'desc');
        } else {
            $query->latest();
        }

        $produk = $query->paginate(8)->withQueryString();
        $categories = Category::all();

        return view('user.product.index', compact('produk', 'categories'));
    })->name('user.product');

    Route::get('/product/detail/{product}', function (Product $product) {
        return view('user.product.detail', compact('product'));
    })->name('user.product.detail');

    /*
    |--------------------------------------------------------------------------
    | Cart
    |--------------------------------------------------------------------------
    */

    Route::post('/cart/add/{product}', function (Product $product) {
        if ($product->stok <= 0) {
            return back()->with('error', 'Stok produk habis.');
        }

        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {
            if ($cart->jumlah + 1 > $product->stok) {
                return back()->with('error', 'Jumlah cart melebihi stok produk.');
            }

            $cart->increment('jumlah');
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'jumlah' => 1,
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke cart.');
    })->name('cart.add');

    Route::post('/cart/tambah/{product}', function (Product $product) {
        Cart::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'product_id' => $product->id,
            ],
            [
                'jumlah' => DB::raw('jumlah + 1'),
            ]
        );

        return redirect('/cart')->with('success', 'Produk berhasil ditambahkan ke cart.');
    })->name('cart.tambah');

    Route::get('/cart', function () {
        $cart = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        return view('user.cart.index', compact('cart'));
    })->name('cart');

    Route::post('/cart/update/{cart}', function (Request $request, Cart $cart) {
        abort_if($cart->user_id !== auth()->id(), 403);

        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        if ($cart->product->stok <= 0) {
            return back()->with('error', 'Stok produk habis. Silakan hapus dari cart.');
        }

        if ($request->jumlah > $cart->product->stok) {
            return back()->with('error', 'Jumlah melebihi stok produk.');
        }

        $cart->update([
            'jumlah' => $request->jumlah,
        ]);

        return back()->with('success', 'Cart berhasil diperbarui.');
    })->name('cart.update');

    Route::post('/cart/delete/{cart}', function (Cart $cart) {
        abort_if($cart->user_id !== auth()->id(), 403);

        $cart->delete();

        return back()->with('success', 'Produk berhasil dihapus dari cart.');
    })->name('cart.delete');

    /*
    |--------------------------------------------------------------------------
    | Checkout
    |--------------------------------------------------------------------------
    */

    Route::post('/checkout/select', function (Request $request) {
        $request->validate([
            'cart_ids' => 'required|array',
            'cart_ids.*' => 'exists:carts,id',
        ], [
            'cart_ids.required' => 'Pilih minimal 1 produk untuk checkout.',
        ]);

        $cart = Cart::with('product')
            ->where('user_id', auth()->id())
            ->whereIn('id', $request->cart_ids)
            ->get();

        foreach ($cart as $item) {
            if ($item->product->stok <= 0) {
                return redirect('/cart')->with('error', 'Stok produk ' . $item->product->nama_produk . ' sudah habis.');
            }

            if ($item->jumlah > $item->product->stok) {
                return redirect('/cart')->with('error', 'Jumlah produk ' . $item->product->nama_produk . ' melebihi stok.');
            }
        }

        session([
            'selected_cart_ids' => $request->cart_ids,
        ]);

        return redirect('/checkout');
    })->name('checkout.select');


    Route::get('/checkout', function () {
        $selectedCartIds = session('selected_cart_ids', []);

        if (empty($selectedCartIds)) {
            return redirect('/cart')->with('error', 'Pilih produk terlebih dahulu.');
        }

        $cart = Cart::with('product')
            ->where('user_id', auth()->id())
            ->whereIn('id', $selectedCartIds)
            ->get();

        if ($cart->isEmpty()) {
            return redirect('/cart')->with('error', 'Produk checkout tidak ditemukan.');
        }

        foreach ($cart as $item) {
            if ($item->product->stok <= 0 || $item->jumlah > $item->product->stok) {
                return redirect('/cart')->with('error', 'Stok produk ' . $item->product->nama_produk . ' tidak cukup atau sudah habis.');
            }
        }

        $user = auth()->user();

        return view('user.checkout.index', compact('cart', 'user'));
    })->name('checkout');


    Route::post('/checkout', function (Request $request) {
        $request->validate([
            'alamat' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
        ]);

        try {
            DB::beginTransaction();

            $selectedCartIds = session('selected_cart_ids', []);

            if (empty($selectedCartIds)) {
                DB::rollBack();
                return redirect('/cart')->with('error', 'Pilih produk terlebih dahulu.');
            }

            $cart = Cart::with('product')
                ->where('user_id', auth()->id())
                ->whereIn('id', $selectedCartIds)
                ->lockForUpdate()
                ->get();

            if ($cart->isEmpty()) {
                DB::rollBack();
                return redirect('/cart')->with('error', 'Cart masih kosong.');
            }

            foreach ($cart as $item) {
                if ($item->product->stok <= 0 || $item->jumlah > $item->product->stok) {
                    DB::rollBack();

                    return redirect('/cart')->with(
                        'error',
                        'Stok produk ' . $item->product->nama_produk . ' tidak cukup atau sudah habis.'
                    );
                }
            }

            $total = $cart->sum(fn ($item) => $item->product->harga * $item->jumlah);

            $order = Order::create([
                'user_id' => auth()->id(),
                'kode_order' => 'ORD-' . time(),
                'total' => $total,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'status' => 'Diproses',
            ]);

            foreach ($cart as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'harga' => $item->product->harga,
                    'jumlah' => $item->jumlah,
                    'subtotal' => $item->product->harga * $item->jumlah,
                ]);

                $item->product->decrement('stok', $item->jumlah);
            }

            Cart::where('user_id', auth()->id())
                ->whereIn('id', $selectedCartIds)
                ->delete();

            session()->forget('selected_cart_ids');

            DB::commit();

            return redirect('/order-saya')->with('success', 'Checkout berhasil.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect('/cart')->with('error', 'Checkout gagal. Silakan coba lagi.');
        }
    })->name('checkout.store');

    /*
    |--------------------------------------------------------------------------
    | User Order
    |--------------------------------------------------------------------------
    */

    Route::get('/order-saya', function () {
        $orders = Order::with('details.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.order.index', compact('orders'));
    })->name('user.order');

    Route::post('/order-saya/selesai/{order}', function (Order $order) {
        abort_if($order->user_id !== auth()->id(), 403);

        if ($order->status !== 'Dikirim') {
            return back()->with('error', 'Pesanan hanya bisa diselesaikan jika barang sudah dikirim.');
        }

        $order->update([
            'status' => 'Selesai',
        ]);

        return back()->with('success', 'Pesanan berhasil diselesaikan.');
    })->name('order.selesai');

    Route::post('/order-saya/batal/{order}', function (Order $order) {
        abort_if($order->user_id !== auth()->id(), 403);

        if ($order->status !== 'Dikirim') {
            return back()->with('error', 'Pesanan hanya bisa dibatalkan jika barang sedang dalam pengiriman.');
        }

        $order->update([
            'status' => 'Dibatalkan',
        ]);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    })->name('order.batal');

    /*
    |--------------------------------------------------------------------------
    | User Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', function () {
        $user = auth()->user();

        return view('user.profile.index', compact('user'));
    })->name('profile');

    Route::post('/profile/update', function (Request $request) {
        $user = auth()->user();

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'name')->ignore($user->id),
            ],
            'no_hp' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'no_hp')->ignore($user->id),
            ],
            'alamat' => 'nullable|string|max:255',
        ], [
            'name.unique' => 'Nama akun sudah digunakan.',
            'no_hp.unique' => 'Nomor HP sudah digunakan.',
        ]);

        $user->update($data);

        return back()->with('success', 'Profile berhasil diperbarui.');
    })->name('profile.update.user');
});