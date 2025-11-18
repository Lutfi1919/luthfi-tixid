@extends('templates.app')

@section('navbar')
    <div class="card w-50 d-block mx-auto my-5 p4">
        <div class="card-body">
            <div class="d-flex justify-content-end mb-4">
                <a href="{{ route('tickets.export.pdf', $ticket['id']) }}" class="btn btn-secondary">Unduh (.pdf)</a>
            </div>
            {{-- looping berdasarkan jumalh kursi yg dipilih --}}
            <h5 class="text-right">
                <b>
                    {{ $ticket['schedule']['cinema']['name'] }}
                </b>
            </h5>
            <hr>
            @foreach ($ticket['rows_of_seats'] as $kursi)
                <div class="w-100">
                    <b>
                        {{ $ticket['schedule']['movie']['title'] }}
                    </b>
                    <p>
                        Tanggal : {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('d F, Y') }}
                    </p>
                    <p>
                        Waktu : {{ \Carbon\Carbon::parse($ticket['hour'])->format('H:i') }}
                    </p>
                    <p>
                        Kursi : {{ $kursi }}
                    </p>
                    <p>
                        Harga Tiket : Rp. {{ number_format($ticket['schedule']['price'], 0, ',', '.') }}
                    </p>
                </div>
                <hr>
            @endforeach

        </div>
    </div>
@endsection
