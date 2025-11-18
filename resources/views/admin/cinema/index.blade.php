@extends('templates.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-end">
        <a href="{{route('admin.cinemas.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        <a href="{{route('admin.cinemas.trash')}}" class="btn btn-secondary me-2">Riwayat</a>
        <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success">Tambah Data</a>
    </div>
        @if (session('failed'))
        <div class="alert alert-danger mt-3">
            {{ session('failed') }}
        </div>

    @endif
    @if (session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>

    @endif
    <table class="table table-responsive table-bordered mt-3" id="cinemaTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody">

        </tbody>
    </table>
</div>
@endsection 
@push('script')
<script>
    $(function(){
        $('#cinemaTable').DataTable({
            //memberi tanda load pas lagi memproses controller
            processing: true,
            // data yg disajikan di proses dicontroller (server side)
            serverSide: true,
            // route untutk menuju controller yg memproses datatable
            ajax: '{{ route('admin.cinemas.datatables') }}',
            // menentukan urutan td
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name', orderable: true, searchable: true},
                {data: 'location', name: 'location', orderable: true, searchable: true},
                {data: 'buttons', name: 'buttons', orderable: false, searchable: false},
                // kalau mau ditambah aksi order -> orderable : true, kalau ngga mau ada sort di data tersebut -> orderable : false
            ]
        })
    });
</script>
@endpush
