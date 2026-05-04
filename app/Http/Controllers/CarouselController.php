<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carousel;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function index()
    {
        $carousel = Carousel::latest()->get();

        return view('carousel.index', [
            'title' => 'Carousel',
            'carousel' => $carousel
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tag' => 'required',
            'title' => 'required',
            'image_url' => 'required|image',
            'image_car' => 'required|image',
            'status' => 'required'
        ]);

        // upload image bg
        $imageBg = $request->file('image_url')->store('carousel', 'public');

        // upload image car
        $imageCar = $request->file('image_car')->store('carousel', 'public');

        Carousel::create([
            'tag' => $request->tag,
            'title' => $request->title,
            'image_url' => $imageBg,
            'image_car' => $imageCar,
            'status' => $request->status
        ]);

        return redirect()->route('carousel.index')->with('success', 'Berhasil tambah');
    }

    public function create()
    {
        return view('carousel.create', [
            'title' => 'Carousel'
        ]);
    }

    public function edit($id)
    {
        $carousel = Carousel::findOrFail($id);

        return view('carousel.edit', [
            'title' => 'Carousel',
            'carousel' => $carousel
        ]);
    }

    public function update(Request $request, $id)
    {
        $carousel = Carousel::findOrFail($id);

        $request->validate([
            'tag' => 'required',
            'title' => 'required',
            'status' => 'required'
        ]);

        $data = [
            'tag' => $request->tag,
            'title' => $request->title,
            'status' => $request->status
        ];

        // kalau upload baru
        if ($request->hasFile('image_url')) {
            $data['image_url'] = $request->file('image_url')->store('carousel', 'public');
        }

        if ($request->hasFile('image_car')) {
            $data['image_car'] = $request->file('image_car')->store('carousel', 'public');
        }

        $carousel->update($data);

        return redirect()->route('carousel.index')->with('success', 'Berhasil update');
    }

    public function destroy($id)
    {
        Carousel::destroy($id);

        return back()->with('success', 'Data berhasil dihapus');
    }
}
