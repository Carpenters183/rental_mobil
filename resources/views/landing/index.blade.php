<!DOCTYPE html>
<html>
<head>
    <title>Landing Page</title>
</head>
<body>
    <h1>Welcome to Rental Mobil</h1>
    
    <div>
        <p>Total Users: {{ $totalUsers }}</p>
        <p>Total Cars: {{ $totalCars }}</p>
        <p>Total Transactions: {{ $totalTransactions }}</p>
        <p>Completed Transactions: {{ $completedTransactions }}</p>
        <p>Active Rentals: {{ $activeRentals }}</p>
    </div>

    <h2>Available Cars</h2>
    <ul>
        @foreach($cars as $car)
            <li>{{ $car->name }} - {{ $car->price }}</li>
        @endforeach
    </ul>
</body>
</html>