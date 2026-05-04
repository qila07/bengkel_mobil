<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
public function index()
{
    $totalBooking = Booking::count();
    $totalTransaction = Transaction::count();
    $totalRevenue = Transaction::sum('grand_total');
    $totalCustomer = User::where('role', 'customer')->count();

    $latestBookings = Booking::with('vehicle')->latest()->limit(5)->get();

    $queue = Booking::with('vehicle')
        ->whereIn('status', ['pending', 'in_progress'])
        ->latest()
        ->limit(5)
        ->get();

    $lowStock = Sparepart::where('stock', '<', 5)->get();

    return view('admin.index', [
        'title' => 'Dashboard', // ✅ INI YANG KURANG
        'totalBooking' => $totalBooking,
        'totalTransaction' => $totalTransaction,
        'totalRevenue' => $totalRevenue,
        'totalCustomer' => $totalCustomer,
        'latestBookings' => $latestBookings,
        'queue' => $queue,
        'lowStock' => $lowStock
    ]);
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
