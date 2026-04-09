
<?php
namespace App\Http\Controllers;

use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Order::count();
        $revenue = Order::sum('total_price');
        $pending = Order::where('status','pending')->count();

        return view('dashboard', compact('total','revenue','pending'));
    }
}
