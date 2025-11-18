<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;
use function PHPSTORM_META\type;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }

    public function create()
    {
        return view('staff.promo.create');
    }

public function store(Request $request)
{
    $request->validate([
        'promo_code' => 'required|unique:promos,promo_code',
        'type'       => 'required|in:percent,rupiah',
        'discount'   => 'required|numeric|min:1',
    ]);

    if ($request->type === 'percent' && $request->discount > 100) {
        return back()->withErrors(['discount' => 'Potongan persen maksimal 100%.'])->withInput();}
    if ($request->type === 'rupiah' && $request->discount < 1000) {
        return back()->withErrors(['discount' => 'Potongan Rupiah minimal Rp1000.'])->withInput();}

    $createData = Promo::create([
        'promo_code' => $request->promo_code,
        'type'       => $request->type,
        'discount'   => $request->discount,
    ]);

    return redirect()->route('staff.promos.index')->with('success', 'Berhasil menambahkan data!');
}

    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('staff.promo.edit', compact('promo'));
    }

    public function update(Request $request, $id)
    {
        $promo = Promo::findOrFail($id);

        $request->validate([
            'promo_code' => 'required|unique:promos,promo_code,' . $id,
            'type'       => 'required|in:percent,rupiah',
            'discount'   => 'required|numeric|min:1',

        ]);

        $promo->update([
            'promo_code' => $request->promo_code,
            'type'       => $request->type,
            'discount'   => $request->discount,
        ]);

        if ($request->type === 'percent' && $request->discount > 100) {
            return back()->withErrors(['discount' => 'Potongan persen maksimal 100%.'])->withInput();
        }

        if ($request->type === 'rupiah' && $request->discount < 1000) {
            return back()->withErrors(['discount' => 'Potongan Rupiah minimal Rp1000.'])->withInput();
        }

        return redirect()->route('staff.promos.index')
            ->with('success', 'Berhasil mengubah data!');
    }

    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();

        return redirect()->route('staff.promos.index')
            ->with('success', 'Berhasil menghapus data!');
    }
    public function exportExcel(){
        $fileName = 'data-Promo.xlsx';
        return Excel::download(new PromoExport, $fileName);
    }

     public function trash()
    {
        //onlyTrashed() : mengambil data yang sudah dihapus, yg di deleted_at di php my admin, hanya filter tetap gunakan get()/first() untuk ambilnya
        $promos = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promos'));
    }
    public function restore($id)
    {
        //restore() : mengembalikan data yang sudah dihapus
        $promo = Promo::onlyTrashed()->find($id);
        // $schedule->restore(); mengembalikan data yang sudah dihapus
        $promo->restore();
        return redirect()->route('staff.promos.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        //forceDelete() : menghapus data secara permanen
        $promo = Promo::onlyTrashed()->find($id);
        // $schedule->forceDelete(); menghapus data secara permanen
        $promo->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function dataForDataTables()
    {
        // siapkan query eloquent dari model Movie
        $promo = Promo::query();
        //DataTables::of($movies) : menyiapkan data untuk datatables, data yg diambil dari $movies
        return DataTables::of($promo)
            ->addIndexColumn() //memberikan nomor 1, 2, dst di column table
            ->addColumn('type', function ($promo) {
                if ($promo->type == 'percent') {
                    return '% (Persen)';
                } else {
                    return 'Rp (Rupiah)';
                }
            })
            ->addColumn('discount', function ($promo) {
                if ($promo->type == 'percent') {
                    return $promo->discount . '%';
                } else {
                    return 'Rp ' . number_format($promo->discount, 0, ',', '.');
                }
            })
            ->addColumn('buttons', function($data){
                $btnEdit = ' <a href="' . route('staff.promos.edit', $data['id']) . '" class="btn btn-primary">Edit</a>';
                $btnDelete = '
                <form action="' . route('staff.promos.delete', $data['id']) . '" method="POST">
                    ' . csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button>
                </form>';
            return '<div class="d-flex justify-content-center gap-3 m-0">' . $btnEdit . $btnDelete . '</div>';
        })
            ->rawColumns(['', 'buttons']) // agar kolom action di render sebagai HTML
            ->make(true); //mengembalikan response json yang sudah di olah oleh datatables
    }
}
