<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matkul extends Model
{
    use HasFactory;

    protected $table = 'matkuls';

    // guarded kebalikan dari fillable
    // array kosong berarti semua kolom boleh diisi
    protected $guarded = [];
}
