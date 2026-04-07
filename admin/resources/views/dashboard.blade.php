<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { margin-bottom: 10px; }
        .section { margin-bottom: 20px; }
    </style>
</head>
<body>

<h1>Incident Dashboard Report</h1>

<div class="section">
    <h2>Summary</h2>
    <p>Total Incidents: {{ $total }}</p>
    <p>Trashed Incidents: {{ $trashed }}</p>
</div>

<div class="section">
    <h2>Incidents by Category</h2>
    <ul>
        @foreach($categories as $cat)
            <li>{{ $cat->name }} - {{ $cat->incidents_count }}</li>
        @endforeach
    </ul>
</div>

<div class="section">
    <h2>Incidents by Location</h2>
    <ul>
        @foreach($locations as $loc)
            <li>{{ $loc->location }} - {{ $loc->total }}</li>
        @endforeach
    </ul>
</div>

<div class="section">
    <h2>Recent Incidents</h2>
    <ul>
        @foreach($recent as $inc)
            <li>{{ $inc->title }} ({{ $inc->date }})</li>
        @endforeach
    </ul>
</div>

</body>
</html>