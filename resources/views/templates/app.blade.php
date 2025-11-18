<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tix ID</title>
    <link rel="shortcut icon"
        href="https://asset.tix.id/wp-content/uploads/2021/11/Screen-Shot-2021-11-30-at-00.40.07-1200x760.png"
        type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    {{-- AOS --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{-- CDN JQUERY --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    {{-- CDN CSS DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

    {{-- CDN CHARTJS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- CDN JS DataTables --}}
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    {{-- dinamis yg isi javascript --}}
    @stack('script')
</head>

<body>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Afacad+Flux:wght@100..1000&family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Manrope:wght@200..800&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Outfit:wght@100..900&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Public+Sans:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"> <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />

    <nav class="navbar navbar-expand-lg bg-body-tertiary" style="position: sticky; top: 0px; z-index: 9999;">
        <div class="container container-fluid">
            <div class="d-flex">
                <img class="shadow" src="{{ asset('images/LogoTix.png') }}" alt=""
                    style="width: 50px; border-radius: 8px; ">
                <a class="navbar-brand fw-semibold ms-2">TIX ID</a>
            </div>
            <button data-mdb-collapse-init class="navbar-toggler" type="button" data-mdb-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarNavAltMarkup"
                style="margin-left: 288px">
                <div class="navbar-nav">
                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge"></i> <span
                                class="ms-1 fw-semibold">Dashboard</span></a>
                        <li class="nav-item dropdown" style="margin-left: 60px">
                            <a
                                data-mdb-dropdown-init
                                class="nav-link dropdown-toggle fw-semibold"
                                href="#"
                                id="navbarDropdownMenuLink"
                                role="button"
                                aria-expanded="false"
                                >
                                Data Master
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.cinemas.index') }}">Bioskop</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.movies.index') }}">Film</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.users.index') }}">Petugas</a>
                                </li>
                            </ul>
                        </li>
                    @elseif (Auth::check() && Auth::user()->role == "staff")
                        <li class="nav-item">
                            <a href="{{ route('staff.promos.index') }}" class="nav-link">Promo</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('staff.schedules.index') }}" class="nav-link">Jadwal Tayang</a>
                        </li>
                    @else
                        <a class="nav-link" aria-current="page" href="{{ route('home') }}"><i class="fa-solid fa-house"></i>
                            <span class="ms-1 fw-semibold">Home</span></a>
                        <a class="nav-link" href="{{ route('cinemas.list') }}"><i class="fa-solid fa-film"></i> <span
                                class="ms-1 fw-semibold">Cinemas</span></a>
                        <a class="nav-link" href="{{ route('tickets.index') }}"><i class="fa-solid fa-ticket"></i> <span
                                class="ms-1 fw-semibold">Ticket</span></a>
                    @endif
                </div>

                {{-- Auth::check() -> ngecek udah login/belum --}}
                @if (Auth::check())
                    <a href="{{ route('logout') }}" class="btn btn-danger rounded-3">Logout</a>
                @else
                    <div class="d-flex align-items-center">
                        <a href="{{ route('login')}}" data-mdb-ripple-init="" type="button" class="btn btn-link px-3 me-2" style="color: #001a3b;">
                            Login
                        </a>
                        <a href="{{ route('signup')}}" data-mdb-ripple-init="" type="button" class="btn shadow-0 rounded-3 btn-primary me-3 btn-signup">
                            Sign Up
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <div class="">
        @yield('navbar')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
    {{-- AOS --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    {{-- dinamis JS --}}
    @stack('script')
</body>

</html>
