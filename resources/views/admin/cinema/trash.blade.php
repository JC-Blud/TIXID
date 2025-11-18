@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end mb-5">
            <a href="{{ route('admin.cinemas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success')}}</div>
        @endif
        <h3 class="my-3">Data Sampah : Cinema</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama Cinema</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            @foreach ($cinemas as $key => $cinema )
                <tr>
                    <td>{{$key+1}}</td>
                    <td>{{ $cinema->name }}</td>
                    <td>{{ $cinema->location }}</td>
                    <td class="d-flex align-items-center justify-content-center">
                        <form action="{{route('admin.cinemas.restore', $cinema->id)}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success" type="submit">Kembalikan</button>
                        </form>
                        <form action="{{route('admin.cinemas.delete_permanent', $cinema->id)}}" method="POST" class="ms-2">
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
