<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    // mengaktifkan sofdeletes : menghapus tanpa benar2 hilang di db
    use SoftDeletes;
    // mendaftarkan column-column selain yang bawaanya, selain id dan timestapmts softdeletes, agar dapat di isi datanya ke column
    protected $fillable= ['name','location'];
    //many di schedule jd jamak (s)
    public function schedules(){
        // panggil jenis relasi
        return $this->hasMany(Schedule::class);
    }
}
