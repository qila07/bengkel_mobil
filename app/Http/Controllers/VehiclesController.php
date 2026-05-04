<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\User;

class VehiclesController extends Controller
{

    public function index()
    {
        $vehicles = Vehicle::with('user')->latest()->get();

        return view('vehicles.index', [
            'title' => 'Vehicles',
            'vehicles' => $vehicles
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'year' => 'required',
            'license_plate' => 'required',
            'color' => 'required',
        ]);

        Vehicle::create($request->all());

        return back()->with('success', 'Kendaraan berhasil ditambahkan');
    }

    public function create()
    {
        return view('vehicles.create', [
            'title' => 'Tambah Vehicle'
        ]);
    }

    public function edit($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        return view('vehicles.edit', [
            'title' => 'Edit Vehicle',
            'vehicle' => $vehicle
        ]);
    }

    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $vehicle->update($request->all());

        return back()->with('success', 'Kendaraan berhasil diupdate');
    }

    public function destroy($id)
    {
        Vehicle::destroy($id);

        return back()->with('success', 'Kendaraan berhasil dihapus');
    }
}
