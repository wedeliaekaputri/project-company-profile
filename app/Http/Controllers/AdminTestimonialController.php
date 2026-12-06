<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminTestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'company'     => 'nullable|string|max:255',
            'message'     => 'required|string',
            'rating'      => 'required|integer|min:1|max:5',
        ]);

        Testimonial::create($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Data testimoni berhasil ditambahkan!');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'company'     => 'nullable|string|max:255',
            'message'     => 'required|string',
            'rating'      => 'required|integer|min:1|max:5',
        ]);

        $testimonial->update($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Data testimoni berhasil diperbarui!');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Data testimoni berhasil dihapus!');
    }

    public function exportPdf()
    {
        $testimonials = Testimonial::orderBy('id', 'asc')->get();

        $pdf = Pdf::loadView('admin.testimonials.pdf', compact('testimonials'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-data-testimoni.pdf');
    }
}