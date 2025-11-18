@extends('templates.app')

@section('navbar')
    <div class="container mt-5">
        <div class="container my-5 text-end">
            <a href="{{ route('staff.promos.trash') }}" class="btn btn-secondary">Data Sampah</a>
            <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah Data</a>
            <a href="{{ route('staff.promos.export') }}" class="btn btn-primary">Export Data<i class="ms-2 fa-solid fa-file-excel"></i></a>
        </div>
        @if (Session::get('login'))
            <div class="alert alert-success">
                {{ Session::get('login')}}, <b>Selamat Datang {{ Auth::user()->name }}</b>
            </div>
        @endif
        @if (Session::get('success'))
            <div class="alert alert-success mt-4">{{ Session::get('success') }}</div>
        @elseif (Session::get('failed'))
            <div class="alert alert-danger mt-4">{{ Session::get('failed') }}</div>
        @endif
        <h5>Data Promo</h5>
        <table class="table table-responsive table-bordered mt-3" id="promosTable">
            <thead>
                <tr>
                    <th class="fw-bold">#</th>
                    <th class="fw-bold">Kode Promo</th>
                    <th class="fw-bold">Total Potongan</th>
                    <th class="fw-bold">Status</th>
                    <th class="fw-bold"><center>Aksi</center></th>
                </tr>
            </thead>
            <tbody>

            </tbody>
            {{-- @foreach ($promos as $key => $item)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $item['promo_code'] }}</td>
                <td>
                    @if ($item['type'] == 'percent' && $item['discount'] <= 100)
                        <span>{{ $item['discount'] }}%</span>
                    @elseif ($item['type'] == 'rupiah')
                        <span>Rp. {{ number_format($item->discount, 0, ',', '.') }}</span>
                    @endif
                </td>
                <td><center>
                    @if ( $item['activated'] == 1)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-warning">Non Aktif</span>
                    @endif
                </center></td>
                <td class="d-flex justify-content-center gap-2">
                    <a href="{{ route('staff.promos.edit', $item->id)}}" class="btn btn-primary">Edit</a>
                    <form action="{{ route('staff.promos.delete', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                    <form action="{{ route('staff.promos.update_status', $item->id)}}" method="POST">
                        @csrf
                        @method('PATCH')
                        @if ($item['activated'] == 1)
                            <button type="submit" class="btn btn-warning">Non-Aktifkan Promo</button>
                        @else
                            <button type="submit" class="btn btn-success">Aktifkan Promo</button>
                        @endif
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
            $('#promosTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('staff.promos.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    { data: 'promo_code', name: 'promo_code', orderable: true, searchable: true},
                    { data: 'total', name: 'total', orderable: true, searchable: true},
                    { data: 'discount', name: 'discount', visible: false, searchable: true},
                    { data: 'activedBadge', name: 'activedBadge', orderable: true, searchable: true},
                    { data: 'buttons', name: 'buttons', orderable: false, searchable: false},
                ]
            })
        });
    </script>
@endpush
