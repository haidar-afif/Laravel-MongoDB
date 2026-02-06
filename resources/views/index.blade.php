<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Tugas</th>
                <th>UTS</th>
                <th>UAS</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($scores as $score)
            <tr>
                <td>{{ $score->nama }}</td>
                <td>{{ $score->tugas }}</td>
                <td>{{ $score->uts }}</td>
                <td>{{ $score->uas }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>