@extends('templates.app')

@section('content')
    <div class="container mt-4 d-flex justify-content-end">
        <a href="{{ route('cinemas.list') }}" class="btn btn-secondary me-2">Kembali</a>
    </div>
    <div class="card container mt-4 mb-6">
        <div class="card-body">
            {{-- karena data schedule diambjl dengan get(--}}
            <h5 style="color:black; font-weight: bold; cursor: not-allowed">{{ $schedules[0]['cinema']['name'] }}</h5>
            <i class="fa-solid fa-location-dot me-3"></i>{{ $schedules[0]['cinema']['location'] }}
            <hr>
            @foreach ($schedules as $schedule)
                <div class="my-2 mx-">
                    <div class="d-flex">
                        <div class="my-3" style="width: 150px; height: 200px;">
                            <img src=" {{asset('storage/' . $schedule['movie']['poster'])}}" alt="" class="w-100">
                        </div>
                        <div class="ms-5 mt-4 ">
                            <h5>{{ $schedule['movie']['title'] }}</h5>
                            <table>
                                <tr>
                                    <td><b class="text-secondary">Genre</b></td>
                                    <td class="px-3"></td>
                                    <td>{{ $schedule['movie']['genre'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Durasi</b></td>
                                    <td class="px-3"></td>
                                    <td>{{ $schedule['movie']['duration'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Sutradara</b></td>
                                    <td class="px-3"></td>
                                    <td>{{ $schedule['movie']['director'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Rating Usia</b></td>
                                    <td class="px-3"></td>
                                    <td><span class="badge badge-danger">{{ $schedule['movie']['age_rating'] }}</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-between ">
                            <div>
                                <b>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                            </div>
                        </div>

                        <div class="d-flex gap-3 ps-3 my-2">
                            @foreach ($schedule['hours'] as $index => $hours)
                            {{-- this : mengirimkan element html ini ke js untuk di manipulasi --}}
                                <div class="btn btn-secondary"style="cursor : pointer" onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)" >{{$hours}}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <hr>
            @endforeach
        </div>
    </div>
    <div class="w-100 p-2 text-center fixed-bottom btn btn-secondary " id="wrapBtn">
        {{-- disable button = kalau di a href (javascript : void(0)) --}}
        <a href="javascript:void(0)" id="btnTicket"><i class="fa-solid fa-ticket"></i> BELI TIKET</a>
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
