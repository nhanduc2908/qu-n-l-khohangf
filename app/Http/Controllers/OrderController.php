
<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        return view('orders.create');
    }

    public function store(Request $request)
    {
        if (empty($request->items)) {
            return back()->with('error','Đơn không được rỗng');
        }

        $order = Order::create([
            'customer_name' => $request->customer_name
        ]);

        $total = 0;
        foreach ($request->items as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;

            OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity']
            ]);
        }

        $order->update(['total_price'=>$total]);

        return redirect()->route('orders.index')->with('success','Tạo đơn thành công');
    }

    public function show($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function updateStatus($id)
    {
        $order = Order::findOrFail($id);

        if ($order->status=='pending') $order->status='processing';
        elseif ($order->status=='processing') $order->status='completed';

        $order->save();
        return back();
    }
}
