<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Service;

class BookingsController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'vehicle', 'services'])->latest()->get();

        return view('bookings.index', [
            'title' => 'Bookings',
            'bookings' => $bookings
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'vehicle_id' => 'required',
            'booking_date' => 'required',
            'booking_time' => 'required',
            'status' => 'required',
        ]);

        $booking = Booking::create($request->all());

        // SIMPAN SERVICE (pivot)
        if ($request->services) {
            foreach ($request->services as $service_id) {
                $service = Service::find($service_id);

                $booking->services()->attach($service_id, [
                    'price' => $service->price
                ]);
            }
        }

        return back()->with('success', 'Booking berhasil dibuat');
    }

public function create()
{
    return view('bookings.create', [
        'title' => 'Bookings'
    ]);
}

public function edit($id)
{
    $booking = Booking::findOrFail($id);

    return view('bookings.edit', [
        'title' => 'Bookings',
        'booking' => $booking
    ]);
}

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update($request->all());

        return back()->with('success', 'Booking berhasil diupdate');
    }

    public function destroy($id)
    {
        Booking::destroy($id);

        return back()->with('success', 'Booking dihapus');
    }
}
