<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    // Mengaktifkan softdeletes : menghapus tanpa benar2 hilang di db
    use SoftDeletes;

    // mendaftarkan column2 selain yg bawaannya, selain id dan timestamps, softdeletes. agar dapat diisi datanya ke column tsb
    protected $fillable = ['name', 'location'];

    // mendefinisikan relasi, one to many (cinema ke schedule)
    // many di schedule, jadi nama fungsi jamak (s)
    public function schedules()
    {
        // panggil jenis relasinya
        // hasMany | hasOne
        return $this->hasMany(Schedule::class);
    }
}
