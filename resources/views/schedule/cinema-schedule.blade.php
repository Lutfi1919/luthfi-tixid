@extends('templates.app')

@section('navbar')
    

    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
    <div class="container my-5 card">
        <div class="card-body">
            {{-- karna data schedule diambil ddengan get() dan data lebih dari satu, maka untuk mengambil data cinemanya ambil dari 1 data aja index 0 --}}
            <i class="fa-solid fa-location-dot me-3"></i>{{ $schedules[0]['cinema']['location'] }}
            <hr>
            @foreach ($schedules as $schedule)
                <div class="my-2">
                    <div class="d-flex">
                        <div style="width: 150px; height: 200px;">
                            <img src="{{ asset('storage/' . $schedule['movie']['poster']) }}"
                                alt="" class="w-100 rounded">
                        </div>
                        <div class="ms-4 mt-4" style="margin-left: 43px !important;">
                            <h5 class="fw-semibold">{{ $schedule['movie']['title'] }}</h5>
                            <table>
                                <tr>
                                    <td><b class="text-secondary">Genre</b></td>
                                    <td class="px-3"></td>
                                    <td>{{ $schedule['movie']['genre'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Duration</b></td>
                                    <td class="px-3"></td>
                                    <td>{{ $schedule['movie']['duration'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Director</b></td>
                                    <td class="px-3"></td>
                                    <td>{{ $schedule['movie']['director'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Age Rating</b></td>
                                    <td class="px-3"></td>
                                    <td><span class="badge badge-danger">{{ $schedule['movie']['age_rating'] }}</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-between mt-4">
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
                </div>
                <hr>
            @endforeach
        </div>
    </div>
    <div class="text-center container mb-5 rounded-5 fw-semibold w-100 p-2 bg-light" style="box-shadow: inset 0 0 0 2px #01193e; cursor: pointer;" id="wrapBtn">
        {{-- disabled button = kalau di a href (javascript:void) --}}
        <a href="javascript:void(0)" id="btnTicket" style="color: #01193e;"><i class="fa-solid fa-ticket"></i> BUY TICKET</a>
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
