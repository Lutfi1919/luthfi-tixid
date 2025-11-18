@extends('templates.app')

@section('navbar')
    <div class="container card my-5 p-4" style="margin-bottom: 15% !important">
        <div class="card-body">
            <b>{{ $schedule['cinema']['name'] }}</b>
            <br>
            {{-- ngambil tgl hari ini --}}
            <b>{{ \Carbon\Carbon::now()->format('d-m-Y') }} || {{ $hour }}</b>

            <div class="d-flex justify-content-center mt-3">
                <div class="row w-50">
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background: #112646;"></div>
                        <p class="ms-2">Kursi Kosong</p>
                    </div>
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background: #eaeaea;"></div>
                        <p class="ms-2">Kursi Terjual</p>
                    </div>
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background: #3e85ef;"></div>
                        <p class="ms-2">Kursi Dipilih</p>
                    </div>
                </div>
            </div>

            @php
            // membuat array isi A-H untuk baris, 1-18 untuk nomor kursi
                $row = range('A', 'H');
                $col = range(1, 18);
            @endphp
            {{-- looping untuk membuat baris A-H --}}
            @foreach ($row as $baris)
                @if ($baris == 'F')
                    <div class="d-flex justify-content-center my-3"></div>
                @endif
                <div class="d-flex justify-content-center my-1">
                    {{-- looping untuk membuat kursi di satu baris --}}
                    @foreach ($col as $kursi)
                        {{-- jika kursi nomor 7, tambahkan space kosong untuk jalan --}}
                        @if ($kursi == 7)
                            <div style="width: 35px;"></div>
                        @elseif ($kursi == 13)
                            <div style="width: 35px;"></div>
                        @endif

                        @php
                            $seats = $baris . "-" . $kursi;
                        @endphp

                        @if (in_array($seats, $seatsFormat))
                            <div style="background: #eaeaea; border-radius: 10px; width: 45px; height: 45px; cursor: pointer;" class="p-2 mx-1 text-dark text-center">
                                <span style="font-size: 12px;">{{ $baris }}-{{ $kursi }}</span>
                            </div>
                        @else
                            {{-- munculkan A-1 A-2 Dst --}}
                            <div style="background: #112646; border-radius: 10px; width: 45px; height: 45px; cursor: pointer;" class="p-2 mx-1 text-white text-center" onclick="selectedSeat('{{ $schedule->price }}', '{{ $baris }}', '{{ $kursi }}', this)">
                                <span style="font-size: 12px;">{{ $baris }}-{{ $kursi }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
    <div class="text-center container mb-2 rounded-5 fw-semibold w-100 p-2 bg-light fixed-bottom" style="box-shadow: inset 0 0 0 2px #01193e;" id="wrapBtn">
        <b class="text-center p-3">Layar Bioskop</b>
        <hr>
        <div class="row" >
            <div class="col-6 text-center" >
                <p>Total Harga</p>
                <h5 id="totalPrice">Rp. -</h5>
            </div>
            <div class="col-6 text-center border-start border-black">
                <p>Kursi Dipilih</p>
                <h5 id="selectedSeats">-</h5>
            </div>
        </div>
        <hr>
        {{-- menyimpan value yang diperlukan untuk aksi ringkasan pemesanan --}}
        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" id="user_id">
        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}" id="schedule_id">
        <input type="hidden" name="hour" value="{{ $hour }}" id="hour">
        <div style="color: black; font-weight: bold; cursor: not-allowed;" class="w-100 text-center" id="btnOrder">RINGKASAN PEMESANAN</div>
    </div>
@endsection

@push('script')
    <script>
        // array data kursi yang udah dipilih
        let seats = [];
        let totalPriceData = null;
        function selectedSeat(price, row, col, el) {
            // membuat A-1 sesuai row dan col yang dipilih
            let seatItem = row + "-" + col;
            // cek apakah kursi ini udah ada di array seats
            let indexSeat = seats.indexOf(seatItem);
            // jika ada akan muncul index nya jika gada A-1
            if(indexSeat == -1) {
                // kalau gaada simpen kursi yang dipilih ke array
                seats.push(seatItem);
                // kasi warna biru muda ke element yg dipilih
                el.style.background = "#3e85ef";
            } else {
                // kalau ada di array artinya klik kali ini untuk membatalkan pilihan (klikan ke 2 pada kursi)
                seats.splice(indexSeat, 1); // hapus item dari array
                // kembalikan warna ke biru tua
                el.style.background = "#112646";
            }

            // menghitung total harga sesuai kursi yang dipilih
            let totalPrice = price * (seats.length); // seats.length : jumlah item array
            let totalPriceData = totalPrice;
            let formattedPrice = totalPrice.toLocaleString("id-ID")
            let totalPriceEl = document.querySelector('#totalPrice');
            totalPriceEl.innerText = "Rp. " + formattedPrice;
            // memunculkan daftar kursi yang dipilih
            let selectedSeatsEl = document.querySelector('#selectedSeats');
            // seats.join(", ") mengubah array jadi string, dipisahkan dengan tanda tertentu
            selectedSeatsEl.innerText = seats.join(", ");

            // jika seats nya lebih dari satu/samadengan 1, aktifkan order dan tambahkan fungsi onclik
            let btnOrder = document.querySelector('#btnOrder');

            if (seats.length > 0) {
                btnOrder.style.background = '#112646';
                btnOrder.style.color = 'white';
                btnOrder.style.cursor = 'pointer';
                btnOrder.style.borderRadius = '5px';
                btnOrder.onclick = createTicketData;
            } else {
                btnOrder.style.background = '';
                btnOrder.style.color = '';
                btnOrder.style.cursor = '';
                btnOrder.onclick = null;
            }

            function createTicketData() {
                // AJAX : asyncronus javascript and xml, jika mau akses data ke server melalui JS gunakan method ajax({}). bisa digunakan hanya melalui jquery ($)
                $.ajax({
                    url: "{{ route('tickets.store') }}", // routing untuk akses data
                    method: "POST", // http method
                    data: { // data yang akan dikirim (diambil pake Request $request)
                        _token: "{{ csrf_token() }}", // CSRF token
                        user_id: $('#user_id').val(),
                        schedule_id: $('#schedule_id').val(),
                        rows_of_seats: seats,
                        quantity: seats.length,
                        total_price: totalPriceData,
                        hour: $("#hour").val(),
                    },
                    success: function(response) {
                        // jika berhasil menambahkan data, arahkan halaman ke tiket order
                        // response : message & data
                        // .data : dari response->json()
                        let ticketId = response.data.id;
                        window.location.href = `/tickets/${ticketId}/order`;
                    },
                    error: function(message) {
                        console.log(message);
                        alert("Terjadi kesalahan ketika membuat data tiket!");
                    }
                })
            }
        }
    </script>
@endpush
