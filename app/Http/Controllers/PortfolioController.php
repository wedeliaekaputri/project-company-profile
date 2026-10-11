<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portfolio; 

class PortfolioController extends Controller
{
    // Menu 1: Home
    public function home() {
        return view('home');
    }

    // Menu 2: Jasa Foto & Video
    public function jasaFotoVidio() {
        return view('jasa-foto-vidio');
    }

    // Menu 3: Jasa Desain
    public function jasaDesain() {
        return view('jasa-desain');
    }

    // Menu 4: Portofolio (Mengambil data dari database hasil seeder)
    public function portfolio() {
        $portfolios = Portfolio::all(); // Mengambil seluruh data portofolio
        return view('portfolio', compact('portfolios'));
    }

    // Menu Detail Portofolio (Saat salah satu kartu diklik)
    public function show($id) {
        $portfolio = Portfolio::findOrFail($id);
        return view('portfolio-detail', compact('portfolio'));
    }

    // Menu Tambahan: Alur Kerja / Cara Kerja JFJ
    public function alurKerja() {
        return view('alur-kerja');
    }
}