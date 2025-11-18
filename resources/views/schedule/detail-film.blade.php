@extends('templates.app')

@section('navbar')
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
    <div class="container pt-5">
        <div class="d-flex w-75 d-block m-auto">
            <div style="width: 150px; height: 200px;">
                <img src="{{ asset('storage/' . $movie['poster']) }}"
                    alt="" class="w-100">
            </div>
            <div class="ms-4 mt-4" style="margin-left: 43px !important;">
                <h5 class="fw-semibold">{{ $movie['title'] }}</h5>
                <table>
                    <tr>
                        <td><b class="text-secondary">Genre</b></td>
                        <td class="px-3"></td>
                        <td>{{ $movie['genre'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Duration</b></td>
                        <td class="px-3"></td>
                        <td>{{ $movie['duration'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Director</b></td>
                        <td class="px-3"></td>
                        <td>{{ $movie['director'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Age Rating</b></td>
                        <td class="px-3"></td>
                        <td><span class="badge badge-danger">{{ $movie['age_rating'] }}</span></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="w-100 row mt-5" style="margin-left: 13px !important;">
            <div class="col-6 pe-5">
                <div class="d-flex flex-column justify-content-end align-items-end">
                    <div class="d-flex align-items-center">
                        <h3 class="text-warning me-2">9.2</h3>
                        <div class="" style="margin-top: -8px !important;">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star-half text-warning"></i>
                        </div>
                    </div>
                    <small>5.141 Vote</small>
                </div>
            </div>
            <div class="col-6 ps-5" style="border-left: 2px solid #c7c7c7">
                <div class="d-flex align-items-center" style="padding-bottom: 13px">
                    <div class="fas fa-heart text-danger me-2"></div>
                    <b>Added To Watchlist</b>
                </div>
                <small>9.999 People</small>
            </div>
            <div class="d-flex column-gap-2 w-100 mt-3">
                <div class="mt-2 dropdown">
                    <button class="btn-bgr btn rounded-3 shadow dropdown-toggle" type="button" id="dropdownMenuButton"
                        data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                        <i class="fas fa-location-dot me-2"></i> Bioskop
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        @foreach ($listCinema['schedules'] as $schedule)
                            <li><a class="dropdown-item" href="?search-cinema={{ $schedule['cinema']['id'] }}">{{ $schedule['cinema']['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="mt-2 dropdown">
                    <button class="btn-bgr btn rounded-3 shadow dropdown-toggle" type="button" id="dropdownMenuButton"
                        data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                        <i class="fas fa-location-dot me-2"></i> Sortir
                    </button>
                    @php
                        // ambil nilai tanda tanya ? di url : request()->get('nama-params')
                        if (request()->get('sort-price')) {
                            // kalau di url ada ?sort-price=
                            // cek jika nilai di url skrg ASC, maka berikutnya jadi DESC
                            if (request()->get('sort-price') == 'ASC') {
                                $typePrice = 'DESC';
                            } else {
                                // kalau di url gaada ?sort-price= berarti baru pertama kali klik sortir, isi default menjadi ASC
                                $typePrice = 'ASC';
                            }
                        } else {
                            // kalau di url gaada ?sort-price= berarti baru pertama kali klik sortir, isi default menjadi ASC
                            $typePrice = 'ASC';
                        }

                        if (request()->get('sort-alfabet')) {
                            // kalau di url ada ?sort-price=
                            // cek jika nilai di url skrg ASC, maka berikutnya jadi DESC
                            if (request()->get('sort-alfabet') == 'ASC') {
                                $typeAlfabet = 'DESC';
                            } else {
                                // kalau di url gaada ?sort-price= berarti baru pertama kali klik sortir, isi default menjadi ASC
                                $typeAlfabet = 'ASC';
                            }
                        } else {
                            // kalau di url gaada ?sort-price= berarti baru pertama kali klik sortir, isi default menjadi ASC
                            $typeAlfabet = 'ASC';
                        }
                    @endphp
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        {{-- href="?" tanda tanya digunakan untuk mengirimkan query params melauli http method get atau a href, biasanya digunakan untuk search, sort, limit --}}
                        <li><a class="dropdown-item" href="?sort-price={{ $typePrice }}">Harga</a></li>
                        <li><a class="dropdown-item" href="?sort-alfabet={{ $typeAlfabet }}">Alfabet</a></li>
                    </ul>
                </div>
            </div>
            <div class="mb-5">
                @foreach ($movie['schedules'] as $schedule)
                <div class="w100 my-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <i class="fa-solid-building"></i><b class="ms-2">
                                {{ $schedule['cinema']['name'] }}
                            </b>
                            <br>
                            <small class="ms-3">{{ $schedule['cinema']['location'] }}</small>
                        </div>
                        <div>
                            <b>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                        </div>
                    </div>
                    <div class="d-flex gap-3 px-3 my-2">
                        @foreach ($schedule['hours'] as $index => $hours)
                            {{-- this : mengirimkan element html ini ke JS untuk di manipulasi --}}
                            <div class="btn btn-outline-secondary" style="cursor: pointer" onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)">{{ $hours }}</div>
                        @endforeach
                    </div>
                </div>
                <hr>
                @endforeach
            </div>
            <div class="text-center mb-5 rounded-5 fw-semibold w-100 p-2 bg-light" style="box-shadow: inset 0 0 0 2px #01193e; cursor: pointer;" id="wrapBtn">
                {{-- disabled button = kalau di a href (javascript:void) --}}
                <a href="javascript:void(0)" id="btnTicket" style="color: #01193e;"><i class="fa-solid fa-ticket"></i> BUY TICKET</a>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        // menyimpan element sebelumnya yang pernah di klik
        let elementBerofe = null;
        function selectedHour(scheduleId, hourId, el) {
            // jika element sebelumnya ada, dan sekarang pindah ke element lain kliknya. Ubah element sebelumnya jadi putih lagi
            if (elementBerofe) {
                // ubah styling CSS : style.property
                elementBerofe.style.background = "";
                elementBerofe.style.color = "";
                // property css kebab (border-color) di js jadi camel (borderColor)
                elementBerofe.style.borderColor = "";
            }
            // kasi warna ke element baru
            el.style.background = "#112646";
            el.style.color = "white";
            el.style.borderColor = "#112646";
            // update element sebelumnya pake element baru
            elementBerofe = el;

            let wrapBtn = document.querySelector('#wrapBtn');
            let btnTicket = document.querySelector('#btnTicket');
            // kasi warna biru ke div wrap dan hilangkan warna abu
            // warna abu dari 'bg-light' class bootstrap
            wrapBtn.classList.remove('bg-light');
            wrapBtn.style.background = "#112646";
            // siapkan route                                                                                                          // ubah parameter (:) dengan value dari JS
            let url = "{{ route('schedules.show_seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}".replace(':scheduleId', scheduleId).replace(':hourId', hourId);
            // isi url ke href btnTicket
            btnTicket.href = url;
            btnTicket.style.color = 'white';
        }
    </script>
@endpush
