<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::latest()->paginate(10);
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('admin.vehicles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['required', 'string', 'max:100'],
            'warna' => ['required', 'string', 'max:50'],
            'type' => ['required', 'in:mobil,suv,minibus,motor'],
            'plate_number' => ['required', 'string', 'max:30', 'unique:vehicles,plate_number'],
            'year' => ['required', 'integer', 'min:2000', 'max:2030'],
            'transmission' => ['required', 'in:Automatic,Manual'],
            'fuel_type' => ['required', 'string', 'max:30'],
            'capacity' => ['required', 'integer', 'min:1', 'max:30'],
            'price_per_day' => ['required', 'numeric', 'min:10000'],
            'status' => ['required', 'in:tersedia,disewa,maintenance'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'video' => ['nullable', 'mimetypes:video/mp4,video/webm', 'max:20480'],
        ]);

        $imagePath = 'media/vehicles/avanza.jpg';
        if ($request->hasFile('image')) {
            $imagePath = 'storage/' . $request->file('image')->store('vehicles', 'public');
        }

        $videoPath = 'media/videos/showcase.mp4';
        if ($request->hasFile('video')) {
            $videoPath = 'storage/' . $request->file('video')->store('videos', 'public');
        }

        Vehicle::create([
            'name' => $validated['name'],
            'brand' => $validated['brand'],
            'warna' => $validated['warna'],
            'type' => $validated['type'],
            'plate_number' => strtoupper($validated['plate_number']),
            'year' => $validated['year'],
            'transmission' => $validated['transmission'],
            'fuel_type' => $validated['fuel_type'],
            'capacity' => $validated['capacity'],
            'price_per_day' => $validated['price_per_day'],
            'status' => $validated['status'],
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'video_path' => $videoPath,
        ]);

        return redirect()->route('admin.vehicles.index')->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['required', 'string', 'max:100'],
            'warna' => ['required', 'string', 'max:50'],
            'type' => ['required', 'in:mobil,suv,minibus,motor'],
            'plate_number' => ['required', 'string', 'max:30', 'unique:vehicles,plate_number,' . $vehicle->id],
            'year' => ['required', 'integer', 'min:2000', 'max:2030'],
            'transmission' => ['required', 'in:Automatic,Manual'],
            'fuel_type' => ['required', 'string', 'max:30'],
            'capacity' => ['required', 'integer', 'min:1', 'max:30'],
            'price_per_day' => ['required', 'numeric', 'min:10000'],
            'status' => ['required', 'in:tersedia,disewa,maintenance'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'video' => ['nullable', 'mimetypes:video/mp4,video/webm', 'max:20480'],
        ]);

        $data = [
            'name' => $validated['name'],
            'brand' => $validated['brand'],
            'warna' => $validated['warna'],
            'type' => $validated['type'],
            'plate_number' => strtoupper($validated['plate_number']),
            'year' => $validated['year'],
            'transmission' => $validated['transmission'],
            'fuel_type' => $validated['fuel_type'],
            'capacity' => $validated['capacity'],
            'price_per_day' => $validated['price_per_day'],
            'status' => $validated['status'],
            'description' => $validated['description'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $data['image_path'] = 'storage/' . $request->file('image')->store('vehicles', 'public');
        }

        if ($request->hasFile('video')) {
            $data['video_path'] = 'storage/' . $request->file('video')->store('videos', 'public');
        }

        $vehicle->update($data);

        return redirect()->route('admin.vehicles.index')->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('admin.vehicles.index')->with('success', 'Data kendaraan berhasil dihapus.');
    }
}
