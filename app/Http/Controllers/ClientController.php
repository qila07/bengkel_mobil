<?php

namespace App\Http\Controllers;
use App\Models\Carousel;
use App\Models\Service;
use App\Models\Vehicle;
use App\Models\Booking;

use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $carousel = \App\Models\Carousel::where('status', 'active')->get();
        $services = \App\Models\Service::latest()->limit(6)->get();

        $bookings = [];

        if (auth()->check()) {
            $bookings = Booking::where('user_id', auth()->id())
                ->latest()
                ->limit(5)
                ->get();
        }

        return view('clients.index', compact('carousel', 'services', 'bookings'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function book()
    {
        $carousel = Carousel::where('status', 'active')->get();
        $vehicles = Vehicle::where('user_id', auth()->id())->get();

        return view('clients.book', compact('carousel', 'vehicles'));
    }

    public function storeBooking(Request $request)
{
    // 1. SIMPAN VEHICLE
    $vehicle = Vehicle::create([
        'user_id' => auth()->id(),
        'brand' => $request->brand,
        'model' => $request->model,
        'year' => $request->year,
        'license_plate' => $request->license_plate,
        'color' => $request->color,
    ]);

    // 2. SIMPAN BOOKING
    Booking::create([
        'user_id' => auth()->id(),
        'vehicle_id' => $vehicle->id,
        'booking_date' => $request->booking_date,
        'booking_time' => $request->booking_time,
        'status' => 'pending',
        'complaint' => $request->complaint,
    ]);

    return redirect()->route('clients.index')
        ->with('success', 'Booking berhasil dibuat!');
}

public function vehicles()
{
    $vehicles = Vehicle::where('user_id', auth()->id())->latest()->get();

    return view('clients.vehicles', compact('vehicles'));
}

public function payments()
{
    $bookings = Booking::with([
        'vehicle',
        'transaction.payments'
    ])
    ->where('user_id', auth()->id())
    ->latest()
    ->get();

    return view('clients.payments', compact('bookings'));
}

public function status()
{
    $bookings = Booking::with('vehicle')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('clients.status', compact('bookings'));
}

public function transaction($id)
{
    $booking = Booking::with('vehicle', 'services')
        ->where('user_id', auth()->id())
        ->findOrFail($id);

    return view('clients.transaction', compact('booking'));
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
