<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Facades\Auth;
use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|min:8',
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'name.min' => 'Nama harus diisi minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.unique' => 'Email Sudah Terdaftar',
            'email.email' => 'Email harus diisi dengan data valid',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus diisi minimal 8 karakter',
        ]);

        $createStaff = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff'
        ]);

        if ($createStaff) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil Membuat Data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $staff = User::find($id);
        return view('admin.users.edit', compact('staff'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email:dns',
        ], [
            'name.required' => 'Nama Harus Diisi',
            'name.min' => 'Nama Harus Diisi Minimal 3 Karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email harus diisi dengan data valid',
        ]);

        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($updateData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil Mengubah Data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan Coba Lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user, $id)
    {
        $deleteData = User::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil Menghapus Data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan Coba Lagi');
        }
    }

    public function export()
    {
        return Excel::download(new UserExport, 'user.xlsx');
    }

    public function trash()
    {
        $users = User::onlyTrashed()->get();
        return view('admin.users.trash', compact('users'));
    }

    public function restore($id)
    {
        $promos = User::onlyTrashed()->find($id);
        $promos->restore();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $promos = User::onlyTrashed()->find($id);
        $promos->forceDelete();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil menghapus data untuk selamanya!');
    }

    public function dataForDatatables()
    {
        $users = User::query();
        return DataTables::of($users)
        ->addIndexColumn()
        ->addColumn('roleBadge', function($data){
            if ($data->role == 'admin') {
                return '<span class="badge badge-success">' . $data['role'] . '</span>';
            } else {
                return '<span class="badge badge-primary">' . $data['role'] . '</span>';
            }
        })
        ->addColumn('buttons', function($data) {
            $btnEdit = '<a href="' . route('admin.users.edit', $data['id']) . '" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="' . route('admin.users.delete', $data['id']) . '" method="POST">' .
                            csrf_field() .
                            method_field('DELETE') .
                            '<button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            return '<div class="d-flex justify-content-center gap-2">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['roleBadge', 'buttons'])
        ->make(true);
    }
}
