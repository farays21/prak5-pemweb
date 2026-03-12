<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Matkul</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #4CAF50;
            color: white;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tbody tr:hover {
            background-color: #e9f5ec;
        }

        th {
            text-align: center;
        }

        td {
            text-align: center;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 15px;
        }
    </style>

</head>

<body>

    <div class="container">

        <h1>Daftar Mata Kuliah</h1>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($matkul as $mk)
                <tr>
                    <td>{{ $mk->kode }}</td>
                    <td>{{ $mk->nama }}</td>
                    <td>{{ $mk->jurusan }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="empty">Belum ada data matkul.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</body>

</html>