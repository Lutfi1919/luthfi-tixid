@extends('templates.app')

@section('navbar')
    <div class="container mt-5 mb-5">
        @if (Session::get('failed'))
            <div class="alert alert-danger mt-4">{{ Session::get('failed') }}</div>
        @endif
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.cinemas.trash')}}" class="btn btn-secondary">Data Sampah</a>
            <a href="{{ route('admin.cinemas.create')}}" class="btn btn-success">Tambah Data</a>
            <a href="{{ route('admin.cinemas.export')}}" class="btn btn-primary">Export Data</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success mt-4">{{ Session::get('success') }}</div>
        @endif
        <table class="table table-responsive table-bordered" id="cinemaTable">
            <thead>
                <tr>
                    <th class="fw-bold text-center">#</th>
                    <th class="fw-bold text-center">Nama Bioskop</th>
                    <th class="fw-bold text-center">Lokasi</th>
                    <th class="fw-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
            {{-- karna all() banyak data maka akan berbentuk array, munculinnya gunakan foreach --}}
            {{-- $cinemas dari compact --}}
            {{-- key = indexnya item = isinya --}}
            {{-- @foreach ($cinemas as $key => $item)
                <tr>
                    munculin 1,2,3 dari $key (index) yg mulainya dari 0 biar dari 1 di tambah +1
                    <td>{{ $key+1 }}</td>
                    mengambil data $var['field']
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['location'] }}</td>
                    <td class="d-flex justify-content-center">
                        <a href="{{ route('admin.cinemas.edit', $item->id)}}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('admin.cinemas.delete', $item->id) }}" method="POST">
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
        $(function() {
            $('#cinemaTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.cinemas.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    { data: 'name', name: 'name', orderable: true, searchable: true},
                    { data: 'location', name: 'location', orderable: true, searchable: true},
                    { data: 'buttons', name: 'buttons', orderable: false, searchable: false},
                ]
            })
        });
    </script>
@endpush
