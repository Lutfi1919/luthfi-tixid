@extends('templates.app')

@section('navbar')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

    <div class="container my-4">
        <h5 class="mb-4 fw-semibold text-center">Seluruh Film Sedang Tayang</h5>
        <form action="" method="GET" class="mb-4 s-bar">
            <div class="row justify-content-center">
                <div class="col-11">
                    <input type="text" class="form-control slebew" placeholder="Cari judul film..." name="search_movie">
                </div>
                <div class="col-1">
                    <button type="submit" class="btn text-white" style="background-color: #001a3b">Cari</button>
                </div>
            </div>
        </form>
        <div class="row g-4 justify-content-center">
            @foreach ($movies as $item)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex justify-content-center">
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="width: 15rem;">
                <img
                    src="{{ asset('storage/' . $item['poster']) }}"
                    class="card-img-top"
                    alt="Poster {{ $item['title'] ?? 'Film' }}"
                    style="object-fit: cover; height: 300px;"
                >
                <div class="card-body text-center">
                    <h6 class="card-title fw-semibold mb-3 text-truncate">{{ $item['title'] ?? 'Tanpa Judul' }}</h6>
                    <a href="{{ route('schedules.detail', $item['id'])}}" class="btn btn-primary btn-tiket rounded-pill px-4">
                    Buy Ticket
                    </a>
                </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

@endsection
