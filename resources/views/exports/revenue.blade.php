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
            <td>{{ $row['revenue'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
