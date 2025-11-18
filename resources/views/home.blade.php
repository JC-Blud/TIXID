@extends('templates.app')

@section('content')
    @if (Session::get('logout'))
        <div class="alert alert-warning">{{Session::get('logout')}}</div>
    @endif
    @if (Session::get('Success'))
        {{-- Auth::user() : mengambil data pengguna, Auth::user()->fieldtableusers --}}
        <div class="alert alert-success w-100">{{Session::get('success')}}
            <b>Selamat Datang , {{Auth::user()->name}}</b>
        </div>
    @endif
    <div class="dropdown">
        <button class="btn btn-light dropdown-toggle d-flex align-items-center w-100" type="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="fa fa-location-dot me-2"></i>Bogor
        </button>
        <ul class="dropdown-menu w-100">
            <li><a class="dropdown-item " href="#">Bogor</a></li>
            <li><a class="dropdown-item " href="#">Jakarta</a></li>
            <li><a class="dropdown-item " href="#">Bandung</a></li>
        </ul>


    </div>

    <!-- Carousel wrapper -->
    <div id="carouselBasicExample" class="carousel slide carousel-fade" data-mdb-ride="carousel" data-mdb-carousel-init>
        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="2"
                aria-label="Slide 3"></button>
        </div>

        <!-- Inner -->
        <div class="carousel-inner" >
            <!-- Single item -->
            <div class="carousel-item active">
                <img src="//asset.tix.id/banner_promo_v2/0d369d4f-cc5e-44de-b436-d9d038d50830.webp" class="d-block w-100"
                    alt="Sunset Over the City" />
            </div>

            <!-- Single item -->
            <div class="carousel-item">
                <img src="//asset.tix.id/banner_promo_v2/53c72fee-74b3-4a40-9456-de0fc19ffef8.webp" class="d-block w-100"
                    alt="Canyon at Nigh" />
            </div>

            <!-- Single item -->
            <div class="carousel-item">
                <img src="//asset.tix.id/banner_promo_v2/a4c55541-6bd1-4a65-9c3f-717eb8633d23.webp" class="d-block w-100"
                    alt="Cliff Above a Stormy Sea" />
            </div>
        </div>
        <!-- Inner -->

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- Carousel wrapper -->

    <div class="container my-3">
        <div class="d-flex justify-content-between align-items-center w-100">
            <div class="mt-3">
                <h5>
                    <i class="fa-solid fa-clapperboard"></i> Sedang Tayang
                </h5>
            </div>
            <div>
                <a href="{{Route('home.movies.all')}}" class="btn btn-warning rounded-pill">Semua</a>
            </div>
        </div>
        <div class="d-flex my-3 gap-2">
            <a href="#" class="btn btn-outline-primary rounded-pill"
                style="padding: 5px 10px !importaant"><Small>Semua Film</Small></a>
            <a href="#" class="btn btn-outline-primary rounded-pill",;
                style="padding: 5px 10px !importaant"><Small>XXI</Small></a>
            <a href="#" class="btn btn-outline-primary rounded-pill"
                style="padding: 5px 10px !importaant"><Small>CGV</Small></a>
            <a href="#" class="btn btn-outline-primary rounded-pill"
                style="padding: 5px 10px !importaant"><Small>Cinepoli</Small></a>
        </div>
    </div>
    <div class="d-flex justify-content-center gap-2 my-3 ">
        @foreach ($movies as $item)
        <div class="card" style="width: 13rem;">
            <img src="{{ asset('storage/' . $item['poster']) }}" alt="Sunset Over The Sea" class="card-img-top"
            style="object-fit: cover; height: 350px;">
            <div class="card-body" style="padding: 0 !important">
                <p class="card-text text-center bg-primary py-2"><a href="{{ route('schedules.detail', $item['id']) }}"
                        class="text-warning" style="text-decoration: none;"><b>Beli Tiket</b></a></p>
            </div>
        </div>
        @endforeach
    </div>
    <div>

    </div>
@endsection
