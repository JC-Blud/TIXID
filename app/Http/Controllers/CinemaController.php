<?php

namespace App\Http\Controllers;
use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\facades\Excel;
use App\Exports\CinemaExport;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //ambil semua data cinema
        // all() : mengambil semua data dari tabel
        $cinemas = Cinema::all();
        //kirim data ke view
        //compact('nama_variabel') : mengirim data ke view
        return view("admin.cinema.index", compact('cinemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.cinema.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'Nama bioskop tidak boleh kosong',
            'name.min' => 'Nama bioskop harus diisi minimal 3 karakter',
            'location.required' => 'Lokasi bioskop tidak boleh kosong',
            'location.min' => 'Lokasi bioskop harus diisi minimal 10 karakter',
        ]);
            $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success','Berhasil Membuat data!');
        }
        else {
            return redirect()->back()->with('error','Gagal! Silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //ambil data cinema berdasarkan id
        // find($id) : mencari data berdasarkan isi idnya sesuai dengan id
        $cinema = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cinema $cinema, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'Nama bioskop tidak boleh kosong',
            'name.min' => 'Nama bioskop harus diisi minimal 3 karakter',
            'location.required' => 'Lokasi bioskop tidak boleh kosong',
            'location.min' => 'Lokasi bioskop harus diisi minimal 10 karakter',
        ]);
        //kirim data
        // where : mencari data berdasarkan isi kolom tertentu
       $updateData = Cinema::where('id', $id)->update([
        'name' => $request->name,
        'location' => $request->location
        ]);
        //perpindahan halaman
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success','Berhasil Mengubah data!');
        }
        else {
            return redirect()->back()->with('error','Gagal! Silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cinema $cinema, $id)
    {
        $deleteData = Cinema::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.cinemas.index')->with('success','Berhasil Menghapus data!');
        }
        else {
            return redirect()->back()->with('failed','Gagal! Silahkan coba lagi');
        }
    }
    public function exportExcel(){
        $fileName = 'data-bioskop.xlsx';
        return Excel::download(new CinemaExport, $fileName);
    }

    public function trash()
    {
        //onlyTrashed() : mengambil data yang sudah dihapus, yg di deleted_at di php my admin, hanya filter tetap gunakan get()/first() untuk ambilnya
        $cinemas = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemas'));
    }
    public function restore($id)
    {
        //restore() : mengembalikan data yang sudah dihapus
        $cinema = Cinema::onlyTrashed()->find($id);
        // $schedule->restore(); mengembalikan data yang sudah dihapus
        $cinema->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        //forceDelete() : menghapus data secara permanen
        $cinema = Cinema::onlyTrashed()->find($id);
        // $schedule->forceDelete(); menghapus data secara permanen
        $cinema->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function dataForDataTables()
    {
        $cinema = Cinema::query();
        return DataTables::of($cinema)
        ->addIndexColumn()
        ->addColumn('buttons', function($data){
                $btnEdit = ' <a href="'. route('admin.cinemas.edit', $data['id']) . '" class="btn btn-warning">Edit</a>';
                $btnDelete = '
                <form action="' . route('admin.cinemas.delete', $data['id']) . '" method="POST">
                    ' . csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button>
                </form>';
            return '<div class="d-flex justify-content-center gap-3 m-0">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['buttons'])
        ->make(true);
    }

    public function listCinema()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        // Wherehas ('namarelasi',function($q) {...})
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q) {
            $q->where('activated', 1);
        })->get();
        return view('schedule.cinema-schedule', compact('schedules'));
    }
}
