<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\facades\Excel;
use App\Exports\MovieExport;
use PhpOffice\PhpSpreadsheet\Calculation\Statistical\Distributions\F;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    public function movieSchedules($movie_id, Request $request)
    {
        // Request $request ditambahkan untuk mengambil data dari form atau href="?"
        $sortPrice = $request['sort-price'];
        if ($sortPrice) {
            // karena mengurutkan berdasarkan rce yang ada di schedules mka sorting (orderBy) disimpan di relasi with schedules
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function($q) use ($sortPrice) {
                //$q mewakilkan model schedule
                // 'schedule' => function ($q) melakukan filter/menjalankan eloquent didalam relasi
                $q->orderBy('price', $sortPrice);
            }, 'schedules.cinema'])->first();
        }
        else {
             $movie = Movie::where('id', $movie_id)->with([
            'schedules', 'schedules.cinema'])->first();
        }

        //mengambil relasi didalam relasi
        //realsi cinema ada di schedule -> schedule.cinema(.)
            // dd($movie);
        //first karena 1 data film diambilnya satu

        $sortAlfabet = $request['sort-alfabet'];
        if ($sortAlfabet == 'ASC'){
            // ambil collection, collection haisl dari all, get, first dll
            // $movie->schedules mengacu ke data relasi schedules
            //sortBy : mengurutkan collection (ASC), orderBy mengurutkan query eloquent
            $movie->schedules = $movie->schedules->sortBy(function($schedule) {
                return $schedule->cinema->name; // mengurutkan berdasarkan name dari relasi cinema,
                // data yg dikembalikan yg sudah diurutkan ASC dari name di cinema
            })->values();
        }
        elseif ($sortAlfabet == 'DESC') {
            // kalau sort alfabet bukan ASC berati DESC gunakan sortByDesc (untuk mengurutkan secara DESC)
            $movie->schedules = $movie->schedules->sortByDesc(function($schedule) {
                return $schedule->cinema->name;
            })->values();
            //values() :
        }

        $searchCinema = $request['search-cinema'];
        if ($searchCinema) {
            //filter collection ambil relasi schedules hanya yg cinema_id sesuai dgn yg dicari
            $movie->schedules = $movie->schedules->where('cinema_id', $searchCinema)->values();
        }
        $listCinema = Movie::where('id', $movie_id)->with('schedules.cinema')->first();

        return view('schedule.detail-film', compact('movie', 'listCinema'));
    }

    /**
     * Display a listing of the resource.
     */
    public function home()
    {
      //format pencaarian data : where('column','operator','value')
      //operator : =(tidak usah ditulis), <, >, <=, >=, <>
      //format mengurutkan data : orderBy('column','ASC/DESC')
      // ASC a-z/0-9, DESC z-a/9-0
      //get() -> mengambil semua data hasil filter
      //limit() -> membatasi jumlah data yang diambil
      //firt() -> mengambil satu data pertama
      $movies = Movie::where('activated', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovie(Request $request){
        //ambil data dari input name="search_movie"
        $title = $request->search_movie;
        if($title != ""){
            // operator LIKE : mencari data yang mirip/mengandung kata tertentu
            // % digunakan untuk mengaktifkan LIKE
            // %kata : mencari kata belakang
            // kata% : mencari kata diawal
            // %kata% : mencari kata di mana saja
            $movies = Movie::where('title', 'LIKE', '%' . $title . '%')->where('activated',
             1)->orderBy('created_at', 'DESC')->get();
        } else {
             $movies = Movie::where('activated', 1)->orderBy('created_at', 'DESC')->get();
        }
        return view('movies', compact('movies'));
    }

    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $movies =  Movie::all();
        return view('admin.movie.create', compact('movies'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,)
    {
        //cek seluruh request (data yang dikirim dari form)
        // dd($request->all());
        $request->validate([
            'title' => 'required|string|min:4',
            'duration' => 'required',
            'genre' => 'required|string',
            'director' => 'required|string',
            'age_rating' => 'required|numeric',
            // mimes : jenis file yang diizinkan
            'poster' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'required|min:10'
        ],
        [
            'title.required' => 'Judul wajib diisi',
            'title.min' => 'Judul minimal 4 karakter',
            'duration.required' => 'Durasi wajib diisi',
            'genre.required' => 'Genre Film wajib diisi',
            'director.required' => 'Director wajib diisi',
            'age_rating.required' => 'Rating wajib diisi',
            'age_rating.numeric' => 'Rating harus berupa angka',
            'poster.required' => 'Poster wajib diupload',
            'poster.mimes' => 'Format gambar harus jpeg, png, jpg, gif, svg',
            'description.required' => 'Deskripsi wajib diisi',
            'description.min' => 'Deskripsi minimal 10 karakter'
        ]);

        //request->file('name_input') -> mengambil data file yang diupload
        $gambar = $request->file('poster');
        //buat nama baru, nama acak untuk membedakan nama tiap file, akan menjadi abcde-poster.jpg/png
        $namaGambar = Str::random(5) . '-poster.' . $gambar->getClientOriginalExtension();
        //storeAs untuk menyimpan file ke folder public/storage , format storeAs('nama folder','nama file')
        //hasil storeAs berupa alamat penyimpanan file, visibility public/private
        $path = $gambar->storeAs('poster', $namaGambar, 'public');

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            // yg disimpan di db lokasi file nya dari storeAs() -> path
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);
        if($createData){
            return redirect()->route('admin.movies.index')->with('success','Data Berhasil Ditambahkan');
        } else {
            return redirect()->route('admin.movies.create')->with('error','Data Gagal Ditambahkan, silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movies = Movie::find($id);
        return view('admin.movie.edit', compact('movies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         //cek seluruh request (data yang dikirim dari form)
        // dd($request->all());
        $request->validate([
            'title' => 'required|string|min:4',
            'duration' => 'required',
            'genre' => 'required|string',
            'director' => 'required|string',
            'age_rating' => 'required|numeric',
            // mimes : jenis file yang diizinkan
            'poster' => 'mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'required|min:10'
        ],
        [
            'title.required' => 'Judul wajib diisi',
            'title.min' => 'Judul minimal 4 karakter',
            'duration.required' => 'Durasi wajib diisi',
            'genre.required' => 'Genre Film wajib diisi',
            'director.required' => 'Director wajib diisi',
            'age_rating.required' => 'Rating wajib diisi',
            'age_rating.numeric' => 'Rating harus berupa angka',
            'poster.mimes' => 'Format gambar harus jpeg, png, jpg, gif, svg',
            'description.required' => 'Deskripsi wajib diisi',
            'description.min' => 'Deskripsi minimal 10 karakter'
        ]);
        //data sebelumnya
            $movie = Movie::find($id);
            //jika ada file poster baru
            if ($request->file('poster')) {
                $fileSebelumnya = storage_path("app/public/" . $movie['poster']);
                if (file_exists($fileSebelumnya)) {
                    //unlink untuk menghapus file, @ untuk menghindari error jika file tidak ditemukan
                    unlink($fileSebelumnya);
                }

            //request->file('name_input') -> mengambil data file yang diupload
            $gambar = $request->file('poster');
            //buat nama baru, nama acak untuk membedakan nama tiap file, akan menjadi abcde-poster.jpg/png
            $namaGambar = Str::random(5) . '-poster.' . $gambar->getClientOriginalExtension();
            //storeAs untuk menyimpan file ke folder public/storage , format storeAs('nama folder','nama file')
            //hasil storeAs berupa alamat penyimpanan file, visibility public/private
            $path = $gambar->storeAs('poster', $namaGambar, 'public');

        }

        $update = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            // ternary : (if, jika ada ambil)
            // yg disimpan di db lokasi file nya dari storeAs() -> path
            'poster' => $path ?? $movie['poster'],
            'description' => $request->description
        ]);
        if($update){
            return redirect()->route('admin.movies.index')->with('success','Data Berhasil Diupdate');
        } else {
            return redirect()->back()->with('error','Data Gagal Diupdate, silahkan coba lagi');
        }
    }

    public function patch($id)
    {
        $movie = Movie::findOrFail($id);

        $movie->update([
            'activated' => 0
        ]);
        return redirect()->route('admin.movies.index')->with('success', 'Status berhasil diubah!');

    }

    public function dataChart()
    {
        $movieActive = Movie::where('activated', 1)->count();
        $movieNonActive = Movie::where('activated', 0)->count();

        $labels = ['Film Aktif', 'Film Non Aktif'];
        $data = [$movieActive, $movieNonActive];

       return response()->json([
            'labels'=> $labels,
            'data'=> $data,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie, $id)
    {
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules){
            return redirect()->route('admin.movies.index')->with('error', 'Gagal menghapus data, karena masih ada jadwal film yang menggunakan data ini!');
        }
        $deleteData = Movie::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.movies.index')->with('success','Berhasil Menghapus data!');
        }
        else {
            return redirect()->back()->with('error','Gagal! Silahkan coba lagi');
        }
    }

    //export
    public function exportExcel(){
        $fileName = 'data-film.xlsx';
        return Excel::download(new MovieExport, $fileName);
    }

    public function trash()
    {
        //onlyTrashed() : mengambil data yang sudah dihapus, yg di deleted_at di php my admin, hanya filter tetap gunakan get()/first() untuk ambilnya
        $movies = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movies'));
    }
    public function restore($id)
    {
        //restore() : mengembalikan data yang sudah dihapus
        $movie = Movie::onlyTrashed()->find($id);
        // $schedule->restore(); mengembalikan data yang sudah dihapus
        $movie->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        //forceDelete() : menghapus data secara permanen
        $movie = Movie::onlyTrashed()->find($id);
        $movie->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function dataForDataTables(){
        // siapkan query eloquent dari model Movie
        $movies = Movie::query();
        //DataTables::of($movies) : menyiapkan data untuk datatables, data yg diambil dari $movies
        return DataTables::of($movies)
            ->addIndexColumn() //memberikan nomor 1, 2, dst di column table
            //addColumn menambahkan data selain dari table movies, digunakan untuk button aksi dan data yang perlu dimanipulasi
            ->addColumn('imgPoster', function($data){
                $urlImage = asset('storage') . '/' . $data['poster'];
                // menabahknan data baru bernama imgPoster dengan hasil tag img yang linknya udah nyambung ke storage "' untuk konten ke variable
                return '<img src="'.$urlImage. '" width="150px" />';
            })
            ->addColumn('activatedBadge', function($data) {
                //membuat data activatedBadge, yang akan menegembalkan badge warna sesuai status activated
                //jika activated = 1 (aktif) maka badge hijau, selain itu merah
                if ($data->activated == 1) {
                    return '<span class="badge bg-success">Aktif</span>';
                } else {
                    return '<span class="badge bg-danger">Non-Aktif</span>';
                }
            })
            ->addColumn('buttons', function($data){
                $btnDetail = '<button class="btn btn-secondary" onclick=\'showModal('. json_encode($data) .')\'>Detail</button>';
                $btnEdit = ' <a href="' . route('admin.movies.edit', $data['id']) . '" class="btn btn-primary">Edit</a>';
                $btnDelete = '
                <form action="' . route('admin.movies.delete', $data['id']) . '" method="POST">
                    ' . csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button>
                </form>';
                $btnNonAktif = '';
                if ($data->activated == 1){
                    $btnNonAktif = '
                <form action="' . route('admin.movies.patch', $data['id']) . '" method="POST">
                    ' . csrf_field() .
                     method_field('PATCH') . '
                    <input type="hidden" name="activated" value="0">
                    <button type="submit" class="btn btn-warning ms-2">Non-Aktifkan</button>
                </form>';
                }
            return '<div class="d-flex justify-content-center gap-3 m-0">' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        //rawColumns : mendaftarkan kolom yang dib  uat di addColumn
        ->rawColumns(['imgPoster', 'activatedBadge', 'buttons'])
        ->make(true);   // mengubah query menjadi JSON (format yg bisa dibaca datatables)
    }
}
