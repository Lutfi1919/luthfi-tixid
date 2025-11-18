<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::whereIn('role', ['staff', 'admin'])->get();
        // mengirim data ke blade -> compact('namavariable)
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // (Request $request) : class yg digunakan untuk mengambil value request, form get/post
        // Validasi
        $request->validate([
            // 'name' => 'validasi
            // required : wajib di isi, min : minimal karakter
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'required|min:8',
        ], [
            // custom tulisan error
            'first_name.required' => 'Nama depan tidak boleh kosong',
            'first_name.min' => 'Nama depan harus diisi minimal 3 karakter',
            'last_name.required' => 'Nama belakang harus diisi minimal 3 karakter',
            'last_name.min' => 'Nama belakang harus diisi minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email harus diisi dengan data valid',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus diisi minimal 8 karakter',
            // 'name_input.validasi' => 'pesan'
        ]);

        // proses kirim data
        // create() : membuat data baru
        // 'column' => $request->name_input
        $createUser = User::create(attributes: [
            // . concat
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            // Hash : enkripsi data agar yg tersimpan di db karakter acak, untuk menghindari kebocoran data password
            'password' => Hash::make($request->password),
            // role diisi langsung dengan user, agar tdk mengakses admin/staff
            'role' => 'user'
        ]);

        // Menentukan perpindahan halaman
        if ($createUser) {
            // redirect() : memindahkan halaman, route() : memanggil name route, with () : mengirimkan session data, biasanya untuk notifikasi
            return redirect()->route('login')->with('ok', 'Berhasil membuat akun! silahkan login');
        } else {
            // back() : kembali ke halaman sebelumnya
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Email Harus Diisi',
            'password.required' => 'Password Harus Diisi'
        ]);
        // mengambil data yang akan dicek kecocokannya : email-pw. username-pw
        $data = $request->only( ['email', 'password']);

        // Auth -> class Authentication pada laravel yang menyimpan data session yang berhubungan dengan pengguna
        // attempt -> melakukan pengecekan data, jika sesuai maka data pengguna disimpan pada session auth
        if(Auth::attempt($data)) {
            // kalau admin ke dashboard, selain itu home
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard') -> with('success', 'Login Berhasil Dilakukan!');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.promos.index') -> with('login', 'Login Berhasil Dilakukan!');
            } else {
                return redirect()->route('home')->with('success', 'Login Berhasil Dilakukan');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal Login! Coba Lagi');
        }
    }

    public function logout()
    {
        // menghapus sesi login
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil Logout! Silahkan Login Kembali Untuk Akses Lengkap');
    }
}

