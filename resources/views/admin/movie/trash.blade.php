@extends('templates.app')

@section('navbar')
    <div class="container my-5 text-end">
        <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
    @if (Session::get('success'))
        <div class="container mt-3 alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <h5 class="mt-3 container">Data SAMPAH : Data Film</h5>
    <table class="table table-bordered container">
        <tr>
            <th class="fw-bold"><center>#</center></th>
            <th class="fw-bold"><center>Poster</center></th>
            <th class="fw-bold"><center>Judul Film</center></th>
            <th class="fw-bold"><center>Status</center></th>
            <th class="fw-bold"><center>Aksi</center></th>
        </tr>
        @foreach ($movies as $key => $movie)
            <tr>
                <td><center>{{ $key+1 }}</center></td>
                <td><center>
                    <img src="{{ asset('storage/' . $movie['poster']) }}" width="120" alt="Gambar Poster">
                </center></td>
                <td>{{ $movie['title'] }}</td>
                <td><center>
                    @if ( $movie['activated'] == 1)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-warning">Non Aktif</span>
                    @endif
                </center></td>
                <td class="d-flex justify-content-center gap-2">
                    <form action="{{ route('admin.movies.restore', $movie['id'])}}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">Pulihkan Data</button>
                    </form>
                    <form action="{{ route('admin.movies.delete_permanent', $movie['id']) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus Permanen</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

@endsection
