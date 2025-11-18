@extends('templates.app')

@section('navbar')

<div class="container my-5">
    @if (Session::get('success'))
        <div class="alert alert-success mt-4">{{ Session::get('success') }}</div>
    @elseif (Session::get('failed'))
        <div class="alert alert-danger mt-4">{{ Session::get('failed') }}</div>
    @endif
    <div class="d-flex justify-content-end gap-2">
        {{-- karan modal isi tidak akan berubah, munculkan dengan bootstrap --}}
        <a href="{{ route('staff.schedules.trash') }}" class="btn btn-secondary">Data Sampah</a>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Data</button>
        <a href="{{ route('staff.schedules.export') }}" class="btn btn-primary">Export Data</a>
    </div>
    <h3 class="my-3">Data Jadwal Tayangan</h3>
    <table class="table table-bordered" id="schedulesTable">
        <thead>
            <tr>
                <th class="fw-bold">#</th>
                <th class="fw-bold">Nama Bioskop</th>
                <th class="fw-bold">Judul Film</th>
                <th class="fw-bold">Harga</th>
                <th class="fw-bold">Jam Tayang</th>
                <th class="fw-bold">Aksi</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
        {{-- @foreach ($schedules as $key => $schedule)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $schedule['cinema']['name']}}</td>
                <td>{{ $schedule['movie']['title']}}</td>
                <td>Rp. {{ number_format($schedule['price'], 0, ',', '.')}}</td>
                <td>
                    <ul>
                        karena hours bentuknya array, jadi pake loop
                        @foreach ($schedule['hours'] as $hours)
                            bentuk array item : ['09:00','10:00'] jdi hours langsung terisi datanya
                            <li>{{ $hours }}</li>
                        @endforeach
                    </ul>
                </td>
                <td class="d-flex justify-content-center gap-2">
                    <a href="{{ route('staff.schedules.edit', $schedule->id) }}" class="btn btn-primary">Edit</a>
                    <form action="{{ route('staff.schedules.delete', $schedule['id']) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach --}}

    </table>
    <div class="modal fade mt-5" id="modalAdd" tabindex="-1" aria-labelledby="modalAddLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('staff.schedules.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="cinema_id" class="col-form-label">Bioskop: </label>
                            <select name="cinema_id" id="cinema_id" class="form-select @error('cinema_id') is-invalid @enderror">
                                <option disabled hidden selected>Pilih Bioskop</option>
                                 @foreach ($cinemas as $cinema)
                                {{-- jumlah opsi select sesuai data cinemas --}}
                                {{-- FK cinema_id menyimpan id jadi value ['id'] tapi munculkan ['name'] nya --}}
                                <option value="{{ $cinema['id'] }}">{{ $cinema['name'] }}</option>
                                @endforeach
                            </select>
                            @error('cinema_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="movie_id" class="col-form-label">Film: </label>
                            <select name="movie_id" id="movie_id" class="form-select @error('movie_id') is-invalid @enderror">
                                <option disabled hidden selected>Pilih Film</option>
                                @foreach ($movies as $movie)
                                {{-- jumlah opsi select sesuai data cinemas --}}
                                {{-- FK cinema_id menyimpan id jadi value ['id'] tapi munculkan ['name'] nya --}}
                                <option value="{{ $movie['id'] }}">{{ $movie['title'] }}</option>
                                @endforeach
                            </select>
                            @error('movie_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Harga: </label>
                            <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" >
                            @error('price')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="hours" class="form-label">Jam Tayang: </label>
                            @if ($errors->has('hours.*'))
                                {{-- ambil keterangan error pada item pertama --}}
                                <small class="text-danger"> {{ $errors->first('hours.*')}}</small>
                            @endif
                            <input type="time" name="hours[]" id="hours" class="form-control @if ($errors->has('hours.*')) is-invalid @endif">
                            {{-- akan diisi input tambahan dari JS --}}
                            <div id="additionalInput"></div>
                            <span class="text-primary my-3" style="cursor: pointer" onclick="addInput()">+ Tambah Input Jam</span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
    <script>
        $(function() {
            $('#schedulesTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('staff.schedules.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    { data: 'cinemaName', name: 'cinemaName', orderable: true, searchable: true},
                    { data: 'movieName', name: 'movieName', orderable: true, searchable: true},
                    { data: 'price', name: 'price', orderable: true, searchable: true},
                    { data: 'hours', name: 'hours', orderable: true, searchable: true},
                    { data: 'buttons', name: 'buttons', orderable: false, searchable: false},
                ]
            })
        });
    </script>

    <script>
        function addInput() {
            let content = `<input type="time" name="hours[]" id="hours" class="form-control my-2">`;
            // ambil wadah
            let wrap = document.querySelector('#additionalInput');
            // simpan konten, tp gunakan += agar konten terus bertambah bukan mengubah
            wrap.innerHTML += content;
        }
    </script>
    {{-- pengkondisian php cek error, jika terjadi err apapun : $errors->any() --}}
    @if ($errors->any())
        <script>
            // panggil modal
            let modalAdd = document.querySelector("#modalAdd");
            // munculkan modal lagi, lewat JS
            new bootstrap.Modal(modalAdd).show();
        </script>
    @endif
@endpush
