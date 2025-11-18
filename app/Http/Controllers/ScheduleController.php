<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Movie;
use App\Exports\ScheduleExport;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();

        // with() : mengambil data detail dari relasi, tidak hanya idnya
        // isinya didalam with diambil dari nama fungsi relasi di model
        $schedules = Schedule::with(['cinema', 'movie'])->get();
        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            // validasi item array (.) validasi index ke berapa pun (*)
            'hours.*' => 'required|date_format:H:i',
        ] , [
            'cinema_id.required' => 'Bioskop harus dipilih',
            'movie_id.required' => 'Film harus dipilih',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam Tayang harus diisi minimal satu data',
            'hours.*.date_format' => 'Jam Tayang harus diisi dengan jam:menit',
        ]);

        // pengecekan data berdasarkan cinema_id dan movie_id lalu ambil hoursnya                                                    // value : ngambil satu
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        // jika data blm ada $hours akan NULL, agar tetap array gunakan ternary
        // jika $hours ada isinya ambil, kalau NULL buat array kosong
        $hoursBefore = $hours ?? [];
        $mergeHours = array_merge($hoursBefore, $request->hours);
        // hilangkan jam yang dupllikat, gunakan array ini untuk database
        $newHours = array_unique($mergeHours);

        // updateOrCreate() : jika cinema_id dan movie_id uda ada di schedule (UPDATE) kalau gaada (CREATE)
        $createData = Schedule::updateOrCreate([
            // mencari data
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ],[
            // update ini
            'price' => $request->price,
            'hours' => $newHours,
        ]);

        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menambahkan data');
        } else {
            return redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i',
        ], [
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam Tayang harus diisi minimal satu data',
            'hours.*.date_format' => 'Jam Tayang harus diisi dengan jam:menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => array_unique($request->hours),
        ]);

        if ($updateData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Mengubah Data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan Coba Lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Menghapus Data!');
    }

    public function trash()
    {
        // onlyTrashed() : mengambil data yang sudah dihapus, yg deleted_at di phpmyadmin nya ada isi tanggal, hanya filter tetap gunakan get()/first() untuk mengambilnya
        $schedules = Schedule::onlyTrashed()->with(['cinema', 'movie'])->get();
        return view('staff.schedule.trash', compact('schedules'));
    }

    public function restore($id)
    {
        // sebelum dicari, difilter dulu diakses hayna yang sudah dihapus
        $schedule = Schedule::onlyTrashed()->find($id);
        // restore() : mengembalikam data ke blm dihapus
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        // forceDelete() : Hapus selamanya dari database
        $schedule->forceDelete();
        return redirect()->back()->with('success', 'Berhasil mengembalikan data!');
    }

    public function export()
    {
        return Excel::download(new ScheduleExport, 'schedule.xlsx');
    }

    public function dataForDatatables()
    {
        $schedules = Schedule::query()->with(['cinema','movie'])->get();
        return DataTables::of($schedules)
        ->addIndexColumn()
        ->addColumn('cinemaName', function($data){
            return $data['cinema']['name'];
        })
        ->addColumn('movieName', function($data) {
            return $data['movie']['title'];
        })
        ->addColumn('price', function($data) {
            return 'Rp.' . number_format( $data['price'], 0, ',', '.');
        })
        ->addColumn('hours', function($data) {
            $list = '';
            foreach ($data['hours'] as $hours) {
                $list .= '<li>' . $hours . '</li>';
            }
            return '<ul>' . $list . '</ul>';
        })
        ->addColumn('buttons', function($data) {
            $btnEdit = '<a href="' . route('staff.schedules.edit', $data['id']) . '" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="' . route('staff.schedules.delete', $data['id']) . '" method="POST">' .
                            csrf_field() .
                            method_field('DELETE') .
                            '<button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            return '<div class="d-flex justify-content-center gap-2">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['cinemaName', 'movieName', 'price', 'hours', 'buttons'])
        ->make(true);
    }
}
