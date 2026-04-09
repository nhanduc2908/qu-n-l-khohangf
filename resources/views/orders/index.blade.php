
@extends('layouts.app')
@section('content')

<h2>Orders</h2>

<a href="/orders/create" class="btn btn-primary mb-2">Create</a>

<table class="table">
<tr><th>Customer</th><th>Total</th><th>Status</th><th>Action</th></tr>

@foreach($orders as $o)
<tr>
<td>{{ $o->customer_name }}</td>
<td>{{ $o->total_price }}</td>
<td>
@if($o->status=='pending') <span class="badge bg-warning">Pending</span>
@elseif($o->status=='processing') <span class="badge bg-info">Processing</span>
@else <span class="badge bg-success">Completed</span>
@endif
</td>
<td>
<a href="/orders/{{ $o->id }}">View</a>
<a href="/orders/{{ $o->id }}/status">Update</a>
</td>
</tr>
@endforeach

</table>

@endsection
