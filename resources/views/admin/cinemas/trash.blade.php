@extends('templates.app')

@section('navbar')
    <div class="container mt-5">
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.cinemas.index')}}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success mt-4">{{ Session::get('success') }}</div>
        @endif
        <table class="table table-responsive table-bordered mt-5">
            <tr>
                <th class="fw-bold">#</th>
                <th class="fw-bold">Nama Bioskop</th>
                <th class="fw-bold">Lokasi</th>
                <th class="fw-bold">Aksi</th>
            </tr>
            @foreach ($cinemas as $key => $cinema)
                <tr>
                    {{-- munculin 1,2,3 dari $key (index) yg mulainya dari 0 biar dari 1 di tambah +1--}}
                    <td>{{ $key+1 }}</td>
                    {{-- mengambil data $var['field'] --}}
                    <td>{{ $cinema['name'] }}</td>
                    <td>{{ $cinema['location'] }}</td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('admin.cinemas.restore', $cinema['id']) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.cinemas.delete_permanent', $cinema['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger ms-2">Hapus permanent</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
