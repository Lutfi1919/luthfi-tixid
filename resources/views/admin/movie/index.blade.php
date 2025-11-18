@extends('templates.app')

@section('navbar')
    <div class="container my-5 text-end">
        <a href="{{ route('admin.movies.trash') }}" class="btn btn-secondary">Data Sampah</a>
        <a href="{{ route('admin.movies.create') }}" class="btn btn-success">Tambah Data</a>
        <a href="{{ route('admin.movies.export') }}" class="btn btn-primary">Export Data</a>
    </div>
    @if (Session::get('success'))
        <div class="container mt-3 alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <div class="container">
        <h5 class="mt-3 ">Data Film</h5>
        <table class="table table-bordered" id="movieTable">
            <thead>
                <tr>
                    <th class="fw-bold"><center>#</center></th>
                    <th class="fw-bold"><center>Poster</center></th>
                    <th class="fw-bold"><center>Judul Film</center></th>
                    <th class="fw-bold"><center>Status</center></th>
                    <th class="fw-bold"><center>Aksi</center></th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div class="modal fade mt-5" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalDetailJudul"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalDetailBody">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            // $ memanggil jquery JS
            // membuat tampilan datatable di id="movieTable"
            $('#movieTable').DataTable({
                destroy: true,
                // memberi tanda load pas lagi memproses controller
                processing: true,
                // data yang disajikan di proses dicontroller (server side)
                serverSide: true,
                // route untuk menuju controller yg memproses datatable
                ajax: "{{ route('admin.movies.datatables') }}",
                // menentukan urutan tanda
                columns: [
                    // {data : namaDataAtauNamaColumn, name : namaDataAtauNamaColumn, orderable: TRUE/FALSE, searchable: TRUE/FALSE }
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    { data: 'imgPoster', name: 'imgPoster', orderable: false, searchable: false},
                    { data: 'title', name: 'title', orderable: true, searchable: true},
                    { data: 'activedBadge', name: 'activedBadge', orderable: true, searchable: true},
                    { data: 'buttons', name: 'buttons', orderable: false, searchable: false},
                ]
            })
        });
    </script>
    <script>
        function showModal(item) {
            // kurawal 2 kali = akses kodingan php
            // asset itu ngakses folder public
            let image = "{{ asset('storage') }}" + "/" + item.poster;


            // kurawal 1 kali = akses kodingan JS
            let content = `
            <img src="${image}" width="120" class="d-block mx-auto my-2">
            <ul>
                <li>Judul Film : ${item.title}</li>
                <li>Durasi Film : ${item.duration}</li>
                <li>Genre Film : ${item.genre}</li>
                <li>Sutradara : ${item.director}</li>
                <li>Usia Minimal : <span class="badge badge-danger">${item.age_rating}</span></li>
                <li>Sinopsis : ${item.description}</li>
            </ul>
            `;
            let judul = `<h1 class="modal-title fs-5">${item.title}</h1>`;


            // panggil element HTML yang akan diisi konten diatas : document.queryselector()
            let modalDetailBody = document.querySelector("#modalDetailBody");

            modalDetailBody.innerHTML = content;

            let modalDetailJudul = document.querySelector("#modalDetailJudul")

            modalDetailJudul.innerHTML = judul;

            // isi konten HTML : innerHTML
            // panggil element HTML bagian modal
            let modalDetail = document.querySelector("#modalDetail");
            // munculkan model bootstrap
            new bootstrap.Modal(modalDetail).show();
        }
    </script>
@endpush
