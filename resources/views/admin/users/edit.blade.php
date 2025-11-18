@extends('templates.app')

@section('content')
<div class="w-75 block mx-auto mt-3">
        <div class="shadow-sm p-3 mb-2 rounded text-body-secodary"> Pengguna / Data / Edit </div>
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <h5 class="text-center">Ubah Data Petugas</h5>
        <form method="POST" action="{{ route('admin.users.update', $users->id) }}">
            {{-- csrf : token sebagai kunci agar data form bisa diakses sever/controller --}}
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama Staff</label>
                <input type="text" id="name" name="name" class="form-control" @error('name') is-invalid @enderror value="{{ $users->name }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" id="email" name="email" class="form-control" @error('email') is-invalid @enderror value="{{ $users->email }}">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="text" id="password" name="password" class="form-control" @error('password') is-invalid @enderror value="">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
                <button type="submit" class="btn btn-primary">Kirim Data</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-danger">Batal</a>
        </form>

    </div>

@endsection
