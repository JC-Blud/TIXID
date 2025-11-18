@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Data Promo</h4>
            <div class="d-flex justify-content-end">
                <a href="{{route('staff.promos.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
                <a href="{{route('staff.promos.trash')}}" class="btn btn-secondary me-2">Riwayat</a>
                <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah Data</a>
            </div>
        </div>

        <table class="table table-bordered align-middle" id="promoTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode Promo</th>
                    <th>Tipe</th>
                    <th>Jumlah Potongan</th>
                    <th width="220px">Aksi</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
@endsection
@push('script')
<script>
    $(function(){
        $('#promoTable').DataTable({
            //memberi tanda load pas lagi memproses controller
            processing: true,
            // data yg disajikan di proses dicontroller (server side)
            serverSide: true,
            // route untutk menuju controller yg memproses datatable
            ajax: '{{ route('staff.promos.datatables') }}',
            // menentukan urutan td
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'promo_code', name: 'promo_code', orderable: true, searchable: true},
                {data: 'type', name: 'type', orderable: true, searchable: true},
                {data: 'discount', name: 'discount', orderable: true, searchable: true},
                {data: 'buttons', name: 'buttons', orderable: false, searchable: false},
                // kalau mau ditambah aksi order -> orderable : true, kalau ngga mau ada sort di data tersebut -> orderable : false
            ]
        })
    });
</script>
@endpush
