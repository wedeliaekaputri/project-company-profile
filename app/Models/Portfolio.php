<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    // Ganti atau sesuaikan jika nama tabelmu 'portfolio' (bukan 'portfolios')
    // protected $table = 'portfolio';

    protected $guarded = [];
}