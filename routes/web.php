<?php
use App\Http\Middleware\JwtAuth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Klub;
use App\Models\Pemain;
use App\Models\Pelatih;

Route::middleware([JwtAuth::class])->group(function () {

Route::get('/dashboard', function () {

    $totalKlub = Klub::count();
    $totalPemain = Pemain::count();
    $totalPelatih = Pelatih::count();

    return view('dashboard.index', compact(
        'totalKlub',
        'totalPemain',
        'totalPelatih'
    ));

});

Route::get('/klub', function () {

    $klub = Klub::all();

    return view('klub.index', compact('klub'));

});

Route::get('/klub/create', function () {
    return view('klub.create');
});

Route::post('/klub', function (Request $request) {

    $validated = $request->validate([
        'nama_klub' => 'required|string|max:255',
        'kota' => 'required|string|max:255',
        'stadion' => 'required|string|max:255',
        'tahun_berdiri' => 'required|integer',
        'deskripsi' => 'required|string',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        $validated['foto'] = $request->file('foto')
            ->store('foto-klub', 'public');
    }

    Klub::create($validated);

    return redirect('/klub');

});

Route::put('/klub/{id}', function (Request $request, $id) {

    $klub = Klub::findOrFail($id);

    $validated = $request->validate([
        'nama_klub' => 'required|string|max:255',
        'kota' => 'required|string|max:255',
        'stadion' => 'required|string|max:255',
        'tahun_berdiri' => 'required|integer',
        'deskripsi' => 'required|string',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('foto')) {

        if ($klub->foto) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($klub->foto);
        }

        $validated['foto'] = $request->file('foto')
            ->store('foto-klub', 'public');
    }

    $klub->update($validated);

    return redirect('/klub');

});

Route::get('/klub/{id}/edit', function ($id) {

    $klub = Klub::findOrFail($id);

    return view('klub.edit', compact('klub'));

});

Route::delete('/klub/{id}', function ($id) {

    $klub = Klub::findOrFail($id);

    // Hapus foto klub dari storage
    if ($klub->foto) {
        \Illuminate\Support\Facades\Storage::disk('public')
            ->delete($klub->foto);
    }

    // Hapus data klub dari database
    $klub->delete();

    return redirect('/klub');

});

Route::get('/pemain', function () {

    $pemain = Pemain::with('klub')->get();

    return view('pemain.index', compact('pemain'));

});

Route::get('/pemain/create', function () {
    $klub = Klub::all();

    return view('pemain.create', compact('klub'));
});

Route::post('/pemain', function (Request $request) {

    $validated = $request->validate([
        'nama_pemain' => 'required|string|max:255',
        'id_klub' => 'required|exists:klubs,id_klub',
        'posisi' => 'required|string|max:100',
        'kewarganegaraan' => 'required|string|max:100',
        'nomor_punggung' => 'required|integer|min:1|max:99',
    ]);

    Pemain::create($validated);

    return redirect('/pemain');

});

Route::get('/pemain/{id}/edit', function ($id) {
    $pemain = Pemain::findOrFail($id);
    $klub = Klub::all();

    return view('pemain.edit', compact('pemain', 'klub'));
});

Route::put('/pemain/{id}', function (Request $request, $id) {
    $pemain = Pemain::findOrFail($id);

    $validated = $request->validate([
        'nama_pemain' => 'required|string|max:255',
        'id_klub' => 'required|exists:klubs,id_klub',
        'posisi' => 'required|string|max:100',
        'kewarganegaraan' => 'required|string|max:100',
        'nomor_punggung' => 'required|integer|min:1|max:99',
    ]);

    $pemain->update($validated);

    return redirect('/pemain');
});

Route::delete('/pemain/{id}', function ($id) {
    $pemain = Pemain::findOrFail($id);

    $pemain->delete();

    return redirect('/pemain');
});

Route::get('/pelatih', function () {
    $pelatih = Pelatih::with('klub')->get();

    return view('pelatih.index', compact('pelatih'));
});

Route::get('/pelatih/create', function () {
    $klub = Klub::all();

    return view('pelatih.create', compact('klub'));
});

Route::post('/pelatih', function (Request $request) {
    $validated = $request->validate([
        'nama_pelatih' => 'required|string|max:255',
        'id_klub' => 'required|exists:klubs,id_klub',
        'jabatan' => 'required|string|max:100',
        'kewarganegaraan' => 'required|string|max:100',
    ]);

    Pelatih::create($validated);

    return redirect('/pelatih');
});

Route::get('/pelatih/{id}/edit', function ($id) {
    $pelatih = Pelatih::findOrFail($id);
    $klub = Klub::all();

    return view('pelatih.edit', compact('pelatih', 'klub'));
});

Route::put('/pelatih/{id}', function (Request $request, $id) {
    $pelatih = Pelatih::findOrFail($id);

    $validated = $request->validate([
        'nama_pelatih' => 'required|string|max:255',
        'id_klub' => 'required|exists:klubs,id_klub',
        'jabatan' => 'required|string|max:100',
        'kewarganegaraan' => 'required|string|max:100',
    ]);

    $pelatih->update($validated);

    return redirect('/pelatih');
});

Route::delete('/pelatih/{id}', function ($id) {
    $pelatih = Pelatih::findOrFail($id);

    $pelatih->delete();

    return redirect('/pelatih');
    });

});

// Menampilkan halaman Register
Route::get('/register', function () {
    return view('auth.register');
});

// Menampilkan halaman Login
Route::get('/login', function () {
    return view('auth.login');
});

Route::post('/register', function (Request $request) {

    $response = Http::acceptJson()->post(
        'http://127.0.0.1:8001/api/register',
        [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'password_confirmation' => $request->password_confirmation,
        ]
    );

    if ($response->successful()) {
        return redirect('/login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

    $errors = $response->json('errors');

    if ($errors) {
        return back()->withErrors($errors)->withInput();
    }

    return back()->withErrors([
        'email' => $response->json('message', 'Registrasi gagal.')
    ])->withInput();
});

Route::post('/login', function (Request $request) {

    $response = Http::acceptJson()->post(
        'http://127.0.0.1:8001/api/login',
        [
            'email' => $request->email,
            'password' => $request->password,
        ]
    );


    if ($response->successful()) {
        $token = $response->json('token');

        session(['jwt_token' => $token]);

        return redirect('/dashboard');
    }

    return back()->withErrors([
        'email' => $response->json('message', 'Email atau password salah.')
    ])->withInput();
});

Route::post('/logout', function () {

    $token = session('jwt_token');

    if ($token) {
        Http::withToken($token)
            ->acceptJson()
            ->post('http://127.0.0.1:8001/api/logout');
    }

    session()->forget('jwt_token');

    session()->invalidate();
    session()->regenerateToken();

    return redirect('/login')
        ->with('success', 'Kamu berhasil logout.');
});
