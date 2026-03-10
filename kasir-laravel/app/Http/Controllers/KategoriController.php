<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image; // Pastikan package intervention/image sudah terinstall

class KategoriController extends Controller
{
    // Get all kategori
    public function index()
    {
        try {
            $kategoris = Kategori::all()->map(function ($kategori) {
                return [
                    'id' => $kategori->id_kategori,
                    'kategori' => $kategori->nama_kategori,
                    'gambar' => $kategori->gambar ? asset('storage/' . $kategori->gambar) : null,
                    'created_at' => $kategori->created_at,
                    'updated_at' => $kategori->updated_at,
                ];
            });
            return response()->json($kategoris);
        } catch (\Exception $e) {
            Log::error('Error fetching kategoris: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Create new kategori
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kategori' => 'required|string|max:255',
            'gambar'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:20480',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        try {
            $data = ['nama_kategori' => $request->kategori];

            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $filename = time() . '_' . uniqid() . '.jpg';
                $path = 'kategori/' . $filename;

                // Cek apakah Intervention Image terpasang, jika tidak gunakan upload biasa
                if (class_exists('Intervention\Image\Facades\Image')) {
                    $image = Image::make($file->getRealPath())
                        ->resize(400, null, function ($c) {
                            $c->aspectRatio();
                            $c->upsize();
                        })
                        ->encode('jpg', 80);
                    Storage::disk('public')->put($path, $image);
                } else {
                    // Fallback jika library image tidak ada
                    $path = $file->storeAs('kategori', $filename, 'public');
                }

                $data['gambar'] = $path;
            }

            $kategori = Kategori::create($data);

            return response()->json([
                'message'  => 'Kategori berhasil ditambahkan',
                'kategori' => [
                    'id'       => $kategori->id_kategori,
                    'kategori' => $kategori->nama_kategori,
                    'gambar'   => $kategori->gambar ? asset('storage/' . $kategori->gambar) : null,
                ]
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error creating kategori: ' . $e->getMessage());
            return response()->json([
                'message' => 'Gagal menambahkan kategori',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // Get single kategori
    public function show($id)
    {
        try {
            $kategori = Kategori::where('id_kategori', $id)->firstOrFail();
            return response()->json([
                'id' => $kategori->id_kategori,
                'kategori' => $kategori->nama_kategori,
                'gambar' => $kategori->gambar ? asset('storage/' . $kategori->gambar) : null,
                'created_at' => $kategori->created_at,
                'updated_at' => $kategori->updated_at,
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Kategori tidak ditemukan'], 404);
        }
    }

    // Update kategori
    public function update(Request $request, $id)
    {
        try {
            $kategori = Kategori::where('id_kategori', $id)->firstOrFail();

            $validator = Validator::make($request->all(), [
                'kategori' => 'required|string|max:255',
                'gambar'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:20480',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
            }

            $data = ['nama_kategori' => $request->kategori];

            if ($request->hasFile('gambar')) {
                // Hapus gambar lama
                if ($kategori->gambar) {
                    Storage::disk('public')->delete($kategori->gambar);
                }

                $file = $request->file('gambar');
                $filename = time() . '_' . uniqid() . '.jpg';
                $path = 'kategori/' . $filename;

                if (class_exists('Intervention\Image\Facades\Image')) {
                    $image = Image::make($file->getRealPath())
                        ->resize(400, null, function ($c) { $c->aspectRatio(); $c->upsize(); })
                        ->encode('jpg', 80);
                    Storage::disk('public')->put($path, $image);
                } else {
                    $path = $file->storeAs('kategori', $filename, 'public');
                }
                $data['gambar'] = $path;
            }

            $kategori->update($data);

            return response()->json([
                'message'  => 'Kategori berhasil diupdate',
                'kategori' => [
                    'id'       => $kategori->id_kategori,
                    'kategori' => $kategori->nama_kategori,
                    'gambar'   => asset('storage/' . $kategori->gambar),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal update kategori', 'error' => $e->getMessage()], 500);
        }
    }

    // Delete kategori
    public function destroy($id)
    {
        try {
            $kategori = Kategori::where('id_kategori', $id)->firstOrFail();
            if ($kategori->gambar) {
                Storage::disk('public')->delete($kategori->gambar);
            }
            $kategori->delete();
            return response()->json(['message' => 'Kategori berhasil dihapus']); 
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus kategori'], 500);
        }
    }
}