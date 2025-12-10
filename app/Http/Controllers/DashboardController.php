<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PG;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPGs = PG::count();
        $totalRooms = Room::count();
        $totalTenants = Tenant::count();
        $totalBookings = Booking::count();
        $occupiedRooms = Room::where('occupied','>',0)->count();

        return view('dashboard', compact('totalPGs','totalRooms','totalTenants','totalBookings','occupiedRooms'));
    }
}
