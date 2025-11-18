<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Exports\MovieExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    public function home()
    {
        // format pencarian data : where('column', 'operator', 'value')
        // jika operator ==/= operator bisa TIDAK DITULIS
        // operator yang digunakan : < kurang dari | > lebih dari | <> tidak sama dengan
        // format mengurutkan data : orderBy('column', 'DESC/ASC') -> DESC z-a/9/0, ASC a-z/0-9
        // get() : mengambil seluruh data HASIL FILTER
        // contoh penggunaan operator where('activated', '<>' ,1)
        // kalo samadengan gausah ditulis
        // kalo ngambil data yang udah difilter pake get() | kalo belom pake all() | kalo firts() : ngambil satu data dari hasil filter
        $movies = Movie::where('activated', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovie(Request $request)
    {
        // ambil data dari input name="search_movie"
        $title = $request->search_movie;
        // kalau search_movie engga kosong, cari data
        if ($title != "") {
            // operator LIKE: mencari data yang mirip/mengandung kata tertentu
            // % digunakan untuk mengaktifkan LIKE
            // %kata : mencari kata belakang
            // kata% : mencari kata depan
            // %kata% : mencari kata depan, tengah, belakang
            $movies = Movie::where('title', 'LIKE', '%'.$title.'%')->where('activated', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('activated', 1)->orderBy('created_at', 'DESC')->get();
        }

        return view('movies', compact('movies'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        // mengirim data ke blade -> compact('namavariable)
        return view('admin.movie.index', compact('movies'));

    }

    public function movieSchedules($movie_id, Request $request)
    {
        // Request $request : mengambil data dari form ataau href="?"
        $sortPrice = $request['sort-price'];
        if ($sortPrice) {
            // karena mau mengurutkan berdasarkan price yang ada di schedules, maka sorting (orderBy) disimpan di relasi with schedules
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function($q) use($sortPrice) {
                // $q : mewakilkan model schedule
                // 'schedule' => function($q) {....} : melakukan filter/menjalankan eloquent didalam relasi
                $q->orderBy('price', $sortPrice);
            }, 'schedules.cinema'])->first();
        } else {
            // mengambil relasi didalam relasi
            // relasi cinema ada di schedule ->
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
            // firts() : karna 1 data film, diambilnya satu
        }

        $searchCinema = $request['search-cinema'];
        if ($searchCinema) {
            // filter collection, ambil relasi schedules nya hanya yang cinema_id nya sesuai dengan search-cinema
            $movie->schedules = $movie->schedules->where('cinema_id', $searchCinema)->values();
        }

        $sortAlfabet = $request['sort-alfabet'];
        if ($sortAlfabet == 'ASC') {
            // ambil collection, collection : hasil dari get, first, all
            // $movie->schedules mengacu ke data relasi schedules
            // sortBy : mengurutkan collection, orderBy : mengurutkan query eloquent
            $movie->schedule = $movie->schedules->sortBy(function($schedule) {
                return $schedule->cinema->name;
            })->values();
        } elseif ($sortAlfabet == 'DESC') {
            // kalau sortAlfabet bukan ACS, berarti DESC, gunakan sortByDesc
            $movie->schedules = $movie->schedules->sortByDesc(function($schedule) {
                return $schedule->cinema->name;
            })->values();
        }

        // list untuk dropdown bioskop, data murni yang tidak difilter/sort apapun
        $listCinema = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();

        return view('schedule.detail-film', compact('movie', 'listCinema'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            // mimes => jenis file yang boleh diupload
            'poster' => 'required|mimes:jpg,jpeg,png,svg,webp,pdf',
            'description' => 'required|min:10'
        ] , [
            'title.required' => 'Judul Film Harus Diisi',
            'duration.required' => 'Durasi Film Harus Diisi',
            'genre.required' => 'Genre Film Harus Diisi',
            'director.required' => 'Sutradara Film Harus Diisi',
            'age_rating.required' => 'Usia Minimal Harus Diisi',
            'age_rating.numeric' => 'Usia Minimal Harus Diisi Dengan Angka',
            'poster.required' => 'Poster Film Harus Diisi',
            'poster.mimes' => 'Poster File Harus Berupa JPG/JPEG/PNG/SVG/WEBP/PDF',
            'description.required' => 'Deskripsi Film Harus Diisi',
        ]);

        // cek seluruh request (data dari input)
        // dd($request->all());

        // $request->file('name_input') : ambil file yang di upload
        $gambar = $request->file('poster');
        // buat nama baru, nama acak untuk membedakan tiap file. akan menjadi : abcde-poster.jpg
        // getClientOriginalExtension() : ambil extensi file
        $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
        // storeAs() : menyimpan file. format storeAs('namafolder, namafile 'visibility')
        // hasil storeAs() berupa alamat file, visibility : public/private
        $path = $gambar->storeAs("poster", $namaGambar, "public");

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            // yang disimpan di db lokasi file nya dari storeAs() -> path
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1,
        ]);

        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil Membuat Film!');
        } else {
            return redirect()->back()->with('error', 'Gagal Membuat Film! Silahkan Coba Lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::find($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            // mimes => jenis file yang boleh diupload
            'poster' => 'mimes:jpg,jpeg,png,svg,webp,pdf',
            'description' => 'required|min:10'
        ] , [
            'title.required' => 'Judul Film Harus Diisi',
            'duration.required' => 'Durasi Film Harus Diisi',
            'genre.required' => 'Genre Film Harus Diisi',
            'director.required' => 'Sutradara Film Harus Diisi',
            'age_rating.required' => 'Usia Minimal Harus Diisi',
            'age_rating.numeric' => 'Usia Minimal Harus Diisi Dengan Angka',
            'poster.mimes' => 'Poster File Harus Berupa JPG/JPEG/PNG/SVG/WEBP/PDF',
            'description.required' => 'Deskripsi Film Harus Diisi',
        ]);

        $movie = Movie::find($id);
        if ($request->file('poster')) {
            $fileSebelumnya = storage_path("app/public/" . $movie['poster']);

            if (file_exists($fileSebelumnya)) {
                // unlink() = hapus
                unlink($fileSebelumnya);
            }

            // $request->file('name_input') : ambil file yang di upload
            $gambar = $request->file('poster');
            // buat nama baru, nama acak untuk membedakan tiap file. akan menjadi : abcde-poster.jpg
            // getClientOriginalExtension() : ambil extensi file
            $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
            // storeAs() : menyimpan file. format storeAs('namafolder, namafile 'visibility')
            // hasil storeAs() berupa alamat file, visibility : public/private
            $path = $gambar->storeAs("poster", $namaGambar, "public");
        }

        // cek seluruh request (data dari input)
        // dd($request->all());

        $updateData = Movie::where('id',$id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            // yang disimpan di db lokasi file nya dari storeAs() -> path
            // ?? ternary : (if, jika ada ambil) ?? (else, jika gaada ambil yang di else)
            // kalau $path ada file baru, ambil. kalau gaada ambil yang di data $movie sebelumnya
            'poster' => $path ?? $movie['poster'],
            'description' => $request->description,
            'activated' => 1,
        ]);

        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil Ubah Film!');
        } else {
            return redirect()->back()->with('error', 'Gagal Membuat Film! Silahkan Coba Lagi');
        }
    }

    public function update_status($id)
    {
        $movie = Movie::findOrFail($id);

        $movie->update([
            'activated' => $movie->activated ? 0 : 1
        ]);

        if ($movie) {
            return redirect()->route('admin.movies.index')->with('success', 'Status Film Berhasil Diubah!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan Coba Lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deleteData = Movie::where('id', $id)->delete();

        if ($deleteData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil Menghapus Data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan Coba Lagi');
        }
    }

    public function export()
    {
        return Excel::download(new MovieExport, 'movie.xlsx');
    }

    public function trash()
    {
        $movies = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movies'));
    }

    public function restore($id)
    {
        $movies = Movie::onlyTrashed()->findOrFail($id);
        $movies->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil memulihkan data!');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->findOrFail($id);
        $photo_path = storage_path("app/public/" . $movie['poster']);

        if (file_exists($photo_path)) {
            unlink($photo_path);
        }
        $movie->forceDelete();

        return redirect()->route('admin.movies.index')->with('success', 'Berhasil menghapus data selamanya!');
    }

    public function dataForDatatables()
    {
        // siapkan query eloquent dari model Movie
        $movies = Movie::query();
        // DataTables::of($movies) : Menyiapkan data untuk DataTables, data diambil dari $movies
        return DataTables::of($movies)
        ->addIndexColumn() // memberikan nomor 1,2 dst di column table
        // addColumn() : menambahkan data selain dari table movies, digunakan untuk button aksi dan data yang perlu di manipulasi
        ->addColumn('imgPoster', function($data) {
            $urlImg = asset('storage') . "/" . $data['poster'];
            // menambahkan data baru bernama imgPoster dengan hasil tag img yang link nya udah nyambung ke storage."' untuk konten ke variable
            return '<img src="'. $urlImg .'" width="150">';
        })->addColumn('activedBadge', function($data) {
            // membuat data activedBadge yang akan mengembalikan badge sesuai warna sesuai status
            if ($data->activated == 1) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-secondary">Non-Aktif</span>';
            }
        })->addColumn('buttons', function($data) {
            $jsonData = e(json_encode($data));
            $btnDetail = '<button class="btn btn-secondary" onclick="showModal('. $jsonData .')">Detail</button>';
            $btnEdit = '<a href="' . route('admin.movies.edit', $data['id']) . '" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="' . route('admin.movies.delete', $data['id']) . '" method="POST">' .
                            csrf_field() .
                            method_field('DELETE') .
                            '<button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            $btnNonAktif = '';
            if ($data->activated == 1) {
                $btnNonAktif = '<form action="' . route('admin.movies.update_status', $data['id']) . '" method="POST">' .
                                    csrf_field() .
                                    method_field('PATCH') .
                                    '<button type="submit" class="btn btn-warning">Non-Aktif</button>
                                </form>';
            } else {
                $btnNonAktif = '<form action="' . route('admin.movies.update_status', $data['id']) . '" method="POST">' .
                                    csrf_field() .
                                    method_field('PATCH') .
                                    '<button type="submit" class="btn btn-success">Aktif-Kan</button>
                                </form>';
            }
            return '<div class="d-flex justify-content-center gap-2">' . $btnDetail . $btnDelete . $btnEdit . $btnNonAktif . '</div>';
        })
        // rawColumn([]) : mendaftarkan column yang ingin dibuat di addColumn
        ->rawColumns(['imgPoster', 'activedBadge', 'buttons'])
        ->make(true); // mengubah query menjadi JSON (Format yg bisa dibaca datatables)
    }

    public function dataChart()
    {
        $movieActive = Movie::where('activated', 1)->count();
        $movieNonActive = Movie::where('activated', 0)->count();

        $labels = ['Film Aktif', 'Film Non-Aktif'];
        $data = [$movieActive, $movieNonActive];

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
}
