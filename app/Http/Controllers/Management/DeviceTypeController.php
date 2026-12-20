<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\DeviceType;
use Illuminate\Http\Request;

class DeviceTypeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
        'nama' => 'required|string|max:255|unique:device_types,nama',
        'deskripsi' => 'nullable|string'
        ]);

        DeviceType::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi
        ]);

        return back()->with(
            'success',
            'Jenis device berhasil ditambahkan'
        );
    }

    public function update(Request $request, $id)
    {
        $deviceType = DeviceType::findOrFail($id);

        $request->validate([
        'nama' => 'required|string|max:255|unique:device_types,nama,' . $id,
        'deskripsi' => 'nullable|string'
        ]);

        $deviceType->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi
        ]);

        return back()->with(
            'success',
            'Jenis device berhasil diperbarui'
        );
    }

    public function destroy($id)
    {
        DeviceType::findOrFail($id)
            ->delete();

        return back()->with(
            'success',
            'Jenis device berhasil dihapus'
        );
    }
}