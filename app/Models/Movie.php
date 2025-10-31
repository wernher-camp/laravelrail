<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Movie;
use Illuminate\Database\Seeder;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = ['title','synopsis','year','cover'];
}
