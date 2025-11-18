<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Exports\CinemaExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // mengambil data dari model
        // all() -> mengambil semua data di model Cinema / table cinemas
        $cinemas = Cinema::all();
        // mengirim data ke blade -> compact('namavariable)
        return view('admin.cinemas.index', compact('cinemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinemas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama Bioskop Harus Diisi',
            'location.required' => 'Nama Lokasi Harus Diisi',
            'location.min' => 'Lokasi Bioskop Harus Diisi Minimal 10 Karakter',
        ]);

        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil Membuat Data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silahkan Coba Lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // $id : mengambil data dari {id} routenya
        // find($id) mencari data cinemayg id nya sesuai dengan isi $id
        $cinema = Cinema::find($id);
        return view('admin.cinemas.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cinema $cinema, $id)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama Bioskop Harus Diisi',
            'name.min' => 'Nama Bioskop Harus Diisi Minimal 3 Karakter',
            'location.required' => 'Nama Lokasi Harus Diisi',
            'location.min' => 'Lokasi Bioskop Harus Diisi Minimal 10 Karakter',
        ]);
        // Kirim Data
        // where('id', $id) : mencari data cinema yg id nya sesuai dengan isi $id
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        // Perpindahan Halaman
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil Mengubah Data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan Coba Lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cinema $cinema, $id)
    {
        $deleteData = Cinema::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil Menghapus Data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan Coba Lagi');
        }
    }

    public function export()
    {
        return Excel::download(new CinemaExport, 'cinema.xlsx');
    }

    public function trash()
    {
        $cinemas = Cinema::onlyTrashed()->get();
        return view('admin.cinemas.trash', compact('cinemas'));
    }

    public function restore($id)
    {
        $cinemas = Cinema::onlyTrashed()->find($id);
        $cinemas->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $cinemas = Cinema::onlyTrashed()->find($id);
        $cinemas->forceDelete();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data untuk selamanya!');
    }

    public function dataForDatatables()
    {
        $cinemas = Cinema::query();
        return DataTables::of($cinemas)
        ->addIndexColumn()
        ->addColumn('buttons', function($data) {
            $btnEdit = '<a href="' . route('admin.cinemas.edit', $data['id']) . '" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="' . route('admin.cinemas.delete', $data['id']) . '" method="POST">' .
                            csrf_field() .
                            method_field('DELETE') .
                            '<button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            return '<div class="d-flex justify-content-center gap-2">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['buttons'])
        ->make(true);
    }

    public function listCinema()
    {
        $cinemas = Cinema::all();
        return view( 'schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        // whereHas ('namarelasi', function($q) {....} : argumen 1 (nama relasi) wajib, argumen 2 (func untuk filter pada relasi) optional)
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q) {
            $q->where('activated', 1);
        })->get();
        return view('schedule.cinema-schedule', compact('schedules'));
    }
}
