@extends('templates.app')

@section('content')
    <div class="container pt-5">
        <div class="w-75 d-block m-auto d-flex justify-content-center">
            <div style="width: 150px; height: 200px;">
                <img src=" {{asset('storage/' . $movie['poster'])}}" alt="" class="w-100">
             </div>
            <div class="ms-5 mt-4 ">
                <h5>{{ $movie['title'] }}</h5>
                <table>
                    <tr>
                        <td><b class="text-secondary">Genre</b></td>
                        <td class="px-3"></td>
                        <td>{{ $movie['genre'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Durasi</b></td>
                        <td class="px-3"></td>
                        <td>{{ $movie['duration'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Sutradara</b></td>
                        <td class="px-3"></td>
                        <td>{{ $movie['director'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Rating Usia</b></td>
                        <td class="px-3"></td>
                        <td><span class="badge badge-danger">{{ $movie['age_rating'] }}</span></td>
                    </tr>
                </table>

            </div>
        </div>
        <div class="w-100 row mt-5">
            <div class="col-6 pe-5">
                <div class="d-flex flex-column justify-content-end align-items-end">
                    <div class="d-flex align-items-center">
                        <h3 class="text-warning me-1">9.2</h3>
                        <i class="fa fa-star text-warning"></i>
                        <i class="fa fa-star text-warning"></i>
                        <i class="fa fa-star text-warning"></i>
                    </div>
                    <small>4.414 Vote</small>
                </div>
            </div>
            <div class="col-6 ps-5" style="border-left: 2px solid #c7c7c7">
                <div class="d-flex align-items-center">
                    <div class="fa fa-heart text-danger me-2"></div>
                    <b>Masukan Watchlist</b>
                </div>
                <small>9.000 Orang</small>
            </div>
            <div class="d-flex w-100 bg-light mt-3">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center w-100" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Bioskop
                    </button>
                    <ul class="dropdown-menu">
                        @foreach ($listCinema['schedules'] as $schedule)
                        <li><a class="dropdown-item" href="?search-cinema={{ $schedule['cinema']['id'] }}">{{ $schedule['cinema']['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center w-100" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Sortir
                    </button>
                    @php
                        //ambil nilai tanda tanya ? di url : request()->get('paramas')
                        if (request()->get('sort-price')) {
                            //kalau di url ada ?sort-price
                            // cek jika nilai di url skrng ASC maka berikutnya jadi DSC
                            if (request()->get('sort-price') === 'ASC') {
                                $typePrice = 'DESC';
                            } else {
                                $typePrice = 'ASC';
                            }
                        }
                        // kalaua di url gaada ?sort-price berati baru pertama kali klik sortir, isi default jadi ASC
                        else $typePrice = 'ASC';

                        if (request()->get('sort-alfabet')) {
                            //kalau di url ada ?sort-price
                            // cek jika nilai di url skrng ASC maka berikutnya jadi DSC
                            if (request()->get('sort-alfabet') === 'ASC') {
                                $typeAlfabet = 'DESC';
                            } else {
                                $typeAlfabet = 'ASC';
                            }
                        }
                        // kalaua di url gaada ?sort-price berati baru pertama kali klik sortir, isi default jadi ASC
                        else $typeAlfabet = 'ASC';
                    @endphp
                    <ul class="dropdown-menu w-100">
                        {{-- href="?" digunkan untuk mengirimlkan query params melalui http method atau a href biasanya digunakan untuk sort, search, limit--}}
                        <li><a class="dropdown-item " href="?sort-price={{ $typePrice }}">Harga</a></li>
                        <li><a class="dropdown-item " href="?sort-alfabet={{ $typeAlfabet }}">Alfabet</a></li>
                    </ul>
                </div>
            </div>
            <div class="mb-5">
            @foreach ($movie['schedules'] as $schedule)
                <div class="w-100 my-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <i class="fa-solid fa-building"></i><b class="ms-2">{{ $schedule['cinema']['name']}}</b>
                        </div>
                        <div>
                            <b>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                        </div>
                    </div>
                    <br>
                    <small class="ms-3">{{ $schedule['cinema']['location']}}</small>
                    <div class="d-flex gap-3 ps-3 my-2">
                        @foreach ($schedule['hours'] as $index => $hours)
                        {{-- this : mengirimkan element html ini ke js untuk di manipulasi --}}
                            <div class="btn btn-secondary"style="cursor : pointer" onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)" >{{$hours}}</div>
                        @endforeach
                    </div>
                </div>
                <hr>
            @endforeach
            </div>
            <div class="w-100 p-2 text-center fixed-bottom btn btn-secondary" id="wrapBtn">
                {{-- disable button = kalau di a href (javascript : void(0)) --}}
                <a href="javascript:void(0)" id="btnTicket"><i class="fa-solid fa-ticket"></i> BELI TIKET</a>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script>
        // menyimpan element sebelumnya yg pernah di click
        let elementBefore = null;
        function selectedHour(scheduleId, hourId, el) {
            if (elementBefore) {
                // ubah styling css : style.property
                elementBefore.style.background = "";
                elementBefore.style.color = "";
                // property css kebab jadi camel (borderColor)
                elementBefore.style.borderColor = "";
            }
            // kasi warna ke lement baru
            el.style.background = "#112646";
            el.style.color = "white";
            el.borderColor = "#112646";
            // update element sebe;umnya pake mlement baru
            elementBefore = el;
        let wrapBtn = document.querySelector('#wrapBtn');
        let btnTicket = document.querySelector('#btnTicket')
        //kasi warna biru ke div wrap dan hilangkan warna abu
        // kasi warna abu dari bg light class bootsrap
        wrapBtn.classList.remove('bg-light');
        wrapBtn.style.background = "#112646";
        //siapkan route
        let url = "{{ route('schedule.show_seats', ['scheduleId' => ':scheduleId', 'hoursId' => ':hoursId']) }}"
        .replace(':scheduleId', scheduleId) // ubah parameter (:) dengaan value dari js
        .replace(':hoursId', hourId);
        //isi url ke href btnTicket
        btnTicket.href = url;
        btnTicket.style.color = 'white';
        }
    </script>
@endpush
