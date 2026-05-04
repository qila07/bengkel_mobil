<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServicesController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();

        // statistik
        $total = Service::count();
        $maxPrice = Service::max('price');
        $avgTime = Service::avg('estimated_time');

        return view('services.index', [
            'title' => 'Services',
            'services' => $services,
            'total' => $total,
            'maxPrice' => $maxPrice,
            'avgTime' => $avgTime
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required',
            'price' => 'required',
            'estimated_time' => 'required'
        ]);

        Service::create($request->all());

        return back()->with('success', 'Service berhasil ditambahkan');
    }

public function create()
{
    return view('services.create', [
        'title' => 'Services'
    ]);
}

public function edit($id)
{
    $service = Service::findOrFail($id);

    return view('services.edit', [
        'title' => 'Services',
        'service' => $service
    ]);
}

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        $service->update($request->all());

        return back()->with('success', 'Service berhasil diupdate');
    }

    public function destroy($id)
    {
        Service::destroy($id);

        return back()->with('success', 'Service berhasil dihapus');
    }
}
