<!DOCTYPE html>
<html>
<head>
    <title>Revenue Report</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
            text-align: left;
        }
    </style>
</head>
<body>
    <h1>Revenue Report</h1>
    <table>
        <thead>
            <tr>
                <th>Event</th>
                <th>Date</th>
                <th>Total Revenue</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row['event'] }}</td>
                <td>{{ $row['date'] }}</td>
                <td>Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
