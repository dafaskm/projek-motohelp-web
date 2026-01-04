<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order; 




Route::middleware('guest')->group(function () {
    Route::get('/', function () { 
        return view('auth.login'); 
    })->name('login');

    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;
            if ($role === 'admin') return redirect()->route('admin.dashboard');
            if ($role === 'montir') return redirect()->route('montir.dashboard');
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    })->name('login.post');

    Route::get('/register', function () { 
        return view('auth.register'); 
    })->name('register');

    Route::post('/register', function (Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:15',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:customer,montir',
        ]);

        User::create([
            'name' => $request->name, 
            'email' => $request->email, 
            'phone' => $request->phone,
            'password' => Hash::make($request->password), 
            'role' => $request->role,
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat!');
    })->name('register.post');
});


Route::middleware('auth')->group(function () {

    
    Route::get('/dashboard', function () {
        $role = Auth::user()->role;
        if ($role === 'admin') return redirect()->route('admin.dashboard');
        if ($role === 'montir') return redirect()->route('montir.dashboard');
        return view('customer.dashboard');
    })->name('dashboard');

    
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            if (Auth::user()->role !== 'admin') return redirect()->route('dashboard');
            return view('admin.dashboard', [
                'total_users' => User::count(),
                'total_orders' => Order::count(),
                'orders' => Order::with(['customer', 'montir'])->latest()->get()
            ]);
        })->name('admin.dashboard');

        Route::get('/users', function () {
            if (Auth::user()->role !== 'admin') return redirect()->route('dashboard');
            return view('admin.user.index', ['users' => User::where('role', 'customer')->latest()->get()]);
        })->name('admin.users.index');

        Route::post('/users/update/{id}', function (Request $request, $id) {
            User::findOrFail($id)->update($request->only('name', 'email', 'phone'));
            return back()->with('success', 'Data customer diperbarui!');
        })->name('admin.users.update');

        Route::post('/users/delete/{id}', function ($id) {
            if (Auth::id() == $id) return back()->with('error', 'Tidak bisa menghapus akun sendiri!');
            User::findOrFail($id)->delete();
            return back()->with('success', 'Data customer berhasil dihapus!');
        })->name('admin.users.delete');

        Route::get('/montir', function () {
            if (Auth::user()->role !== 'admin') return redirect()->route('dashboard');
            return view('admin.user.montir', ['montirs' => User::where('role', 'montir')->latest()->get()]);
        })->name('admin.montir.index');

        Route::post('/montir/update/{id}', function (Request $request, $id) {
            User::findOrFail($id)->update($request->only('name', 'phone', 'specialist', 'experience_years'));
            return back()->with('success', 'Data montir diperbarui!');
        })->name('admin.montir.update');

        Route::post('/montir/delete/{id}', function ($id) {
            User::findOrFail($id)->delete();
            return back()->with('success', 'Data montir dihapus!');
        })->name('admin.montir.delete');
    });

    
    Route::prefix('montir')->group(function () {
        Route::get('/dashboard', function () {
            if (Auth::user()->role !== 'montir') return redirect()->route('dashboard');
            $orders = Order::whereIn('status', ['pending', 'accepted'])->latest()->get();
            return view('montir.dashboard', compact('orders'));
        })->name('montir.dashboard');

        
        Route::get('/history', function () {
            if (Auth::user()->role !== 'montir') return redirect()->route('dashboard');
            $historyOrders = Order::where('montir_id', Auth::id())->where('status', 'completed')->latest()->get();
            $totalIncome = $historyOrders->sum('total_price'); 
            return view('montir.history', compact('historyOrders', 'totalIncome'));
        })->name('montir.history');

        Route::post('/order/accept/{id}', function ($id) {
            Order::findOrFail($id)->update(['status' => 'accepted', 'montir_id' => Auth::id()]);
            return redirect()->route('montir.track', $id)->with('success', 'Pesanan diterima! Silakan menuju lokasi.');
        })->name('montir.accept_order');

        Route::get('/track/{id}', function ($id) {
            $order = Order::with('customer')->findOrFail($id);
            return view('customer.track', compact('order')); 
        })->name('montir.track');

        Route::post('/order/complete/{id}', function ($id) {
            Order::findOrFail($id)->update(['status' => 'completed']);
            return redirect()->route('montir.dashboard')->with('success', 'Pekerjaan selesai!');
        })->name('montir.complete_order');
    });

    
    Route::prefix('customer')->group(function () {
        Route::get('/history', function () {
            $orders = Order::with('montir')->where('customer_id', Auth::id())->latest()->get();
            return view('customer.history', compact('orders'));
        })->name('customer.history');

        Route::get('/detail/{id}', function ($id) {
            $order = Order::with(['customer', 'montir'])->findOrFail($id);
            return view('customer.detail', compact('order'));
        })->name('customer.detail');

        Route::get('/track/{id}', function ($id) {
            $order = Order::with('montir')->findOrFail($id);
            return view('customer.track', compact('order'));
        })->name('customer.track');

        Route::post('/order/store', function (Request $request) {
            $order = Order::create([
                'customer_id'   => Auth::id(), 
                'status'        => 'pending',
                'customer_lat'  => $request->customer_lat,
                'customer_long' => $request->customer_long,
                'service_type'  => $request->service_type ?? 'Servis Umum', 
                'total_price'   => $request->total_price ?? 0,
                'motor_type'    => $request->motor_type ?? 'Motor', 
                'motor_year'    => $request->motor_year ?? '-'
            ]);
            return redirect()->route('customer.track', $order->id);
        })->name('customer.order.store');

        Route::post('/order/rate/{id}', function (Request $request, $id) {
            $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'review' => 'nullable|string'
            ]);
            Order::findOrFail($id)->update([
                'rating' => $request->rating,
                'review' => $request->review
            ]);
            return redirect()->route('customer.history')->with('success', 'Terima kasih atas ulasan Anda!');
        })->name('customer.order.rate');
    });

    
    Route::get('/profile', function () {
        $user = Auth::user();
        if ($user->role === 'montir') {
            return view('montir.profile'); 
        }
        return view('customer.profile'); 
    })->name('customer.profile');

    Route::post('/profile/update', function (Request $request) {
        $user = Auth::user();
        $user->update($request->only('name', 'phone', 'email'));
        
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('profiles', 'public');
            $user->update(['photo' => $path]);
        }
        return back()->with('success', 'Profil berhasil diperbarui!');
    })->name('customer.profile.update');

    
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate(); 
        $request->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});