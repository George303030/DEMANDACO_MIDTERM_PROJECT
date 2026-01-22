<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Games Export</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Games List</h1>
        <p>Generated on: {{ date('F d, Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Game Name</th>
                <th>Genre</th>
                <th>Release Year</th>
                <th>Developer</th>
                <th>Publisher</th>
            </tr>
        </thead>
        <tbody>
            @forelse($games as $game)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $game->name }}</td>
                    <td>{{ $game->genre ? $game->genre->name : 'N/A' }}</td>
                    <td>{{ $game->release_year }}</td>
                    <td>{{ $game->developer }}</td>
                    <td>{{ $game->publisher }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">No games found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
