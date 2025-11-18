@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end mb-5">
            <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success')}}</div>
        @endif
        <h3 class="my-3">Data Sampah : Promo</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Tipe</th>
                <th>Jumlah Potongan</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promos as $key => $promo )
                <tr>
                    <td>{{$key+1}}</td>
                    <td>{{ $promo->promo_code }}</td>
                    <td>{{ $promo->type }}</td>
                    <td>{{ $promo->discount }}</td>
                    <td class="d-flex align-items-center justify-content-center">
                        <form action="{{route('staff.promos.restore', $promo->id)}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success" type="submit">Kembalikan</button>
                        </form>
                        <form action="{{route('staff.promos.delete_permanent', $promo->id)}}" method="POST" class="ms-2">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger ms-2" type="submit" onclick="return confirm('Yakin mw dihapus ajh?')">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
