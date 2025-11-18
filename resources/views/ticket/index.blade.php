@extends('templates.app')

@section('navbar')
    <div class="container card my-5 p-4">
        <div class="card-body">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Aktif</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Kadaluarsa</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                    <h4 class="my-4">Data Tiket Aktif, {{ Auth::user()->name }}</h4>
                    <div class="d-flex flex-wrap">
                        @foreach ($ticketActive as $aktif)
                            <div class="w-25 me-4 p-4 shadow" style="border: 1px solid #eaeaea; border-radius: 5px;">
                                <div class="d-flex justify-content-between">
                                    <h5>{{ $aktif['schedule']['cinema']['name'] }}</h5>
                                    <h5 class="m-0">STUDIO</h5>
                                </div>
                                <hr>
                                <div class="ticket-body text-start">
                                    <p class="ticket-title mb-1">
                                        {{ $aktif['schedule']['movie']['title'] }}
                                    </p>
                                </div>
                                <div class="ticket-details">
                                    <p>
                                        Tanggal : {{ \Carbon\Carbon::parse($aktif['ticketPayment']['booked_date'])->format('d F, Y') }}
                                    </p>
                                    <p>
                                        Waktu : {{ \Carbon\Carbon::parse($aktif['hour'])->format('H:i') }}
                                    </p>
                                    <p>
                                        Kursi : {{ implode(',', $aktif['rows_of_seats']) }}
                                    </p>
                                    <p>
                                        Harga Tiket : Rp. {{ number_format($aktif['schedule']['price'], 0, ',', '.') }}
                                    </p>
                                    @php
                                        $price = $aktif['total_price'] + $aktif['service_fee'];
                                    @endphp
                                    <small>Harga Bayar : </small> Rp. {{ number_format($price, 0, ',', '.') }}
                                </div>
                                <a href="{{ route('tickets.export.pdf', $aktif['id']) }}" class="btn btn-secondary mt-3">Unduh (.pdf)</a>
                            </div>
                            <hr>
                        @endforeach
                    </div>
                </div>
                <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                    <h4 class="my-4">Data Tiket Kadaluarsa, {{ Auth::user()->name }}</h4>
                    <div class="d-flex flex-wrap">
                        @foreach ($ticketNonActive as $nonAktif)
                            <div class="w-25 me-4 p-4 shadow" style="border: 1px solid #eaeaea; border-radius: 5px;">
                                <div class="d-flex justify-content-between">
                                    <h5>{{ $nonAktif['schedule']['cinema']['name'] }}</h5>
                                    <h5 class="m-0">STUDIO</h5>
                                </div>
                                <hr>
                                <div class="ticket-body text-start">
                                    <p class="ticket-title mb-1">
                                        {{ $nonAktif['schedule']['movie']['title'] }}
                                    </p>
                                </div>
                                <div class="ticket-details">
                                    <p>
                                        <b class="text-danger">
                                            Tanggal : {{ \Carbon\Carbon::parse($nonAktif['ticketPayment']['booked_date'])->format('d F, Y') }}
                                        </b>
                                    </p>
                                    <p>
                                        Waktu : {{ \Carbon\Carbon::parse($nonAktif['hour'])->format('H:i') }}
                                    </p>
                                    <p>
                                        Kursi : {{ implode(',', $nonAktif['rows_of_seats']) }}
                                    </p>
                                    <p>
                                        Harga Tiket : Rp. {{ number_format($nonAktif['schedule']['price'], 0, ',', '.') }}
                                    </p>
                                    @php
                                        $price = $nonAktif['total_price'] + $nonAktif['service_fee'];
                                    @endphp
                                    <small>Harga Bayar : </small> Rp. {{ number_format($price, 0, ',', '.') }}
                                </div>
                            </div>
                            <hr>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
