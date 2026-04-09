
@extends('layouts.app')
@section('content')

<h2>Dashboard</h2>

<div class="row mb-3">
<div class="col">Tổng đơn: {{ $total }}</div>
<div class="col">Doanh thu: {{ $revenue }}</div>
<div class="col">Pending: {{ $pending }}</div>
</div>

<canvas id="chart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chart'), {
    type:'bar',
    data:{
        labels:['Revenue'],
        datasets:[{label:'Doanh thu', data:[{{ $revenue }}]}]
    }
});
</script>

@endsection
