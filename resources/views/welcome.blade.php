<!DOCTYPE html>
<html>
<head>
    <title>Event Management</title>
    <style>
        table { width: 100%; border-collapse: collapse; font-family: sans-serif; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h2>Upcoming Events</h2>
    <table>
        <tr>
            <th>Event Name</th>
            <th>Date</th>
            <th>Location</th>
        </tr>
        @foreach($events as $event)
        <tr>
            <td>{{ $event['name'] }}</td>
            <td>{{ $event['date'] }}</td>
            <td>{{ $event['location'] }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>