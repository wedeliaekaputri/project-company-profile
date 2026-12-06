<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Testimonial;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminProjectController extends Controller
{
    public function dashboard()
    {
        $totalPortfolio = Portfolio::count();
        $totalUsers = User::count();
        $totalTestimonials = Testimonial::count();

        return view('admin.index', compact('totalPortfolio', 'totalUsers', 'totalTestimonials'));
    }

    public function index()
    {
        $projects = Portfolio::latest()->get();

        return view('admin.portfolio.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.portfolio.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'klien' => 'nullable|string|max:255',
            'tahun' => 'nullable|string|max:10',
            'status' => 'required|in:Active,Archived',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Simpan gambar langsung ke public/images/portfolio agar langsung tampil di admin & frontend
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . preg_replace('/\s+/', '-', $file->getClientOriginalName());
            $file->move(public_path('images/portfolio'), $namaFile);
            $gambarPath = 'images/portfolio/' . $namaFile;
        }

        $table = (new Portfolio())->getTable();
        $data = [];

        if (Schema::hasColumn($table, 'judul')) {
            $data['judul'] = $request->judul;
        } elseif (Schema::hasColumn($table, 'title')) {
            $data['title'] = $request->judul;
        }

        if (Schema::hasColumn($table, 'kategori')) {
            $data['kategori'] = $request->kategori;
        } elseif (Schema::hasColumn($table, 'category')) {
            $data['category'] = $request->kategori;
        }

        if (Schema::hasColumn($table, 'deskripsi')) {
            $data['deskripsi'] = $request->deskripsi;
        } elseif (Schema::hasColumn($table, 'description')) {
            $data['description'] = $request->deskripsi;
        }

        if (Schema::hasColumn($table, 'klien')) {
            $data['klien'] = $request->klien ?: '-';
        }

        if (Schema::hasColumn($table, 'tahun')) {
            $data['tahun'] = $request->tahun ?: date('Y');
        }

        if (Schema::hasColumn($table, 'status')) {
            $data['status'] = $request->status ?: 'Active';
        }

        if (Schema::hasColumn($table, 'gambar')) {
            $data['gambar'] = $gambarPath;
        } elseif (Schema::hasColumn($table, 'image')) {
            $data['image'] = $gambarPath;
        }

        Portfolio::create($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Data portfolio berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $portfolio = Portfolio::findOrFail($id);

        return view('admin.portfolio.edit', compact('portfolio'));
    }

    public function update(Request $request, $id)
    {
        $portfolio = Portfolio::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'klien' => 'nullable|string|max:255',
            'tahun' => 'nullable|string|max:10',
            'status' => 'required|in:Active,Archived',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $table = $portfolio->getTable();
        $data = [];

        if (Schema::hasColumn($table, 'judul')) {
            $data['judul'] = $request->judul;
        } elseif (Schema::hasColumn($table, 'title')) {
            $data['title'] = $request->judul;
        }

        if (Schema::hasColumn($table, 'kategori')) {
            $data['kategori'] = $request->kategori;
        } elseif (Schema::hasColumn($table, 'category')) {
            $data['category'] = $request->kategori;
        }

        if (Schema::hasColumn($table, 'deskripsi')) {
            $data['deskripsi'] = $request->deskripsi;
        } elseif (Schema::hasColumn($table, 'description')) {
            $data['description'] = $request->deskripsi;
        }

        if (Schema::hasColumn($table, 'klien')) {
            $data['klien'] = $request->klien ?: '-';
        }

        if (Schema::hasColumn($table, 'tahun')) {
            $data['tahun'] = $request->tahun ?: date('Y');
        }

        if (Schema::hasColumn($table, 'status')) {
            $data['status'] = $request->status;
        }

        // Jika ada gambar baru di-upload, simpan dan hapus gambar lama jika ada
        if ($request->hasFile('gambar')) {
            $gambarLama = $portfolio->gambar ?? $portfolio->image ?? null;
            if ($gambarLama && file_exists(public_path($gambarLama)) && str_starts_with($gambarLama, 'images/portfolio/')) {
                @unlink(public_path($gambarLama));
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . preg_replace('/\s+/', '-', $file->getClientOriginalName());
            $file->move(public_path('images/portfolio'), $namaFile);
            $gambarPath = 'images/portfolio/' . $namaFile;

            if (Schema::hasColumn($table, 'gambar')) {
                $data['gambar'] = $gambarPath;
            } elseif (Schema::hasColumn($table, 'image')) {
                $data['image'] = $gambarPath;
            }
        }

        $portfolio->update($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Data portfolio berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $portfolio = Portfolio::findOrFail($id);

        $gambarLama = $portfolio->gambar ?? $portfolio->image ?? null;
        if ($gambarLama && file_exists(public_path($gambarLama)) && str_starts_with($gambarLama, 'images/portfolio/')) {
            @unlink(public_path($gambarLama));
        }

        $portfolio->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Data portfolio berhasil dihapus!');
    }

    public function exportPdf()
    {
        ini_set('memory_limit', '512M');
        set_time_limit(120);

        $projects = Portfolio::orderBy('id', 'asc')->get();

        $pdf = Pdf::loadView('admin.portfolio.pdf', compact('projects'))
            ->setPaper('a4', 'landscape')
            ->setOption('isRemoteEnabled', true);

        return $pdf->stream('laporan-data-portfolio.pdf');
    }
}