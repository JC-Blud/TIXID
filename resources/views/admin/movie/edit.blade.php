@extends('templates.app'   )
@section('content')

    <div class="w-75 mx-auto my-5">
        <form action="{{ route('admin.movies.update', $movies->id) }}" method="POST" enctype=multipart/form-data>
            {{-- //enctype=multipart/form-data  untuk mengambil data file --}}
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-6">
                    <label for="title" class="form-label">Judul Film</label>
                    <input type="text" class="form-control" id="title" name="title"  placeholder="Masukan Judul Film"  @error('title') class="is-invalid" @enderror value="{{$movies->title}}">
                    @error('title')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="duration" class="form-label">Durasi Film</label>
                    <input type="time" class="form-control" id="duration" name="duration" @error('duration') class="is-invalid" @enderror value="{{$movies->duration}}">
                    @error('duration')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                @error('title')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="genre" class="form-label">Genre Film</label>
                    <input type="text" class="form-control" id="genre" name="genre" placeholder="Masukan Genre" @error('genre') is-invalid @enderror value="{{$movies->genre}}">
                    @error('genre')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="director" class="form-label">Sutradara</label>
                    <input type="text" class="form-control" id="director" name="director" placeholder="Masukan Nama Sutradara" @error('director') is-invalid @enderror value="{{$movies->director}}">
                    @error('director')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="age_rating" class="form-label">Usia Minimal</label>
                    <input type="number" class="form-control" id="age_rating" name="age_rating" placeholder="Masukan Usia Minimal" @error('age_rating') class="is-invalid" @enderror value="{{$movies->age_rating}}">
                    @error('age_rating')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="poster" class="form-label">Poster Film</label>
                    <img src="{{ asset('storage/' . $movies['poster'])}}" width="120" class="d-block mx-auto">
                    <input type="file" class="form-control" id="poster" name="poster" @error('poster') is-invalid @enderror value="{{old('poster')}}">
                    @error('poster')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
            </div>
            <div class="mb-3">
                    <label for="description" class="form-label">Sinopsis Film</label>
                    <textarea class="form-control" id="description" name="description" rows="5" placeholder="Masukan Sinopsis Film" @error('description') class="is-invalid" @enderror>{{$movies->description}}</textarea>
                    @error('description')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
            </div>
            <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary me-2">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
@endsection
