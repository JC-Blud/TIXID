@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end mb-5">
            <a href="{{ route('staff.schedules.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success')}}</div>
        @endif
        <h3 class="my-3">Data Sampah : Jadwal Tayangan</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Judul Film</th>
                <th>Aksi</th>
            </tr>
            @foreach ($schedules as $key => $schedule )
                <tr>
                    <td>{{$key+1}}</td>
                    <td>{{ $schedule['cinema']['name'] }}</td>
                    <td>{{ $schedule['movie']['title'] }}</td>
                    <td class="d-flex align-items-center justify-content-center">
                        <form action="{{route('staff.schedules.restore', $schedule['id'])}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success" type="submit">Kembalikan</button>
                        </form>
                        <form action="{{route('staff.schedules.delete_permanent', $schedule['id'])}}" method="POST" class="ms-2">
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
