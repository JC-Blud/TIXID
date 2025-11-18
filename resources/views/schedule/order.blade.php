@extends('templates.app')
@section('content')
    <div class="container mt-4 d-flex justify-content-end">
        <a href="" class="btn btn-secondary me-2">Kembali</a>
    </div>
    <div class="container card mb-7 mt-2 p-4">
        <div class="card-body">
            <h3 class="text-center mb-4">Ringkasan Order</h3>
            <div class="d-flex align-item-center justify-content-center">
                <div>
                    <img src="{{ asset('storage/'.$ticket['schedule']['movie']['poster']) }}" width="140">
                </div>
                <div class="ms-3">
                    <h4 class="text-warning">{{ $ticket['schedule']['cinema']['name'] }}</h4>
                    <h4 class="">{{ $ticket['schedule']['movie']['title'] }}</h4>
                    <table>
                        <tr>
                            <td class="text-secondary">Genre :</td>
                            <td>{{ $ticket['schedule']['movie']['genre'] }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">Durasi :</td>
                            <td>{{ $ticket['schedule']['movie']['duration'] }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">Sutradara :</td>
                            <td>{{ $ticket['schedule']['movie']['director'] }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">Rating Usia :</td>
                            <td><span>{{ $ticket['schedule']['movie']['age_rating'] }}</span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <h3>Nomor Pesanan : {{ $ticket['id'] }}</h3>
        <hr>
        <b>Detail Transaksi</b>
        <table>
            <tr>
                <td>{{ $ticket['quantity'] }} Tiket</td>
                <td style="padding: 0 30px"></td>
                <td><b>{{ implode(',', $ticket['rows_of_seats']) }}</b></td>
            </tr>
            <tr>
                <td>Kursi Reguler</td>
                <td style="padding: 0 30px"></td>
                <td><b>{{ $ticket['schedule']['price']}} <span>x{{ $ticket['quantity'] }}</span></b></td>
            </tr>
            <tr>
                <td>Biaya Layanan</td>
                <td style="padding: 0 30px"></td>
                <td><b>Rp. 4.000 </b><span>x{{ $ticket['quantity'] }}</span></td>
            </tr>
        </table>
        <hr>
        <p>Pilih Promo</p>
        <select name="promo_id" id="promo_id" class="form-select">
            <option selected hidden disabled >Pilih</option>
            @foreach ($promos as $promo )
                <option value="{{ $promo['id'] }}">
                    {{ $promo['promo_code'] }} - {{ $promo['type'] == 'percent' ? $promo['discount'] . '%' : 'Rp. ' . number_format($promo['discount'], 0, ',', '.') }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="fixed-bottom w-100 p-3 text-white text-center" style=" font-weight: bold; cursor: pointer; background-color: #112646" onclick="createBarcode('{{ $ticket['id'] }}')">BAYAR SEKARANG</div>
@endsection

@push('script')
    <script>
        function createBarcode(ticketId) {
            let promo =$('#promo_id').val();
            $.ajax({
                url: "{{ route('tickets.barcode', ['ticketId' => ':ticketId']) }}" . replace(":ticketId", ticketId),
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    promo_id: promo,
                },

                success: function(response) {
                    window.location.href = `/tickets/${ticketId}/payment`;
                },

                error: function(message) {
                    console.log(message);
                    alert('Gagal membuat barcode pembayaran!')
                }
            })

        }
    </script>

@endpush
