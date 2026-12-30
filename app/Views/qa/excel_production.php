<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <table>
        <tr>
            <th>Action</th>
            <th>ID KEMASAN</th>
            <th>Barcode</th>
            <th>NIE</th>
            <th>LOT NO</th>
            <th>Exp Date</th>
            <th>Batch No</th>
            <th>GTIN</th>
            <th>IS_ACTIVE</th>
            <th>IS_SAMPLE</th>
            <th>IS_REJECT</th>
            <th>MFG DATE</th>
            <th>SEKUNDER</th>
            <th>TERSIER</th>
        </tr>
        <tr>
            <?php foreach ($serials as $serial) : ?>
                <td>create</td>
                <td>Dus, 1 Tube @ 10 g</td>
                <td><?php $serial['serial_code']; ?></td>
                <td>DKL2442101129A2</td>
                <td>0</td>
                <td>2027-04-30</td>
                <td>MD004KLD</td>
                <td>1E+13</td>
                <td>TRUE</td>
                <td>FALSE</td>
                <td>FALSE</td>
                <td>2025-05-13</td>
                <td><?php $serial['aggregation_code']; ?></td>
                <td>0</td>
            <?php endforeach; ?>
        </tr>
    </table>
</body>

</html>