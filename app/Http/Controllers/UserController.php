<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
        public function index()
    {
        //ambil semua data
        // all() : mengambil semua data dari tabel
        $users = User::whereIn('role',['staff','admin'])->get();
        //kirim data ke view
        //compact('nama_variabel') : mengirim data ke view
        return view("admin.users.index", compact('users'));
    }

      public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        // (request $request) class yg digunakan untuk mengambil value request, form get/post
        // Validasi
        $request->validate([
            //'nama_input' => 'validasi'
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            // email:dns -> memastikan email valid , @gmail, @smkwikrama dsb
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|min:8'
        ], [
            // Custom Tulisan Error
            'first_name.required' => 'Nama depan tidak boleh kosong',
            'first_name.min' => 'Nama depan harus diisi minimal 3 karakter',
            'last_name.required' => 'Nama belakang tidak boleh kosong',
            'last_name.min' => 'Nama belakang harus diisi minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email harus diisi dengan data valid',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus diisi minimal 8 karakter'
            // 'name_input' => 'Pesan'
        ]);

        // Proses kirim data
        $createUser = User::create([
            // .concat
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            // Hash : enkripsi data agar yg tersimpan di db karkter acak , untuk menghindari kebocoran data password
            'password' => Hash::make($request->password),
            // role diisi langsung dengan user, agar tdk mengakses admin/staff
            'role' => 'user'
        ]);

        // menentukan perpindahan halaman
        if ($createUser) {
            // redirect() : memindahakn halaman, route () : memanggil name route, with (): mengirimkan session data biasanya untuk notifikasi
            return redirect()->route('login')->with('ok', 'Berhasil membuat akun! Silahkan Login');
        } else {
            // back () : kembali ke halaman sebelumnya
            return redirect()->back()->with('error', 'Gagal! Sialah coba lagi');
        }
    }

public function storeStaff(Request $request)
{
    // Validasi
    $request->validate([
        'name' => 'required|min:3',
        'email' => 'required|email:dns|unique:users,email',
        'password' => 'required|min:8'
    ], [
        'name.required' => 'Nama staff tidak boleh kosong',
        'name.min' => 'Nama staff harus diisi minimal 3 karakter',
        'email.required' => 'Email tidak boleh kosong',
        'email.email' => 'Email harus diisi dengan data valid',
        'password.required' => 'Password tidak boleh kosong',
        'password.min' => 'Password harus diisi minimal 8 karakter'
    ]);

    // Proses kirim data
    $createUser = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'staff'
    ]);

    if ($createUser) {
        return redirect()->route('admin.users.index')->with('success', 'Berhasil menambahkan staff!');
    } else {
        return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi');
    }
}


       public function edit($id)
    {
        //ambil data user berdasarkan id
        // find($id) : mencari data berdasarkan isi idnya sesuai dengan id
        $users = User::find($id);
        return view('admin.users.edit', compact('users'));
    }

       public function update(Request $request, User $user, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'nullable|min:8'
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'name.min' => 'Nama harus diisi minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email harus diisi dengan data valid',
            'password.min' => 'Password harus diisi minimal 8 karakter',
        ]);
        //kirim data
        // where : mencari data berdasarkan isi kolom tertentu
       $updateData = User::where('id', $id)->update([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password)
        ]);
        //perpindahan halaman
        if ($updateData) {
            return redirect()->route('admin.users.index')->with('success','Berhasil Mengubah data!');
        }
        else {
            return redirect()->back()->with('error','Gagal! Silahkan coba lagi');
        }
    }

        public function destroy(User $user, $id)
    {
        $deleteData = User::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.users.index')->with('success','Berhasil Menghapus data!');
        }
        else {
            return redirect()->back()->with('failed','Gagal! Silahkan coba lagi');
        }
    }

    public function login(Request $request)
    {
        $request->validate(
            [
                'email' => 'required',
                'password' => 'required'
            ],
            [
                'email.required' => 'Email wajib di isi',
                'password.required' => 'Password wajib di isi'
            ]
        );
        $data = $request->only(['email', 'password']);

        if (Auth::attempt($data)) {
            // redirect() : memindahakn halaman, route () : memanggil name route, with (): mengirimkan session data biasanya untuk notifikasi
            // kalau admin ke dashboard, selain itu home
            if(Auth::user()->role == 'admin'){
                return redirect()->route('admin.dashboard')->with('Success', 'Berhasil Berhasil login');
            } elseif(Auth::user()->role == 'staff'){
                return redirect()->route('staff.promos.index')->with('login', 'Berhasil Login!');
            } else{
                return redirect()->route('home')->with('Success', 'Berhasil Berhasil login');
            }
        } else {
            // back () : kembali ke halaman sebelumnya
            return redirect()->back()->with('error', 'Gagal login! Sialah coba lagi');
        }
    }

    public function logout() {
        // menghapus sesi login
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil logout! Silahkan Login Kemabli untuk akses lengkap');
    }
    public function exportExcel(){
        $fileName = 'data-Petugas.xlsx';
        return Excel::download(new UserExport, $fileName);
    }

    public function trash()
    {
        //onlyTrashed() : mengambil data yang sudah dihapus, yg di deleted_at di php my admin, hanya filter tetap gunakan get()/first() untuk ambilnya
        $users = User::onlyTrashed()->get();
        return view('admin.users.trash', compact('users'));
    }
    public function restore($id)
    {
        //restore() : mengembalikan data yang sudah dihapus
        $user = User::onlyTrashed()->find($id);
        // $schedule->restore(); mengembalikan data yang sudah dihapus
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        //forceDelete() : menghapus data secara permanen
        $user = User::onlyTrashed()->find($id);
        // $schedule->forceDelete(); menghapus data secara permanen
        $user->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function dataForDataTables()
    {
        $users = User::query();
        return DataTables::of($users)
        ->addIndexColumn()
        ->addColumn('role', function($data){
            if($data['role'] == 'admin'){
                return '<span class="badge bg-primary">Admin</span>';
            } else{
                return '<span class="badge bg-warning">Staff</span>';
            }
        })
        ->addColumn('buttons', function($data){
                $btnEdit = ' <a href="'. route('admin.users.edit', $data['id']) . '" class="btn btn-warning">Edit</a>';
                $btnDelete = '
                <form action="' . route('admin.users.delete', $data['id']) . '" method="POST">
                    ' . csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button>
                </form>';
            return '<div class="d-flex justify-content-center gap-3 m-0">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['role', 'buttons'])
        ->make(true);
    }
}
