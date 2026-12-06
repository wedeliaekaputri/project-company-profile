<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portfolio; 
use App\Models\Testimonial;

class PortfolioController extends Controller
{
    public function home() {
        $testimonials = Testimonial::latest()->get();

        return view('home', compact('testimonials'));
    }

    public function jasaFotoVidio() {
        return view('jasa-foto-vidio');
    }

    public function jasaDesain() {
        return view('jasa-desain');
    }

    public function portfolio() {
        $portfolios = Portfolio::all(); 
        return view('portfolio', compact('portfolios'));
    }

    public function show($id) {
        $portfolio = Portfolio::findOrFail($id);
        return view('portfolio-detail', compact('portfolio'));
    }

    public function alurKerja() {
        return view('alur-kerja');
    }
}