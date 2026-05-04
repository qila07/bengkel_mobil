<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sparepart;

class SparepartsController extends Controller
{
    public function index()
    {
        $spareparts = Sparepart::latest()->get();

        // statistik
        $total = Sparepart::count();
        $lowStock = Sparepart::where('stock', '<=', 5)->where('stock', '>', 0)->count();
        $outStock = Sparepart::where('stock', 0)->count();

        return view('spareparts.index', [
            'title' => 'Spareparts',
            'spareparts' => $spareparts,
            'total' => $total,
            'lowStock' => $lowStock,
            'outStock' => $outStock
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'stock' => 'required|numeric',
            'price' => 'required|numeric'
        ]);

        Sparepart::create($request->all());

        return back()->with('success', 'Sparepart berhasil ditambahkan');
    }

public function create()
{
    return view('spareparts.create', [
        'title' => 'Spareparts'
    ]);
}

public function edit($id)
{
    $sparepart = Sparepart::findOrFail($id);

    return view('spareparts.edit', [
        'title' => 'Spareparts',
        'sparepart' => $sparepart
    ]);
}

    public function update(Request $request, $id)
    {
        $sp = Sparepart::findOrFail($id);
        $sp->update($request->all());

        return back()->with('success', 'Sparepart berhasil diupdate');
    }

    public function destroy($id)
    {
        Sparepart::destroy($id);

        return back()->with('success', 'Sparepart berhasil dihapus');
    }
}
