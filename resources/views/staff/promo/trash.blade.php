@extends('templates.app')

@section('navbar')
    <div class="container mt-5">
        <div class="container my-5 text-end">
            <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success mt-4">{{ Session::get('success') }}</div>
        @elseif (Session::get('failed'))
            <div class="alert alert-danger mt-4">{{ Session::get('failed') }}</div>
        @endif
        <h5>Data SAMPAH : Data Promo</h5>
        <table class="table table-responsive table-bordered mt-3">
            <tr>
                <th class="fw-bold">#</th>
                <th class="fw-bold">Kode Promo</th>
                <th class="fw-bold">Total Potongan</th>
                <th class="fw-bold">Status</th>
                <th class="fw-bold"><center>Aksi</center></th>
            </tr>
            @foreach ($promos as $key => $promo)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $promo['promo_code'] }}</td>
                <td>
                    @if ($promo['type'] == 'percent' && $promo['discount'] <= 100)
                        <span>{{ $promo['discount'] }}%</span>
                    @elseif ($promo['type'] == 'rupiah')
                        <span>Rp. {{ number_format($promo->discount, 0, ',', '.') }}</span>
                    @endif
                </td>
                <td><center>
                    @if ( $promo['activated'] == 1)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-warning">Non Aktif</span>
                    @endif
                </center></td>
                <td class="d-flex justify-content-center gap-2">
                    <form action="{{ route('staff.promos.restore', $promo['id'])}}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">Kembalikan</button>
                    </form>
                    <form action="{{ route('staff.promos.delete_permanent', $promo['id']) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus Selamanya</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
@endsection
