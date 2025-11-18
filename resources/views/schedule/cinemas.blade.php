@extends('templates.app')

@section('navbar')
    <div class="container my-5">
        @foreach ($cinemas as $index => $cinema)
            <a href="{{ route('cinemas.schedules', $cinema->id) }}" class="card mb-3">
                <span class="position-absolute shadow top-0 start-0 translate-middle badge rounded-pill bg-warning">
                    {{ $index+1 }}
                </span>
                <div class="card-body d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <h5 class="fa-solid fa-star text-secondary"></h5>
                        <h5 class="ms-3">{{ $cinema['name'] }}</h5>
                    </div>
                    <div>
                        <h5 class="fa-solid fa-arrow-right text-secondary"></h5>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endsection
