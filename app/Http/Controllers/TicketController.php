<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Promo;
use App\Models\Schedule;
// use BaconQrCode\Encoder\QrCode;
use App\Models\TicketPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketController extends Controller
{
/**
     * Display a listing of the resource.
     */

    public function showSeats($scheduleId, $hourId)
    {
        $schedule = Schedule::where('id',$scheduleId)->with('cinema')->first();
        // jika tidak ditemukan buat default kosong
        $hour = $schedule['hours'][$hourId] ?? '';
        $seats = Ticket::whereHas('ticketPayment', function($q) {
            // whereDate : mencari data tanggal
            $q->whereDate('paid_date', now()->format('Y-m-d'));
        })->whereTime('hour', $hour)->pluck('rows_of_seats');
        // pluck() : mengambil satu field aja, disimpan di array
        // ...$seats : spread operator : mengeluarkan item array
        $seatsFormat = array_merge(...$seats);

        // dd($seatsFormat);
        return view('schedule.show-seats', compact('schedule', 'hour', 'seatsFormat'));
    }

    public function index()
    {
        $ticketActive = Ticket::whereHas('ticketPayment', function($q) {
            $q->whereDate('booked_date', now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();
        // whereNotNull('paid_date');
        // <> : tidak sama dengan
        $ticketNonActive = Ticket::whereHas('ticketPayment', function($q) {
            $q->whereDate('booked_date','<', now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();
        return view('ticket.index', compact('ticketActive', 'ticketNonActive'));
    }

    public function chartData()
    {
        $month = now()->format('m');
        $tickets = Ticket::whereHas('ticketPayment', function($q) use($month) {
            // whereMonth : mencari berdasarkan bulan
            $q->whereMonth('booked_date', $month)->where('paid_date', '<>', NULL);
        })->get()->groupBy(function ($ticket) {
            // hasil data berdasarkan bulan dan sudah dibayar, dikelompokan (groupBy) berdasarkan tanggal pembelian untuk menghitung dihari itu berapa yang belu tiket
            return \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('Y-m-d');
        })->toArray();
        // ambil data key/index (tanggal) untuk data label chartjs
        $labels = array_keys($tickets);
        // membuat array untuk menyimpan data jumlah pembelian tiap tanggal
        $data = [];
        foreach ($tickets as $ticket) {
            // simpan hasil perhitungan count() dari $ticket. $ticket berbentuk array data-data uang dibeli di tanggal tertentu
            array_push($data, count($ticket));
        }
        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
        // dd($tickets);
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'schedule_id' => 'required',
            'rows_of_seats' => 'required',
            'quantity' => 'required',
            'total_price' => 'required',
            'hour' => 'required',
        ]);

        $createData = Ticket::create([
            'user_id' => $request->user_id,
            'schedule_id' => $request->schedule_id,
            'rows_of_seats' => $request->rows_of_seats,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'activated' => 1,
            'service_fee' => 4000 * $request->quantity,
            'hour' => $request->hour,
        ]);
        // hasilnya dikirim dalam bentuk response json karna nanti dari sini succes nya ditangani oleh AJAZ js
        return response()->json([
            'message' => 'Berhasil membuat data tiket!',
            'data' => $createData,
        ]);
    }

    public function ticketOrder($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule.cinema', 'schedule.movie'])->first();
        $promos = Promo::where('activated', 1)->get();
        // dd($ticket);
        return view('schedule.order', compact('ticket', 'promos'));
    }

    public function createBarcode(Request $request, $ticketId)
    {
        $barcodeKode = 'TICKET' . $ticketId . rand(1, 10);
        $qrImage = QrCode::format('svg')->size(300)->margin(2)->generate($barcodeKode);
        $fileName = $barcodeKode . '.svg';
        $path = 'barcode/' . $fileName;
        // karena file bukan dari luar (generate), memindahkannya tidak bisa dengan storeAs gunakan storage::link
        // pindahkan gambar ke storage public
        Storage::disk('public')->put($path, $qrImage);

        $createData = TicketPayment::create([
            'ticket_id' => $ticketId,
            'barcode' => $path,
            'status' => 'process',
            'booked_date' => now()
        ]);
        // update total_price pda ticket jika menggunakan promo
        if ($request->promo_id != NULL) {
            $ticket = Ticket::find($ticketId);
            $promo = Promo::find($request->promo_id);
            if ($promo && $promo['type'] == 'percent') {
                $totalPrice = $ticket['total_price'] - ($ticket['total_price'] * $promo['discount'] / 100);
            } else {
                $totalPrice = $ticket['total_price'] - $promo['discount'];
            }
            $ticket ->update(['promo_id' => $request->promo_id, 'total_price' => $totalPrice]);
        }
        return response()->json(['message' => 'Berhasil membuat barcode pembayaran', 'data' => $createData]);
    }

    public function paymentPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['promo', 'ticketPayment'])->first();
        return view('schedule.payment', compact('ticket'));
    }

    public function proofPayment($ticketId)
    {
        $updateData = TicketPayment::where('ticket_id', $ticketId)->update([
            'paid_date' => now()
        ]);
        // arahkan ke halaman tiket struk
        return redirect()->route('tickets.show', $ticketId);
    }

    public function exportPdf($ticketId)
    {
        // menentukan data yang akan dikirim ke blade pdf
        // bentuk data harus array tidak collection -> toArray()
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment'])->first()->toArray();
        // menentukan nama alias variable yg akan digunakan di blade pdf
        view()->share('ticket', $ticket);
        $pdf = Pdf::LoadView('schedule.pdf', $ticket);
        // unduh pdf dengan nama file tertentu
        $fileName = 'TICKET' . $ticket['id'] . '.pdf';
        return $pdf->download($fileName);
    }

    /**
     * Display the specified resource.
     */
    public function show($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment'])->first();
        return view('schedule.ticket-receipt', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}
