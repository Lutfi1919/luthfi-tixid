<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use App\Exports\PromoExport;
use Maatwebsite\Excel\Facades\Excel;
use Termwind\Components\Span;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|min:3',
            'discount' => 'required',
            'type' => 'required'
        ], [
            'promo_code.required' => 'Kode Promo Harus Diisi!',
            'promo_code.min' => 'Kode Promo Harus Diisi Minimal 3 Karakter!',
            'discount' => 'Jumlah Potongan Harus Diisi!',
            'type' => 'Harus Memilih Tipe Promo!',
        ]);

        if ($request->type === 'percent' && $request->discount > 100) {
            return redirect()->back()->withErrors(['discount' => 'Jika Memilih Persen, Potongan Tidak Boleh Lebih Dari 100.'])->withInput();
        } elseif ($request->type === 'rupiah' && $request->discount < 1000) {
            return redirect()->back()->withErrors(['discount' => 'Jika Memilih Rupiah, Potongan Tidak Boleh Kurang Dari 1000.'])->withInput();
        }

        $createData = Promo::create([
            'promo_code' => $request->promo_code,
            'discount' => $request->discount,
            'type' => $request->type,
        ]);


        if ($createData) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil Membuat Promo!');
        } else {
            return redirect()->back()->with('error', 'Gagal Membuat Promo! silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $promos = Promo::find($id);
        return view('staff.promo.edit', compact('promos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Promo $promo, $id)
    {
        $request->validate([
            'promo_code' => 'required',
            'discount' => 'required|integer',
            'type' => 'required|in:percent,rupiah'
        ], [
            'promo_code.required' => 'Kode Promo Harus Diisi!',
            'discount.required' => 'Total Potongan Harus Diisi!',
            'type.required' => 'Harus Memilih Tipe Promo!'
        ]);

        if ($request->type === 'percent' && $request->discount > 100) {
            return redirect()->back()->withErrors(['discount' => 'Jika Memilih Persen, Potongan Tidak Boleh Lebih Dari 100.'])->withInput();
        } elseif ($request->type === 'rupiah' && $request->discount < 1000) {
            return redirect()->back()->withErrors(['discount' => 'Jika Memilih Rupiah, Potongan Tidak Boleh Kurang Dari 1000.'])->withInput();
        }

        $updateData = Promo::where('id', $id)->update([
            'promo_code' => $request->promo_code,
            'discount' => $request->discount,
            'type' => $request->type,
        ]);

        if ($updateData) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil Mengubah Data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan Coba Lagi');
        }
    }

    public function update_status($id)
    {
        $movie = Promo::findOrFail($id);

        $movie->update([
            'activated' => $movie->activated ? 0 : 1
        ]);

        if ($movie) {
            return redirect()->route('staff.promos.index')->with('success', 'Status Film Berhasil Diubah!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan Coba Lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Promo $promo, $id)
    {
        $deleteData = Promo::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil Menghapus Promo!');
        } else {
            return redirect()->back()->with('failed', 'Gagal Menghapus Promo! Silahkan Coba Lagi');
        }
    }

    public function export()
    {
        return Excel::download(new PromoExport, 'promo.xlsx');
    }

    public function trash()
    {
        $promos = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promos'));

    }

    public function restore($id)
    {
        $promos = Promo::onlyTrashed()->find($id);
        $promos->restore();
        return redirect()->route('staff.promos.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $promos = Promo::onlyTrashed()->find($id);
        $promos->forceDelete();
        return redirect()->route('staff.promos.index')->with('success', 'Berhasil menghapus data untuk selamanya!');
    }

    public function dataForDatatables()
    {
        $promos = Promo::query();
        return DataTables::of($promos)
        ->addIndexColumn()
        ->addColumn('total', function($data){
            $total = '';
            if ($data['type'] == 'percent' && $data['discount'] <= 100) {
                $total .= '<span>' . $data['discount'] . '%</span>';
            } elseif ($data['type'] == 'rupiah') {
                $total .= '<span>Rp.' . number_format($data['discount'], 0, ',', '.') . '</span>';
            }
            return $total;
        })
        ->addColumn('activedBadge', function($data) {
            if ($data->activated == 1) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-warning">Non-Aktif</span>';
            }
        })
        ->addColumn('buttons', function($data) {
            $btnEdit = '<a href="' . route('staff.promos.edit', $data['id']) . '" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="' . route('staff.promos.delete', $data['id']) . '" method="POST">' .
                            csrf_field() .
                            method_field('DELETE') .
                            '<button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            $btnNonAktif = '';
            if ($data->activated == 1) {
                $btnNonAktif = '<form action="' . route('staff.promos.update_status', $data['id']) . '" method="POST">' .
                                    csrf_field() .
                                    method_field('PATCH') .
                                    '<button type="submit" class="btn btn-warning">Non-Aktif</button>
                                </form>';
            } else {
                $btnNonAktif = '<form action="' . route('staff.promos.update_status', $data['id']) . '" method="POST">' .
                                    csrf_field() .
                                    method_field('PATCH') .
                                    '<button type="submit" class="btn btn-success">Aktif-Kan</button>
                                </form>';
            }
            return '<div class="d-flex justify-content-center gap-2">' . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        ->rawColumns(['total', 'activedBadge', 'buttons'])
        ->make(true);
    }
}
