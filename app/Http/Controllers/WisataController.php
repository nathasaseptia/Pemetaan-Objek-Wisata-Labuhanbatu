<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wisata;
use App\Models\Ulasan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class WisataController extends Controller
{
    public function index()
    {
        $wisatas = Wisata::select(
            'id', 'nama_wisata', 'deskripsi', 'alamat', 'kategori', 'fasilitas', 'images',
            DB::raw('ST_Y(location::geometry) as latitude'),
            DB::raw('ST_X(location::geometry) as longitude')
        )->get();
        return view('wisata.index', compact('wisatas'));
    }

    public function create() { return view('wisata.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'kategori'    => 'required|string',
            'deskripsi'   => 'required|string',
            'latitude'    => 'required|numeric',
            'longitude'   => 'required|numeric',
            'images'      => 'nullable|array|max:5', // Batas 5 foto
            'images.*'    => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $wisata = new Wisata();
        $wisata->nama_wisata = $request->nama_wisata;
        $wisata->kategori    = $request->kategori;
        $wisata->deskripsi   = $request->deskripsi;
        $wisata->alamat      = $request->alamat;
        $wisata->fasilitas   = json_encode($request->input('fasilitas', []));
        
        // Logika Upload Foto
        if ($request->hasFile('images')) {
            $imageNames = [];
            foreach ($request->file('images') as $file) {
                $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/wisata'), $namaFile);
                $imageNames[] = $namaFile;
            }
            $wisata->images = json_encode($imageNames);
        }

        $lat = (float) $request->latitude;
        $lon = (float) $request->longitude;
        $wisata->location = DB::raw("ST_GeomFromText('POINT($lon $lat)', 4326)");
        $wisata->save();

        return redirect()->route('admin.dashboard')->with('success', 'Destinasi berhasil ditambah!');
    }

    public function edit($id)
    {
        $wisata = Wisata::select(
            'id', 'nama_wisata', 'deskripsi', 'alamat', 'kategori', 'fasilitas', 'images',
            DB::raw('ST_Y(location::geometry) as latitude'),
            DB::raw('ST_X(location::geometry) as longitude')
        )->findOrFail($id);
        return view('wisata.edit', compact('wisata'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'images'   => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $wisata = Wisata::findOrFail($id);
        $wisata->nama_wisata = $request->nama_wisata;
        $wisata->kategori    = $request->kategori;
        $wisata->deskripsi   = $request->deskripsi;
        $wisata->alamat      = $request->alamat;
        $wisata->fasilitas   = json_encode($request->input('fasilitas', []));
        
        if ($request->hasFile('images')) {
            // Hapus foto lama kalau mau ganti total (opsional)
            $imageNames = [];
            foreach ($request->file('images') as $file) {
                $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/wisata'), $namaFile);
                $imageNames[] = $namaFile;
            }
            $wisata->images = json_encode($imageNames);
        }

        $lat = (float) $request->latitude;
        $lon = (float) $request->longitude;
        $wisata->location = DB::raw("ST_GeomFromText('POINT($lon $lat)', 4326)");
        $wisata->save();

        return redirect()->route('admin.dashboard')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        $wisata = Wisata::findOrFail($id);
        // Hapus file fisik foto
        $images = json_decode($wisata->images);
        if($images) {
            foreach($images as $img) {
                File::delete(public_path('uploads/wisata/' . $img));
            }
        }
        $wisata->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Data berhasil dihapus!');
    }

    public function show($id)
    {
        $wisata = Wisata::select(
            'id', 'nama_wisata', 'deskripsi', 'alamat', 'kategori', 'fasilitas', 'images',
            DB::raw('ST_Y(location::geometry) as latitude'),
            DB::raw('ST_X(location::geometry) as longitude')
        )->findOrFail($id);

        $ulasans = Ulasan::where('wisata_id', $id)->with('user')->latest()->get();
        $avgRating = $ulasans->avg('rating') ?? 0;

        return view('wisata.show', compact('wisata', 'ulasans', 'avgRating'));
    }

    public function storeUlasan(Request $request, $id)
    {
        $request->validate(['rating' => 'required|integer|min:1|max:5', 'komentar' => 'required|string']);
        Ulasan::create([
            'wisata_id' => $id,
            'user_id'   => Auth::id(),
            'rating'    => $request->rating,
            'komentar'  => $request->komentar,
        ]);
        return back()->with('success', 'Ulasan masuk wak!');
    }
}