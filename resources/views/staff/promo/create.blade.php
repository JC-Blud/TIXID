@extends('templates.app')

@section('content')
    <div class="w-75 mx-auto my-5">
        <h4 class="mb-4">Tambah Promo</h4>

        <form action="{{ route('staff.promos.store') }}" method="POST">
            @csrf

            {{-- Promo Code --}}
            <div class="mb-3">
                <label for="promo_code" class="form-label">Kode Promo</label>
                <input type="text"
                       class="form-control @error('promo_code') is-invalid @enderror"
                       id="promo_code"
                       name="promo_code"
                       placeholder="Masukkan Kode Promo"
                       value="{{ old('promo_code') }}">
                @error('promo_code')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Type --}}
            <div class="mb-3">
                <label for="type" class="form-label">Tipe Promo</label>
                <select class="form-control @error('type') is-invalid @enderror"
                        id="type"
                        name="type">
                    <option value="" disabled {{ old('type') ? '' : 'selected' }}>Pilih tipe promo</option>
                    <option value="percent" {{ old('type') == 'percent' ? 'selected' : '' }}>% (Persen)</option>
                    <option value="rupiah" {{ old('type') == 'rupiah' ? 'selected' : '' }}>Rp (Rupiah)</option>
                </select>
                @error('type')
                    <small class="text-danger">{{ $message }}</small>
                @enderror   
            </div>

            {{-- Discount --}}
            <div class="mb-3">
                <label for="discount" class="form-label">Jumlah Potongan</label>
                <input type="number"
                       class="form-control @error('discount') is-invalid @enderror"
                       id="discount"
                       name="discount"
                       placeholder="Masukkan Jumlah Potongan"
                       value="{{ old('discount') }}">
                @error('discount')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Hidden agar promo langsung aktif --}}
            <input type="hidden" name="actived" value="1">

            {{-- Tombol --}}
            <div class="d-flex justify-content-end">
                <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
@endsection
