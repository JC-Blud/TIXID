<?php

namespace App\Http\Controllers;
use App\Models\Schedule;
use App\Models\Promo;
use App\Models\Ticket;
use App\Models\TicketPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
 use Barryvdh\DomPDF\Facade\Pdf;
class TicketController extends Controller
{
    public function showSeats ($scheduleId, $hoursId) {
        $schedule = Schedule::where('id', $scheduleId)->with('cinema')->first();
        //jika tidak ditemukan buat default kosongh
        $hour = $schedule['hours'][$hoursId] ?? '';
        $seats = Ticket::whereHas('ticketPayment', function($q) {
            $q->whereDate('paid_date', now()->format('Y-m-d'));
        })->whereTime('hour', $hour)->pluck('rows_of_seats');
        //pluck( : mengambil satu field aja, disimpan di array
        // ...$seats : spread operator
        $seatsFormat = array_merge(...$seats);
        // dd($seatsFormat)
        return view('schedule.show-seats', compact('schedule', 'hour', 'seatsFormat'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ticketActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();


        $ticketNonActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', '<',now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();
        return view('ticket.index', compact('ticketActive', 'ticketNonActive'));
    }

    public function chartData() {
        // ambil bulan sekarang
        $month = now()->format('m');
        $tickets = Ticket::whereHas('ticketPayment', function($q) use($month){
            //where month : mencari berdasarkan bulan
            $q->whereMonth('booked_date', $month)->where('paid_date', '<>', NULL);
        })->get()->groupBy(function ($ticket) {
            return \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('Y-m-d');
        })->toArray();
        // dd($tickets);
        //ambil data key/index (tanggal) unutk data label chartjs
        $labels = array_keys($tickets);
        // membuat array untuk menyimpan data jumlah pembelian tiap tanggal
        $data = [];
        foreach ($tickets as $ticket) {
            // simpan hasil perhitungan count() dari $ticket. $ticket berbentuk array data data yg dibeli di tgl tertentu
            array_push($data, count($ticket));
        }
        return response()->json([
            'labels'=> $labels,
            'data'=> $data,
        ]);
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
            'hour' => $request->hour
        ]);

        //hasil
        return response()->json([
            'message' => 'berhasil membuat tiket',
            'data' => $createData
        ]);
    }

    public function ticketOrder($ticketId) {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule.cinema', 'schedule.movie'])->first();
        $promos = Promo::where('activated', 1)->get();
        return view('schedule.order', compact('ticket', 'promos'));
        // dd($ticket);
    }


    public function createBarcode(Request $request, $ticketId ) {
        $barcodeKode = 'TICKET' . $ticketId . rand(1,10);
        // format()  : ekstensi file,size() : ukuran gambar, margin() : margin luar gambar
        $qrImage = QrCode::format('svg')->size(300)->margin(2)->generate($barcodeKode);
        $fileName = $barcodeKode . '.svg';
        $path = 'barcodes/' . $fileName;
        // karena file bukan dari luar(generate) maka memindahkannya tidak bisa pakai storeAs tapi pakai Storage::disk
        //pindahkan gambar ke storage publik
        Storage::disk('public')->put($path, $qrImage);

        $createData = TicketPayment::create([
            'ticket_id' => $ticketId,
            'barcode' => $path,
            'status' => 'process',
            'booked_date' => now()
        ]);

        // update jika memakai promo
        if ($request->promo_id !=NULL) {
            $ticket = Ticket::find($ticketId);
            $promo = Promo::find($request->promo_id);
            if($promo && $promo['type'] == 'percent') {
                $totalPrice = $ticket['total_price'] - ($ticket['total_price'] * $promo['discount'] / 100);
            } else {
                $totalPrice =  $ticket['total_price'] -  $promo['discount'];
            }
            $ticket->update(['promo_id' => $request->promo_id, 'total_price' => $totalPrice]);
        }

        return response()->json(['message' => 'Berhasil membuat Barcode Pembayaran', 'data' => $createData]);

    }

    public function proofPayment($ticketId)
{
    $updateData = TicketPayment::where('ticket_id', $ticketId)->update([
        'paid_date' => now()
    ]);
    //arahkan ke halaman tiket struk
    return redirect()->route('tickets.show', $ticketId);
}
    public function paymentPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['promo', 'ticketPayment'])->first();
        return view('schedule.payment', compact('ticket'));
    }
    /**
     * Display the specified resource.
     */
    public function show($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment'])->first();
        return view('schedule.ticket-receipt', compact('ticket'));
    }

    public function exportPdf($ticketId)
    {
        // menentukan data yang akan dikirim ke pdf
        // bentuk data harus array tidak collection -> toArray()
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment'])->first()->toArray();
        //menentukan blade yang akan dicetak enjadi pdf dan compact data yg digunakan
        view()->share('ticket', $ticket);
        $pdf = Pdf::loadView('schedule.pdf', $ticket);
        $fileName = 'TICKET' . $ticket['id'] . '.pdf';
        return $pdf->download($fileName);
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
