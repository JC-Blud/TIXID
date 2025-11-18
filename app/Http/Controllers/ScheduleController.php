<?php

namespace App\Http\Controllers;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Exports\ScheduleExport;
use Maatwebsite\Excel\facades\Excel;
use Symfony\Contracts\Service\Attribute\Required;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();
        //width() : mengambil data detail daari relasi tidak hanya id nya
        $schedules = Schedule::with(['cinema', 'movie'])->get();
        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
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
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            //validasi item array (.) validaasi index ke berapapun (*)
            'hours.*' => 'required|date_format:H:i'

        ],[
            'cinema_id.required' => 'Bioskoop harus dipilih',
            'movie_id.required' => 'Film harus dipilih',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus angka',
            'hours.*.required' => 'Jam tayang harus diisi minimal satu data',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan jam:menit'
        ]);

        // pengecekan data berdaasarkan cinema id dan movie_id lalu ambil hours nya
        //value('hours) : hanya mengambil hours, tidak perlu data lain
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        //jika data bllm ada $hours akan NULL, agar tetap array gunakan ternary
        $hoursBefore = $hours ?? [];
        //gabungkan hours sebelumnya dengan yg baru ditambahkan
        $mergeHours = array_merge($hoursBefore, $request->hours);
        //hilangkan jam yang duplikat
        $newHours = array_unique($mergeHours);
        //update or create() jika cinema id dan movie id ada di schedule (update) jkalau belum (create)

        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ],[
            'price' => $request->price,
            'hours' => $newHours,

        ]);
        if ($createData){
            return redirect()->route('staff.schedules.index')->with('success','Berhasil menambahkan data');
        }
        else {
            return redirect()->back()->with('error', 'Gagal siahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // first() mengambil 1 data
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'

        ],[
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus angka',
            'hours.*.required' => 'Jam tayang harus diisi minimal satu data',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan jam:menit'
        ]);
        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => array_unique($request->hours),
        ]);
        if ($updateData){
            return redirect()->route('staff.schedules.index')->with('success','Berhasil mengubah data');
        }
        else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }
    public function exportExcel(){
        $fileName = 'data-Schedule.xlsx';
        return Excel::download(new ScheduleExport, $fileName);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menghapus data');
    }

    public function trash()
    {
        //onlyTrashed() : mengambil data yang sudah dihapus, yg di deleted_at di php my admin, hanya filter tetap gunakan get()/first() untuk ambilnya
        $schedules = Schedule::onlyTrashed()->with(['cinema', 'movie'])->get();
        return view('staff.schedule.trash', compact('schedules'));
    }
    public function restore($id)
    {
        //restore() : mengembalikan data yang sudah dihapus
        $schedule = Schedule::onlyTrashed()->find($id);
        // $schedule->restore(); mengembalikan data yang sudah dihapus
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        //forceDelete() : menghapus data secara permanen
        $schedule = Schedule::onlyTrashed()->find($id);
        // $schedule->forceDelete(); menghapus data secara permanen
        $schedule->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function dataForDataTables()
    {
        $schedules = Schedule::with(['cinema', 'movie'])->get();
        return DataTables::of($schedules)
        ->addIndexColumn()
        ->addColumn('location', function($data){
            return $data->cinema->name;
        })
        ->addColumn('name', function($data){
            return $data->movie->title;
        })
        ->addColumn('price', function($data){
            return 'Rp ' . number_format($data->price, 0, ',', '.');
        })
        ->addColumn('hours', function($data){
            $list = '<ul>';
            foreach($data->hours as $hour){
                $list .= '<li>' . date('H:i', strtotime($hour)) . '</li>';
            }
            $list .= '</ul>';
            return $list;
        })
        ->addColumn('buttons', function($data){
                $btnEdit = ' <a href="' . route('staff.schedules.edit', $data['id']) . '" class="btn btn-primary">Edit</a>';
                $btnDelete = '
                <form action="' . route('staff.schedules.delete', $data['id']) . '" method="POST">
                    ' . csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button>
                </form>';
            return '<div class="d-flex justify-content-center gap-3 m-0">' . $btnEdit . $btnDelete . '</div>';
        })
            ->rawColumns(['location', 'name','price', 'hours', 'buttons']) // agar kolom action di render sebagai HTML
            ->make(true);
    }
}
