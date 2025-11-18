@extends('templates.app')

@section('content')

    <div class="w-75 block mx-auto mt-3">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <h5 class="text-center">Tambah Data Bioskop</h5>
        <form method="POST" action="{{ route('admin.cinemas.store') }}">
            {{-- csrf : token sebagai kunci agar data form bisa diakses sever/controller --}}
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama Bioskop</label>
                <input type="text" id="name" name="name" class="form-control" @error('name') is-invalid @enderror value="{{ old('name') }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">Lokasi</label>
                <textarea name="location" id="location" rows="5" class="form-control" @error('location')
                is-invalid @enderror>{{ old('location') }}</textarea>
                @error('location')  
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
                <a href="{{ route('admin.cinemas.index') }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Kirim Data</button>
        </form>
    </div>

@endsection
