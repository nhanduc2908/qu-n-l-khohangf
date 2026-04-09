
<!DOCTYPE html>
<html>
<head>
    <title>Order Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">
    <div style="width:250px;background:#0f172a;color:white;min-height:100vh;padding:20px;">
        <h4><i class="fa fa-store"></i> Admin</h4>
        <hr>
        <a href="/dashboard" class="text-white d-block mb-2"><i class="fa fa-chart-line"></i> Dashboard</a>
        <a href="/orders" class="text-white d-block mb-2"><i class="fa fa-box"></i> Orders</a>
        <a href="/orders/create" class="text-white d-block mb-2"><i class="fa fa-plus"></i> Create Order</a>
    </div>

    <div class="p-4 w-100">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>

</body>
</html>
