<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }

        h1 {
            font-size: 18px;
            margin: 0 0 4px;
        }

        p {
            color: #64748b;
            margin: 0 0 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            text-align: left;
        }

        th {
            background-color: #e2e8f0;
            font-weight: bold;
        }

        tr:nth-child(even) td {
            background-color: #f8fafc;
        }
    </style>
</head>

<body>
    <h1>{{ $title }}</h1>
    <p>Dicetak: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                @foreach ($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) }}" style="text-align: center;">Belum ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
