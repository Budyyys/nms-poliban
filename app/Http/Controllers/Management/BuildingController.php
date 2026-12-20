<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Building;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    public function index(Request $request)
    {
        $buildings = Building::with('devices') // pastikan relasi devices ada di model
            ->when($request->search, function ($query) use ($request) {
                $query->where('nama_bangunan', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->get(); // ← pakai get() bukan paginate(), karena peta butuh semua data sekaligus

        $isAdmin = in_array(auth()->user()->role, ['admin', 'superadmin']);

        return view('management.buildings.index', compact('buildings', 'isAdmin'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bangunan' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        $lastBuilding = Building::orderBy('id', 'desc')->first();

if ($lastBuilding) {
    $lastNumber = (int) substr($lastBuilding->kode_bangunan, 2);
    $newNumber = $lastNumber + 1;
} else {
    $newNumber = 1;
}

$kodeBangunan = 'BG' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        $data = [
    'kode_bangunan' => $kodeBangunan,
    'nama_bangunan' => $request->nama_bangunan,
    'deskripsi' => $request->deskripsi,
    'latitude' => $request->latitude,
    'longitude' => $request->longitude,
];

        if ($request->hasFile('foto')) {

            $data['foto'] = $request
                ->file('foto')
                ->store(
                    'buildings',
                    'public'
                );
        }

        Building::create($data);

        return back()->with(
            'success',
            'Bangunan berhasil ditambahkan'
        );
    }

    public function update(Request $request, $id)
    {
        $building = Building::findOrFail($id);

        $request->validate([
            'nama_bangunan' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        $data = [
    'nama_bangunan' => $request->nama_bangunan,
    'deskripsi' => $request->deskripsi,
    'latitude' => $request->latitude,
    'longitude' => $request->longitude,
];

        if ($request->hasFile('foto')) {

            $data['foto'] = $request
                ->file('foto')
                ->store(
                    'buildings',
                    'public'
                );
        }

        $building->update($data);

        return back()->with(
            'success',
            'Bangunan berhasil diperbarui'
        );
    }

    public function destroy($id)
    {
        Building::findOrFail($id)->delete();

        return back()->with(
            'success',
            'Bangunan berhasil dihapus'
        );
    }
}