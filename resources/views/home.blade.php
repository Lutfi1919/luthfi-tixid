@extends('templates.app')

{{-- tidak memerlukan data : route - view --}}
{{-- memerlukan data : route - controller - model - controller - view --}}

@section('navbar')
    @if (Session::get('success'))
        {{-- Auth::user() : mengambil data pengguna, Auth::user()->fieldtableusers --}}
        <div class="alert alert-success w-100 rounded-5 rounded-top-0">{{ Session::get('success') }}
            <b>Selamat Datang, {{ Auth::user()->name }}</b>
        </div>
    @endif
    @if (Session::get('logout'))
        <div class="alert alert-warning rounded-5 rounded-top-0">{{ Session::get('logout') }}</div>
    @endif
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

    <div class="container mt-2 dropdown">
        <button class="btn-bgr btn rounded-3 shadow-lg dropdown-toggle" type="button" id="dropdownMenuButton"
            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
            <i class="fas fa-location-dot me-2"></i> Bogor
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
            <li><a class="dropdown-item" href="#">Bogor</a></li>
            <li><a class="dropdown-item" href="#">Jakarta</a></li>
            <li><a class="dropdown-item" href="#">Bandung</a></li>
        </ul>
    </div>

    <!-- Carousel wrapper -->
    <div id="carouselBasicExample" class="container mt-3 carousel slide carousel-fade" data-mdb-ride="carousel"
        data-mdb-carousel-init>
        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="2"
                aria-label="Slide 3"></button>
        </div>

        <!-- Inner -->
        <div class="carousel-inner rounded-5 shadow-lg">
            <!-- Single item -->
            <div class="carousel-item active">
                <img src="https://mdbcdn.b-cdn.net/img/Photos/Slides/img%20(15).webp" class="d-block w-100"
                    alt="Sunset Over the City" />
                <div class="carousel-caption d-none d-md-block">
                    <h5>First slide label</h5>
                    <p>Nulla vitae elit libero, a pharetra augue mollis interdum.</p>
                </div>
            </div>

            <!-- Single item -->
            <div class="carousel-item">
                <img src="https://mdbcdn.b-cdn.net/img/Photos/Slides/img%20(22).webp" class="d-block w-100"
                    alt="Canyon at Nigh" />
                <div class="carousel-caption d-none d-md-block">
                    <h5>Second slide label</h5>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
            </div>

            <!-- Single item -->
            <div class="carousel-item">
                <img src="https://mdbcdn.b-cdn.net/img/Photos/Slides/img%20(23).webp" class="d-block w-100"
                    alt="Cliff Above a Stormy Sea" />
                <div class="carousel-caption d-none d-md-block">
                    <h5>Third slide label</h5>
                    <p>Praesent commodo cursus magna, vel scelerisque nisl consectetur.</p>
                </div>
            </div>
        </div>
        <!-- Inner -->

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- Carousel wrapper -->

    <div class="container mt-5 my-3">
        <div class="d-flex justify-content-between align-items-center w-100">
            <div class="">
                <h5>
                    <p class="text-black"><i class="fa-solid fa-clapperboard text-black"></i> <span class="ms-2">Now Showing</span></p>
                </h5>
            </div>
            <div class="">
                <a href="{{ route('home.movies.all') }}" class="btn-showAll btn btn-warning rounded-pill"> SHOW ALL</a>
            </div>
        </div>
        <div class="d flex my gap-2">
            <button class="btn btn-outline-black btn-pills rounded-pill" style="padding: 5px 10px !important">All Movies</button>
            <button class="btn btn-outline-black btn-pills rounded-pill" style="padding: 5px 10px !important">XXI</button>
            <button class="btn btn-outline-black btn-pills rounded-pill" style="padding: 5px 10px !important">CGV</button>
            <button class="btn btn-outline-black btn-pills rounded-pill" style="padding: 5px 10px !important">Cinepolis</button>
        </div>
    </div>

    <div class="container d-flex justify-content-center column-gap-4 mb-5">
        @foreach ($movies as $item)
        <div class="shadow-lg card w-10">
            <div class="bg-image hover-overlay" data-mdb-ripple-init data-mdb-ripple-color="light">
                <img src="{{ asset('storage/' . $item['poster']) }}"
                class="img-fluid" />
                <a href="#!">
                    <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                </a>
            </div>
            <div class="card-body text-center mb-5">
                <a href="{{ route('schedules.detail', $item['id'])}}" class="fw-semibold rounded-5 shadow-0 btn-tiket btn btn-primary" data-mdb-ripple-init>Buy Ticket</a>
            </div>
        </div>
        @endforeach
    </div>
@endsection

