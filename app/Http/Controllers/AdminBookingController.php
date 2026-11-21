<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with('user')->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }
}
