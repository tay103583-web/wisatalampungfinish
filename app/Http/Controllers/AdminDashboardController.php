<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $monthStart = now()->startOfMonth();
        $nextMonthStart = $monthStart->copy()->addMonth();

        return view('admin.dashboard', [
            'totalBookings' => Booking::count(),
            'pendingBookings' => Booking::where('payment_status', Booking::PAYMENT_PENDING)->count(),
            'refundReviewBookings' => Booking::where('status', Booking::STATUS_CANCELLED)
                ->where('payment_status', Booking::PAYMENT_PAID)
                ->count(),
            'paidRevenue' => Booking::where('payment_status', Booking::PAYMENT_PAID)
                ->where('status', '!=', Booking::STATUS_CANCELLED)
                ->sum('total_price'),
            'monthlyBookings' => Booking::where('created_at', '>=', $monthStart)
                ->where('created_at', '<', $nextMonthStart)
                ->count(),
            'monthlyPaidRevenue' => Booking::where('payment_status', Booking::PAYMENT_PAID)
                ->where('status', '!=', Booking::STATUS_CANCELLED)
                ->where('created_at', '>=', $monthStart)
                ->where('created_at', '<', $nextMonthStart)
                ->sum('total_price'),
        ]);
    }
}
