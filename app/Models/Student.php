<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    //protected $table = 'students';  jika sudah buat Student dan di database student maka tidak perlu membuat ini
    //protected $primaryKey = '';  //jika primary key udah id tidak perlu menggunakan ini
    //protected $keyType = 'string'; //jika primary key nya string
    // public $timestamps = false; //jika da careated at dan update  tidak ada maka beri nilai false


}
