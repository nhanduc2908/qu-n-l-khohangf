
@extends('layouts.app')
@section('content')

<h2>Order Detail</h2>

<p>Customer: {{ $order->customer_name }}</p>

<table class="table">
@foreach($order->items as $i)
<tr>
<td>{{ $i->product_name }}</td>
<td>{{ $i->price }}</td>
<td>{{ $i->quantity }}</td>
<td>{{ $i->price * $i->quantity }}</td>
</tr>
@endforeach
</table>

<p><strong>Total: {{ $order->total_price }}</strong></p>

@endsection
