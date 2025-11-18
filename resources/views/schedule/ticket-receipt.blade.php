@extends('templates.app')
@section('content')
    <div class="card w-50 d-block mx-auto my-5 p-4">
        <div class="card-body">
            <div class=" d-flex justify-content-end">
                <a href="{{  route('tickets.export.pdf', $ticket['id']) }}" class="btn btn-secondary">Unduh</a>
            </div>
            {{-- looping bedasarkakn jumlah kuri yg dipilih --}}
            @foreach ( $ticket['rows_of_seats'] as $kursi )
                <div class="w-100">
                    <p class="text-right"><b>{{ $ticket['schedule']['cinema']['name'] }}</b></p>
                    <hr>
                    <b>{{ $ticket['schedule']['movie']['title'] }}</b>
                    <p>Tanggal : {{ \Carbon\Carbon::parse($ticket['ticketPayment']['bookedDate'])->format("d F, Y") }}</p>
                    <p>Waktu : {{ \Carbon\Carbon::parse($ticket['hour'])->format('H:i') }}</p>
                    <p>Kursi : {{ $kursi }}</p>
                    <p>Harga Tiket : Rp.{{ number_format($ticket['schedule']['price'], 0, ',', '.')}}</p>
                </div>
                <div class="d-flex justify-content-between">
                    <p>Total harga</p>
                    @php
                        $price = $ticket['total_price'] + $ticket['service_fee'];
                    @endphp
                    <b>Rp. {{ number_format( $price, 0, ',', '.') }}</b>
                </div>
            @endforeach
        </div>
    </div>
@endsection
