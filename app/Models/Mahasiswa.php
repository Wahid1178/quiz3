<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;


class Mahasiswa extends Model
{
    protected $fillable = [
        'nama', 'nim', 'semester', 'foto'
    ];
}
