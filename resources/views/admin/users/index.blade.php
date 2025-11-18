@extends('templates.app')

@section('navbar')
    <div class="container mt-5">
        @if (Session::get('failed'))
            <div class="alert alert-danger mt-4">{{ Session::get('failed') }}</div>
        @endif
        <div class="d-flex justify-content-end gap-3">
            <a href="{{ route('admin.users.trash') }}" class="btn btn-secondary">Data Sampah</a>
            <a href="{{ route('admin.users.create')}}" class="btn btn-success">Tambah Data</a>
            <a href="{{ route('admin.users.export')}}" class="btn btn-primary">Export Data</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success mt-4">{{ Session::get('success') }}</div>
        @endif
        <h2>Data Pengguna (Admin & Staff)</h2>
        <table class="table table-responsive table-bordered mt-3" id="usersTable">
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
            {{-- karna all() banyak data maka akan berbentuk array, munculinnya gunakan foreach --}}
            {{-- $cinemas dari compact --}}
            {{-- key = indexnya item = isinya --}}
            {{-- @foreach ($users as $key => $item)
                <tr>
                    munculin 1,2,3 dari $key (index) yg mulainya dari 0 biar dari 1 di tambah +1
                    <td>{{ $key+1 }}</td>
                    mengambil data $var['field']
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['email'] }}</td>
                    <td class="text-center">
                        @if ($item['role'] === 'admin')
                            <span class="badge badge-success">{{ $item['role'] }}</span>
                        @elseif ($item['role'] === 'staff')
                            <span class="badge badge-primary">{{ $item['role'] }}</span>
                        @endif
                    </td>
                    <td class="d-flex justify-content-center">
                        <a href="{{ route('admin.users.edit', $item->id) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('admin.users.delete', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger ms-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach --}}
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function () {
            $('#usersTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.users.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    { data: 'name', name: 'name', orderable: true, searchable: true},
                    { data: 'email', name: 'email', orderable: true, searchable: true},
                    { data: 'roleBadge', name: 'roleBadge', orderable: true, searchable: true},
                    { data: 'buttons', name: 'buttons', orderable: false, searchable: false},
                ]
            })
        });
    </script>
@endpush
