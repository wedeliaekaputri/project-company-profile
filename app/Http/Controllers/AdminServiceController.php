<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminServiceController extends Controller
{
    private array $allowedTypes = [
        'foto_video' => 'Jasa Foto & Video',
        'desain' => 'Jasa Desain',
    ];

    private function resolveType(string $type): string
    {
        abort_unless(array_key_exists($type, $this->allowedTypes), 404);

        return $type;
    }

    public function index(string $type)
    {
        $type = $this->resolveType($type);
        $services = Service::where('type', $type)->latest()->get();

        return view('admin.services.index', [
            'type' => $type,
            'pageTitle' => $this->allowedTypes[$type],
            'services' => $services,
        ]);
    }

    public function create(string $type)
    {
        $type = $this->resolveType($type);

        return view('admin.services.form', [
            'type' => $type,
            'pageTitle' => $this->allowedTypes[$type],
            'service' => null,
        ]);
    }

    public function store(Request $request, string $type)
    {
        $type = $this->resolveType($type);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'price' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:Active,Archived'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store("services/{$type}", 'public');
        }

        Service::create([
            'type' => $type,
            'title' => $validated['title'],
            'price' => $validated['price'] ?? null,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.services.index', $type)
            ->with('success', "Data {$this->allowedTypes[$type]} berhasil ditambahkan.");
    }

    public function edit(string $type, int $id)
    {
        $type = $this->resolveType($type);
        $service = Service::where('type', $type)->findOrFail($id);

        return view('admin.services.form', [
            'type' => $type,
            'pageTitle' => $this->allowedTypes[$type],
            'service' => $service,
        ]);
    }

    public function update(Request $request, string $type, int $id)
    {
        $type = $this->resolveType($type);
        $service = Service::where('type', $type)->findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'price' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:Active,Archived'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $data = [
            'title' => $validated['title'],
            'price' => $validated['price'] ?? null,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ];

        if ($request->hasFile('image')) {
            if ($service->image && Storage::disk('public')->exists($service->image)) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $request->file('image')->store("services/{$type}", 'public');
        }

        $service->update($data);

        return redirect()
            ->route('admin.services.index', $type)
            ->with('success', "Data {$this->allowedTypes[$type]} berhasil diperbarui.");
    }

    public function destroy(string $type, int $id)
    {
        $type = $this->resolveType($type);
        $service = Service::where('type', $type)->findOrFail($id);

        if ($service->image && Storage::disk('public')->exists($service->image)) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return redirect()
            ->route('admin.services.index', $type)
            ->with('success', "Data {$this->allowedTypes[$type]} berhasil dihapus.");
    }
}