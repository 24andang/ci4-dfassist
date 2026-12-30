<!DOCTYPE html>
<html>

<head>
    <title>Overtime Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        h3 {
            border-bottom: 1px solid black;
        }

        div {
            position: relative;
        }

        span {
            position: absolute;
            right: 0;
        }
    </style>
</head>

<body>
    <h1>Overtime <?= $overtime['token']; ?></h1>

    <div>
        <span>Dibuat oleh : <?= $overtime['created_by']; ?></span>
        <h3>Keterangan</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Agenda</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td> <?= date('d-m-Y', strtotime($overtime['date'])) ?> </td>
                <td> <?= date('H:i', strtotime($overtime['start_time'])) ?> s/d <?= date('H:i', strtotime($overtime['end_time'])) ?> </td>
                <td> <?= $overtime['reason'] ?> </td>
            </tr>
        </tbody>
    </table>

    <h3>Personel</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Inisial</th>
                <th>Nama</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($employees as $index => $row): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= $row['initial'] ?></td>
                    <td><?= $row['name'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Mengetahui</h3>
    <table>
        <thead>
            <tr>
                <th>Kadep</th>
                <th>Plant Mgr / HR</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <?= $overtime['head_acknowledge'] == null ? 'Wait' : 'OK'; ?>
                </td>
                <td>
                    <?= $overtime['pm_acknowledge'] == null ? 'Wait' : 'OK'; ?>
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>