<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use Illuminate\Http\Request;

class CameraController extends Controller
{
    public function index(Request $request)
    {
        $query = Camera::query();

        // Filter lokasi jika ada
        if ($request->has('location') && $request->location != '') {
            $query->where('location', $request->location);
        }

        $cameras = $query->orderBy('location')->get();

        // Ambil semua lokasi unik untuk dropdown filter
        $locations = Camera::select('location')->distinct()->pluck('location');

        return view('cameras.index', compact('cameras', 'locations'));
    }

    public function store(Request $request)
    {
        Camera::create([
            'name' => $request->name,
            'location' => $request->location,
            'ip_address' => $request->ip_address,
            'embed_url' => $request->embed_url,
        ]);

        return redirect()->route('cameras.index')->with('success', 'Kamera berhasil ditambahkan!');
    }

    public function fullscreen($id)
    {
        $camera = Camera::findOrFail($id);
        return view('cameras.fullscreen', compact('camera'));
    }

    public function destroy($id)
    {
        $camera = Camera::findOrFail($id);
        $camera->delete();

        return redirect()->route('cameras.index')->with('success', 'Kamera berhasil dihapus!');
    }
}
