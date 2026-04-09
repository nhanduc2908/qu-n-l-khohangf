
@extends('layouts.app')
@section('content')

<h2>Create Order</h2>

<form method="POST">
@csrf

<input name="customer_name" class="form-control mb-2" placeholder="Customer">

<div id="items">
<input name="items[0][name]" placeholder="Product">
<input name="items[0][price]" placeholder="Price">
<input name="items[0][quantity]" placeholder="Qty">
</div>

<button class="btn btn-success">Save</button>
</form>

@endsection
