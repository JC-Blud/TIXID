@extends('templates.app')
@section('content')
    <div class="container card my-5 p-4" style="margin-bottom:10% !important">
        <div class="card-body">
            <b>{{ $schedule['cinema']['name'] }}</b>
            <br>
            {{-- mengambil tgl hari ini : carbon :: now() --}}
            <b>{{ \Carbon\Carbon::now()->format('d, M, Y') }} || {{ $hour }}</b>

            <div class="d-flex justify-content-center">
                <div class="row w-50">
                    <div class="col-4">
                        <div style="width: 20px; height: 20px; background: #112646"></div>
                        <p>Kursi Kosong</p>
                    </div>
                    <div class="col-4">
                        <div style="width: 20px; height: 20px; background: #e4e4e4"></div>
                        <p>Kursi Terjual</p>
                    </div>
                    <div class="col-4">
                        <div style="width: 20px; height: 20px; background: #3bf302"></div>
                        <p>Kursi Dipilih</p>
                    </div>
                </div>
            </div>
            @php
                //membuat array isi A-H untuk baris dan 1-18 untuk nomor kursi
                $row= range('A','H');
                $col= range(1,18);
            @endphp
            {{-- looping untuk baris A-H --}}
            @foreach ($row as $baris )
                <div class="d-flex justify-content-center my-1">
                    @foreach ($col as $kursi)
                        {{-- jika kursi nomor 7, tambahkan space kosong untuk jLn --}}
                        @if ($kursi == 7)
                            <div style="width: 35px"></div>
                        @endif
                        @php
                            $seat = $baris . "-" . $kursi;
                        @endphp
                        {{-- in array(item, array : mencari) --}}
                        @if (in_array($seat, $seatsFormat))
                            <div style="background:#e4e4e4; border-radius: 10px; width: 45px; height: 45px; cursor:pointer" class="p-2 mx-1 text-black text-center">
                                <span style="font-size: 12px" >{{ $baris }}-{{ $kursi }}</span>
                            </div>
                        @else
                        <div style="background:#112646; border-radius: 10px; width: 45px; height: 45px; cursor:pointer" class="p-2 mx-1 text-white text-center " onclick="selectedSeat('{{ $schedule->price }}', '{{ $baris }}', '{{ $kursi }}', this)">
                            <span style="font-size: 12px" >{{ $baris }}-{{ $kursi }}</span>
                        </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
    <div class="w-100 text-center fixed-bottom" id="wrapBtn">
        <b class="text-center p-3" style="color:black; cursor: not-allowed">LAYAR BIOSKOP</b>
        <div class="row" style="border: 1px solid #d1d1d1">
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                <p>Total Harga</p>
                <h5 id="totalPrice">Rp. -</h5>
            </div>
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                <p>Kursi Dipilih</p>
                <h5 id="selectedSeats">-</h5>
            </div>
        </div>
        {{-- menyimpan  value yang diperlukan  untuk aksi ringkasan pemesanan --}}
        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" id="user_id">
        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}" id="schedule_id">
        <input type="hidden" name="hour" value="{{ $hour }}" id="hour">
        <div style="color:black; font-weight: bold; cursor: not-allowed" id="btnOrder" class="w-100 text-center">RINGKASAN PEMESANAN</div>
    </div>
@endsection
@push('script')
    <script>
        //array data kursi yg sudah dipilih
        let seats = [];
        let totalPriceData = null;
        function selectedSeat(price, row, col, el) {
            // membuat A-1 sesuai row dan col yang dipilih
            let seatItem = row + "-" + col;
            // cek apakah  kursi ini udah ada di array seats
            let indexSeat = seats.indexOf(seatItem);
            // jika ada akan muncul indexnya, jika gaada -1
            if (indexSeat == -1) {
                //kalau gaada simpen kursi ygg dipilih ke array
                seats.push(seatItem);
                // kasi warna ijo ke element yg dipilih
                el.style.background = "#3bf302";
            }
            else {
                //kalau ada di array artinya klik kali ni untuk membatalkan pilihan (klikan ke 2)
                seats.splice(indexSeat, 1); // hapus item dari array
                // kasi warna biru tua ke element yg dipilih
                el.style.background = "#112646";
            }
            // menghitung total data
            let totalPrice = price * (seats.length);

            // jumlah item array
            let totalPriceData = totalPrice;
            let totalPriceEl = document.querySelector("#totalPrice");
            totalPriceEl.innerText = "Rp. " + totalPrice;
            // memunculkan dat akursi yg dipiih
            let selectedSeatsEl = document.querySelector("#selectedSeats");
            // seat.join(", ") mengubah array jdi string
            selectedSeatsEl.innerText = seats.join(", ");

            // jika seats nya = 1 atau >1  maka aktifkan button oder dam tambah fungsi onclick untuk proses data tiket
            let  btnOrder = document.querySelector("#btnOrder");

            if (seats.length > 0 ){
                btnOrder.style.background = '#112646';
                btnOrder.style.color = 'white';
                btnOrder.style.cursor = 'pointer';
                btnOrder.onclick = createTicketData;
            }  else {
                btnOrder.style.background = '';
                btnOrder.style.color = '';
                btnOrder.style.cursor = '';
                btnOrder.onclick = 'null';
            }

            function createTicketData() {
                // AJAX asynchronus javascript and xml, jika mau akses data ke server melalui js gunakan method ajax({}) bisa digunakan hanya melalui jquery ($)
                $.ajax({
                    url: "{{ route('tickets.store') }}",  // routing untuk akses data
                    method: "POST", // http method

                    data: {
                        _token: "{{ csrf_token() }}", // csrf token
                        user_id : $("#user_id").val(),
                        schedule_id : $("#schedule_id").val(),
                        rows_of_seats : seats,
                        quantity : seats.length,
                        total_price: totalPriceData,
                        hour: $("#hour").val()
                    },
                    success: function(response) {
                        // console.log(response)
                        // jika berhasil maka pindah ke halaman order
                        let ticketId = response.data.id;
                        window.location.href = `/tickets/${ticketId}/order`;
                    },
                    error: function(message) {
                        console.log(message)
                        alert("Terjadi kesalahan ketika membuat data tiket");
                    }
                });
            }
        }
    </script>
@endpush
