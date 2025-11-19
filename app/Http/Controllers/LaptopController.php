<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaptopController extends Controller
{
    public function index(Request $request)
    {
        $query = Laptop::query();

        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $laptops = $query->paginate(10)->withQueryString();
        $brands = Laptop::select('brand')->distinct()->pluck('brand');

        return view('admin.laptops.index', compact('laptops', 'brands'));
    }

    public function create()
    {
        return view('admin.laptops.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'brand'         => 'required|string|max:255',
            'spec.processor' => 'required|string|max:255',
            'spec.ram'      => 'required|string|max:255',
            'spec.vga'      => 'required|string|max:255',
            'spec.storage'  => 'required|string|max:255',
            'spec.others'   => 'nullable|string|max:255',
            'stock'         => 'required|integer|min:0',
            'price_per_day' => 'required|numeric|min:0',
            'harga_asli'    => 'nullable|numeric|min:0',
            'deskripsi'     => 'nullable|string',
            'photos.*'      => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        try {
            $lastLaptop = Laptop::orderBy('id', 'desc')->first();
            $newNumber = $lastLaptop ? (int) substr($lastLaptop->code, 3) + 1 : 1;
            $code = 'LTP' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

            // Handle spec sebagai array
            $spec = [
                'processor' => $request->spec['processor'],
                'ram' => $request->spec['ram'],
                'vga' => $request->spec['vga'],
                'storage' => $request->spec['storage'],
                'others' => $request->spec['others'] ?? ''
            ];

            // Handle photo upload sebagai array
            $photoNames = [];
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $file) {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads'), $filename);
                    $photoNames[] = $filename;
                }
            }

            // Create laptop dengan data array
            Laptop::create([
                'code'          => $code,
                'name'          => $request->name,
                'brand'         => $request->brand,
                'spec'          => $spec,
                'stock'         => $request->stock,
                'price_per_day' => $request->price_per_day,
                'harga_asli'    => $request->harga_asli,
                'deskripsi'     => $request->deskripsi,
                'photo_path'    => $photoNames,
            ]);

            return redirect()->route('laptops.index')
                ->with('success', "✅ Laptop berhasil ditambahkan! (Kode: {$code})");
        } catch (\Exception $e) {
            return back()->with('error', '❌ Gagal menambahkan laptop: ' . $e->getMessage());
        }
    }

    public function edit(Laptop $laptop)
    {
        return view('admin.laptops.edit', compact('laptop'));
    }

    public function update(Request $request, $id)
    {
        $laptop = Laptop::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string',
            'spec.processor' => 'required|string|max:255',
            'spec.ram' => 'required|string|max:255',
            'spec.vga' => 'required|string|max:255',
            'spec.storage' => 'required|string|max:255',
            'spec.others' => 'nullable|string|max:255',
            'price_per_day' => 'required|numeric',
            'stock' => 'required|integer',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle existing photos
        $existingPhotos = $request->existing_photos ?? [];
        $photos = $existingPhotos;

        // Handle new photos
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads'), $filename);
                $photos[] = $filename;
            }
        }

        // Handle spec sebagai array
        $spec = [
            'processor' => $request->spec['processor'],
            'ram' => $request->spec['ram'],
            'vga' => $request->spec['vga'],
            'storage' => $request->spec['storage'],
            'others' => $request->spec['others'] ?? ''
        ];

        // Update data laptop dengan array
        $laptop->update([
            'name' => $request->name,
            'brand' => $request->brand,
            'price_per_day' => $request->price_per_day,
            'harga_asli' => $request->harga_asli,
            'stock' => $request->stock,
            'deskripsi' => $request->deskripsi,
            'spec' => $spec,
            'photo_path' => $photos,
        ]);

        return redirect()->route('laptops.index')->with('success', 'Laptop berhasil diperbarui!');
    }

    public function destroy(Laptop $laptop)
    {
        try {
            // Hapus semua foto
            if (is_array($laptop->photo_path)) {
                foreach ($laptop->photo_path as $photo) {
                    $path = public_path('uploads/' . $photo);
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
            }

            $laptop->delete();

            return redirect()->route('laptops.index')
                ->with('success', '🗑️ Laptop berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Gagal menghapus laptop: ' . $e->getMessage());
        }
    }

    public function deletePhoto($id, $photoIndex)
    {
        $laptop = Laptop::findOrFail($id);
        $photos = $laptop->photo_path ?? [];

        if (isset($photos[$photoIndex])) {
            // Hapus file dari storage
            $photoToDelete = $photos[$photoIndex];
            $path = public_path('uploads/' . $photoToDelete);
            if (file_exists($path)) {
                unlink($path);
            }

            // Hapus dari array dan update
            unset($photos[$photoIndex]);
            $laptop->update([
                'photo_path' => array_values($photos)
            ]);

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Foto tidak ditemukan'], 404);
    }

    public function show($id)
{
    $laptop = Laptop::findOrFail($id);

    // Ambil 4 laptop acak lain (kecuali yang sedang dibuka)
    $relatedLaptops = Laptop::where('id', '!=', $laptop->id)
        ->inRandomOrder()
        ->take(4)
        ->get();

    // Ambil ulasan dari transaksi yang sudah selesai dan punya komentar
    $reviews = \App\Models\Transaction::with('user')
    ->where('laptop_id', $laptop->id)
    ->where('status', 'selesai')
    ->whereNotNull('komentar')
    ->orderByDesc('created_at')
    ->paginate(5);


    // Hitung rata-rata rating (optional)
    $averageRating = \App\Models\Transaction::where('laptop_id', $laptop->id)
        ->whereNotNull('rating')
        ->avg('rating');

    return view('landing.detail', compact('laptop', 'relatedLaptops', 'reviews', 'averageRating'));
}

    public function brand($brand)
    {
        $laptops = Laptop::where('brand', $brand)->get();
        return view('landing.brand', compact('laptops', 'brand'));
    }

    // =============================
    // 🔍 Semua Laptop (Filter & Search)
    // =============================
    public function allLaptops(Request $request)
    {
        $query = Laptop::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        if ($request->filled('min_price')) {
            $query->where('price_per_day', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price_per_day', '<=', $request->max_price);
        }

        $laptops = $query->get();
        $brands = Laptop::select('brand')->distinct()->pluck('brand');

        return view('admin.laptops.all', compact('laptops', 'brands'));
    }
}