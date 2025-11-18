@extends('templates.app')

@section('navbar')
    <div class="container mt-5">
        @if (Session::get('failed'))
            <div class="alert alert-danger mt-4">{{ Session::get('failed') }}</div>
        @endif
        <div class="d-flex justify-content-end gap-3">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success mt-4">{{ Session::get('success') }}</div>
        @endif
        <h2>Data Pengguna (Admin & Staff)</h2>
        <table class="table table-responsive table-bordered mt-3">
            <thead>
                <tr>
                    <th class="fw-bold"><center>#</center></th>
                    <th class="fw-bold"><center>Nama</center></th>
                    <th class="fw-bold"><center>Email</center></th>
                    <th class="fw-bold"><center>Role</center></th>
                    <th class="fw-bold"><center>Aksi</center></th>
                </tr>
            </thead>
            <tbody>

            </tbody>
            @foreach ($users as $key => $item)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['email'] }}</td>
                    <td class="text-center">
                        @if ($item['role'] === 'admin')
                            <span class="badge badge-success">{{ $item['role'] }}</span>
                        @elseif ($item['role'] === 'staff')
                            <span class="badge badge-primary">{{ $item['role'] }}</span>
                        @endif
                    </td>
                    <td class="d-flex justify-content-center gap-2">
                        <form action="{{ route('admin.users.restore', $item['id'])}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Pulihkan Data</button>
                        </form>
                        <form action="{{ route('admin.users.delete_permanent', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
